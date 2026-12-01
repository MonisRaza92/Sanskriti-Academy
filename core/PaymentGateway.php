<?php
/**
 * Unified Multi-Gateway Payment Service
 * Supports Razorpay, Cashfree, PhonePe, and Paytm using Admin-configured site_settings.
 */
class PaymentGateway
{
    public static function getActiveGateways(): array
    {
        $gateways = [];
        if (setting('pg_razorpay_enabled', '0') === '1' && setting('pg_razorpay_key_id') !== '') {
            $gateways['razorpay'] = ['name' => 'Razorpay', 'desc' => 'UPI, Cards, Netbanking, Wallets', 'icon' => 'fa-credit-card'];
        }
        if (setting('pg_cashfree_enabled', '0') === '1' && setting('pg_cashfree_app_id') !== '') {
            $gateways['cashfree'] = ['name' => 'Cashfree', 'desc' => 'UPI, Cards, EMI, Netbanking', 'icon' => 'fa-wallet'];
        }
        if (setting('pg_phonepe_enabled', '0') === '1' && setting('pg_phonepe_merchant_id') !== '') {
            $gateways['phonepe'] = ['name' => 'PhonePe', 'desc' => 'PhonePe UPI, QR, Cards', 'icon' => 'fa-mobile-screen'];
        }
        if (setting('pg_paytm_enabled', '0') === '1' && setting('pg_paytm_mid') !== '') {
            $gateways['paytm'] = ['name' => 'Paytm', 'desc' => 'Paytm Wallet, UPI, Cards', 'icon' => 'fa-indian-rupee-sign'];
        }
        return $gateways;
    }

