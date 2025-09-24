<?php

class PaymentController
{
    private $merchantId = "SU2506181451387619940344";
    private $saltKey = "26660d68-f98c-4564-840d-080c5e0ac6af"; // Replace with actual
    private $saltIndex = 1;

    public function buyCourse()
    {
        $price = $_POST['price'] ?? 0;
        $userId = $_POST['user_id'] ?? '';
        $userName = $_POST['user_name'] ?? '';
        $courseName = $_POST['course_name'] ?? '';
        $courseId = $_POST['course_id'] ?? '';

        $amount = (int)($price * 100); // In paisa
        $merchantOrderId = uniqid("order_");
        $callbackUrl = "https://sanskritiacademy.org/payment-success";

        // Prepare payload
        $payloadData = [
            "merchantId" => $this->merchantId,
            "merchantTransactionId" => $merchantOrderId,
            "merchantUserId" => $userId,
            "amount" => $amount,
            "redirectUrl" => $callbackUrl,
            "redirectMode" => "POST",
            "callbackUrl" => $callbackUrl,
            "mobileNumber" => "9999999999",
            "paymentInstrument" => [
                "type" => "PAY_PAGE"
            ]
        ];

        $base64Payload = base64_encode(json_encode($payloadData));
        $finalString = $base64Payload . "/pg/v1/pay" . $this->saltKey;
        $xverify = hash('sha256', $finalString) . "###" . $this->saltIndex;

        $headers = [
            "Content-Type: application/json",
            "X-VERIFY: $xverify",
            "X-MERCHANT-ID: " . $this->merchantId
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.phonepe.com/apis/hermes/pg/v1/pay",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode(["request" => $base64Payload]),
            CURLOPT_HTTPHEADER => $headers
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $res = json_decode($response, true);

        if (isset($res['data']['instrumentResponse']['redirectInfo']['url'])) {
            $redirectUrl = $res['data']['instrumentResponse']['redirectInfo']['url'];
            header("Location: $redirectUrl");
            exit;
        } else {
            echo "<pre>❌ Payment creation failed:\n$response</pre>";
        }
    }

    public function paymentSuccess()
    {
        echo "<h2>✅ Payment Success (Dummy Page)</h2>";
    }
}