    public static function baseUrl(): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
        return $scheme . '://' . $host . $scriptDir;
    }

    private static function curlJson(string $url, array $headers = [], ?array $postData = null, string $basicAuth = ''): array
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 25);
        if (!empty($headers)) curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        if ($basicAuth !== '') curl_setopt($ch, CURLOPT_USERPWD, $basicAuth);
        if ($postData !== null) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        }
        $resp = curl_exec($ch);
        $err = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'http_code' => $code,
            'error' => $err,
            'body' => json_decode((string)$resp, true),
            'raw' => $resp,
        ];
    }

    /* ======================== RAZORPAY ======================== */
    public static function createRazorpayOrder(string $orderId, float $amount): array
    {
        $keyId = setting('pg_razorpay_key_id');
        $keySecret = setting('pg_razorpay_key_secret');
        $res = self::curlJson(
            'https://api.razorpay.com/v1/orders',
            ['Content-Type: application/json'],
            ['amount' => (int)round($amount * 100), 'currency' => 'INR', 'receipt' => $orderId],
            "{$keyId}:{$keySecret}"
        );
        if (!empty($res['body']['id'])) {
            return ['success' => true, 'rzp_order_id' => $res['body']['id'], 'key_id' => $keyId];
        }
        return ['success' => false, 'error' => $res['body']['error']['description'] ?? ($res['error'] ?: 'Razorpay order creation failed')];
    }

    public static function verifyRazorpaySignature(string $rzpOrderId, string $rzpPaymentId, string $signature): bool
    {
        $secret = setting('pg_razorpay_key_secret');
        $expected = hash_hmac('sha256', $rzpOrderId . '|' . $rzpPaymentId, $secret);
        return hash_equals($expected, $signature);
    }

    /* ======================== CASHFREE ======================== */
    public static function createCashfreeOrder(string $orderId, float $amount, array $user): array
    {
        $appId = setting('pg_cashfree_app_id');
        $secret = setting('pg_cashfree_secret_key');
        $mode = setting('pg_cashfree_mode', 'sandbox');
        $endpoint = ($mode === 'production') ? 'https://api.cashfree.com/pg/orders' : 'https://sandbox.cashfree.com/pg/orders';

        $returnUrl = self::baseUrl() . '/?url=callback&gateway=cashfree&order_id=' . urlencode($orderId);
        $payload = [
            'order_id' => $orderId,
            'order_amount' => round($amount, 2),
            'order_currency' => 'INR',
            'customer_details' => [
                'customer_id' => 'CUST_' . ($user['id'] ?? '0'),
                'customer_name' => $user['name'] ?? 'Student',
                'customer_email' => $user['email'] ?? 'student@example.com',
                'customer_phone' => preg_replace('/[^0-9]/', '', $user['number'] ?? '9999999999') ?: '9999999999',
            ],
            'order_meta' => ['return_url' => $returnUrl],
        ];

        $res = self::curlJson($endpoint, [
            'Content-Type: application/json',
            'x-api-version: 2023-08-01',
            'x-client-id: ' . $appId,
            'x-client-secret: ' . $secret,
        ], $payload);

        if (!empty($res['body']['payment_session_id'])) {
            return ['success' => true, 'payment_session_id' => $res['body']['payment_session_id'], 'mode' => $mode];
        }
        return ['success' => false, 'error' => $res['body']['message'] ?? ($res['error'] ?: 'Cashfree order creation failed')];
    }

    public static function verifyCashfreeOrder(string $orderId): bool
    {
        $appId = setting('pg_cashfree_app_id');
        $secret = setting('pg_cashfree_secret_key');
        $mode = setting('pg_cashfree_mode', 'sandbox');
        $endpoint = (($mode === 'production') ? 'https://api.cashfree.com/pg/orders/' : 'https://sandbox.cashfree.com/pg/orders/') . urlencode($orderId);

        $res = self::curlJson($endpoint, [
            'x-api-version: 2023-08-01',
            'x-client-id: ' . $appId,
            'x-client-secret: ' . $secret,
        ]);
        return ($res['body']['order_status'] ?? '') === 'PAID';
    }

    /* ======================== PHONEPE ======================== */
    public static function initiatePhonePe(string $orderId, float $amount, array $user): array
    {
        $mid = setting('pg_phonepe_merchant_id');
        $saltKey = setting('pg_phonepe_salt_key');
        $saltIndex = setting('pg_phonepe_salt_index', '1');
        $mode = setting('pg_phonepe_mode', 'sandbox');
        $endpoint = ($mode === 'production')
            ? 'https://api.phonepe.com/apis/hermes/pg/v1/pay'
            : 'https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay';

        $callbackUrl = self::baseUrl() . '/?url=callback&gateway=phonepe&order_id=' . urlencode($orderId);
        $webhookUrl = self::baseUrl() . '/?url=paymentWebhook&gateway=phonepe';

        $payload = [
            'merchantId' => $mid,
            'merchantTransactionId' => $orderId,
            'merchantUserId' => 'USER_' . ($user['id'] ?? '0'),
            'amount' => (int)round($amount * 100),
            'redirectUrl' => $callbackUrl,
            'redirectMode' => 'REDIRECT',
            'callbackUrl' => $webhookUrl,
            'mobileNumber' => preg_replace('/[^0-9]/', '', $user['number'] ?? '9999999999'),
            'paymentInstrument' => ['type' => 'PAY_PAGE'],
        ];

        $base64 = base64_encode(json_encode($payload));
        $checksum = hash('sha256', $base64 . '/pg/v1/pay' . $saltKey) . '###' . $saltIndex;

        $res = self::curlJson($endpoint, [
            'Content-Type: application/json',
            'X-VERIFY: ' . $checksum,
        ], ['request' => $base64]);

        $redirectUrl = $res['body']['data']['instrumentResponse']['redirectInfo']['url'] ?? '';
        if ($redirectUrl !== '') {
            return ['success' => true, 'redirect_url' => $redirectUrl];
        }
        return ['success' => false, 'error' => $res['body']['message'] ?? ($res['error'] ?: 'PhonePe initiation failed')];
    }

    public static function verifyPhonePeStatus(string $orderId): bool
    {
        $mid = setting('pg_phonepe_merchant_id');
        $saltKey = setting('pg_phonepe_salt_key');
        $saltIndex = setting('pg_phonepe_salt_index', '1');
        $mode = setting('pg_phonepe_mode', 'sandbox');
        $path = "/pg/v1/status/{$mid}/{$orderId}";
        $endpoint = (($mode === 'production') ? 'https://api.phonepe.com/apis/hermes' : 'https://api-preprod.phonepe.com/apis/pg-sandbox') . $path;
        $checksum = hash('sha256', $path . $saltKey) . '###' . $saltIndex;

        $res = self::curlJson($endpoint, ['X-VERIFY: ' . $checksum, 'X-MERCHANT-ID: ' . $mid]);
        return ($res['body']['code'] ?? '') === 'PAYMENT_SUCCESS';
    }

    /* ======================== PAYTM ======================== */
    public static function getPaytmConfig(string $orderId, float $amount, array $user): array
    {
        $mid = setting('pg_paytm_mid');
        $mkey = setting('pg_paytm_merchant_key');
        $website = setting('pg_paytm_website', 'WEBSTAGING');
        $mode = setting('pg_paytm_mode', 'staging');
        $gatewayUrl = ($mode === 'production')
            ? 'https://securegw.paytm.in/theia/processTransaction'
            : 'https://securegw-stage.paytm.in/theia/processTransaction';

        $params = [
            'MID' => $mid,
            'WEBSITE' => $website,
            'CHANNEL_ID' => 'WEB',
            'INDUSTRY_TYPE_ID' => 'Retail',
            'ORDER_ID' => $orderId,
            'CUST_ID' => 'CUST_' . ($user['id'] ?? '0'),
            'TXN_AMOUNT' => number_format($amount, 2, '.', ''),
            'CALLBACK_URL' => self::baseUrl() . '/?url=callback&gateway=paytm',
        ];
        $params['CHECKSUMHASH'] = self::generatePaytmChecksum($params, $mkey);

        return ['url' => $gatewayUrl, 'params' => $params];
    }

    public static function generatePaytmChecksum(array $params, string $key): string
    {
        ksort($params);
        $str = implode('|', array_map(fn($v) => (string)$v, $params));
        $salt = substr(bin2hex(random_bytes(4)), 0, 4);
        $hash = hash('sha256', $str . '|' . $salt) . $salt;
        $iv = '@@@@&&&&####$$$$';
        $key16 = substr(hash('sha256', $key, true), 0, 16);
        return base64_encode(openssl_encrypt($hash, 'AES-128-CBC', $key16, OPENSSL_RAW_DATA, $iv));
    }
}
