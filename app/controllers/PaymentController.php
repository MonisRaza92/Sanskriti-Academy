<?php
require_once __DIR__ . '/../models/PaymentModel.php';
require_once __DIR__ . '/../models/CoursesModel.php';
require_once __DIR__ . '/../../core/PaymentGateway.php';

class PaymentController
{
    private $paymentModel;
    private $courseModel;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->courseModel = new CourseModel();
    }

    public function buyCourse(): void
    {
        Middleware::requireAuth();
        $courseId = (int)($_GET['course_id'] ?? 0);
        $course = $this->courseModel->getCourseById($courseId);
        if (!$course) {
            die('Course not found.');
        }

        $userId = (int)$_SESSION['user_id'];
        if ($this->courseModel->isUserEnrolled($userId, $courseId)) {
            header("Location: ?url=course-details&id={$courseId}");
            exit;
        }

        // Free course: enroll immediately
        if ((float)$course['price'] <= 0) {
            $this->courseModel->enrollUser($userId, $courseId);
            Security::setFlash('success', 'Enrolled in free course!');
            header("Location: ?url=course-details&id={$courseId}");
            exit;
        }

        $gateways = PaymentGateway::getActiveGateways();
        $flash = Security::getFlash();
        include __DIR__ . '/../views/payments/checkout.php';
    }

    public function payment(): void
    {
        Middleware::requireAuth();
        Security::verifyCsrf();

        $courseId = (int)($_POST['course_id'] ?? 0);
        $gateway = $_POST['gateway'] ?? '';
        $course = $this->courseModel->getCourseById($courseId);
        if (!$course) {
            die('Course not found.');
        }

        $user = $_SESSION['user'];
        $amount = (float)$course['price'];
        $orderId = 'ORD_' . date('YmdHis') . '_' . strtoupper(bin2hex(random_bytes(3)));

        $this->paymentModel->createTransaction([
            'user_id' => $user['id'],
            'course_id' => $courseId,
            'order_id' => $orderId,
            'gateway' => $gateway,
            'amount' => $amount,
            'status' => 'pending',
        ]);

        if ($gateway === 'razorpay') {
            $res = PaymentGateway::createRazorpayOrder($orderId, $amount);
            if ($res['success']) {
                $rzpOrderId = $res['rzp_order_id'];
                $keyId = $res['key_id'];
                include __DIR__ . '/../views/payments/razorpay-checkout.php';
                return;
            }
            Security::setFlash('danger', $res['error']);
        } elseif ($gateway === 'cashfree') {
            $res = PaymentGateway::createCashfreeOrder($orderId, $amount, $user);
            if ($res['success']) {
                $paymentSessionId = $res['payment_session_id'];
                $cfMode = $res['mode'];
                include __DIR__ . '/../views/payments/cashfree-checkout.php';
                return;
            }
            Security::setFlash('danger', $res['error']);
        } elseif ($gateway === 'phonepe') {
            $res = PaymentGateway::initiatePhonePe($orderId, $amount, $user);
            if ($res['success']) {
                header('Location: ' . $res['redirect_url']);
                exit;
            }
            Security::setFlash('danger', $res['error']);
        } elseif ($gateway === 'paytm') {
            $cfg = PaymentGateway::getPaytmConfig($orderId, $amount, $user);
            include __DIR__ . '/../views/payments/paytm-checkout.php';
            return;
        } else {
            Security::setFlash('danger', 'Selected payment gateway is not active.');
        }

        header("Location: ?url=buy-course&course_id={$courseId}");
        exit;
    }

    public function callback(): void
    {
        $gateway = $_GET['gateway'] ?? '';
        $orderId = $_REQUEST['order_id'] ?? $_POST['ORDERID'] ?? '';

        if ($gateway === 'razorpay') {
            $rzpOrderId = $_POST['razorpay_order_id'] ?? '';
            $rzpPaymentId = $_POST['razorpay_payment_id'] ?? '';
            $rzpSig = $_POST['razorpay_signature'] ?? '';
            if (PaymentGateway::verifyRazorpaySignature($rzpOrderId, $rzpPaymentId, $rzpSig)) {
                $this->paymentModel->markPaid($orderId, $rzpPaymentId, json_encode($_POST));
                header("Location: ?url=payment-success&order_id=" . urlencode($orderId));
                exit;
            }
        } elseif ($gateway === 'cashfree') {
            if ($orderId && PaymentGateway::verifyCashfreeOrder($orderId)) {
                $this->paymentModel->markPaid($orderId, $orderId, json_encode($_GET));
                header("Location: ?url=payment-success&order_id=" . urlencode($orderId));
                exit;
            }
        } elseif ($gateway === 'phonepe') {
            if ($orderId && PaymentGateway::verifyPhonePeStatus($orderId)) {
                $this->paymentModel->markPaid($orderId, $orderId, json_encode($_REQUEST));
                header("Location: ?url=payment-success&order_id=" . urlencode($orderId));
                exit;
            }
        } elseif ($gateway === 'paytm') {
            if (($_POST['STATUS'] ?? '') === 'TXN_SUCCESS' && $orderId !== '') {
                $this->paymentModel->markPaid($orderId, $_POST['TXNID'] ?? '', json_encode($_POST));
                header("Location: ?url=payment-success&order_id=" . urlencode($orderId));
                exit;
            }
        }

        if ($orderId !== '') {
            $this->paymentModel->markFailed($orderId, json_encode($_REQUEST));
        }
        header("Location: ?url=payment-fail");
        exit;
    }

    /**
     * Unified Webhook Endpoint for Razorpay, Cashfree, PhonePe, Paytm
     * URL: ?url=paymentWebhook&gateway=razorpay|cashfree|phonepe|paytm
     */
    public function webhook(): void
    {
        $gateway = $_GET['gateway'] ?? '';
        $rawBody = file_get_contents('php://input');
        $data = json_decode($rawBody, true) ?: $_POST;

        if ($gateway === 'razorpay') {
            $sig = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
            $secret = setting('pg_razorpay_webhook_secret');
            if ($secret !== '' && hash_equals(hash_hmac('sha256', $rawBody, $secret), $sig)) {
                $orderId = $data['payload']['payment']['entity']['notes']['order_id']
                    ?? ($data['payload']['order']['entity']['receipt'] ?? '');
                $payId = $data['payload']['payment']['entity']['id'] ?? '';
                if (($data['event'] ?? '') === 'payment.captured' && $orderId !== '') {
                    $this->paymentModel->markPaid($orderId, $payId, $rawBody);
                }
                http_response_code(200);
                echo json_encode(['status' => 'ok']);
                return;
            }
            http_response_code(400);
            return;
        }

        if ($gateway === 'cashfree') {
            $ts = $_SERVER['HTTP_X_WEBHOOK_TIMESTAMP'] ?? '';
            $sig = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '';
            $secret = setting('pg_cashfree_webhook_secret') ?: setting('pg_cashfree_secret_key');
            $computed = base64_encode(hash_hmac('sha256', $ts . $rawBody, $secret, true));
            if ($secret !== '' && hash_equals($computed, $sig)) {
                $orderId = $data['data']['order']['order_id'] ?? '';
                $payId = (string)($data['data']['payment']['cf_payment_id'] ?? '');
                if (($data['type'] ?? '') === 'PAYMENT_SUCCESS_WEBHOOK' && $orderId !== '') {
                    $this->paymentModel->markPaid($orderId, $payId, $rawBody);
                }
                http_response_code(200);
                echo json_encode(['status' => 'ok']);
                return;
            }
            http_response_code(400);
            return;
        }

        if ($gateway === 'phonepe') {
            $decoded = isset($data['response']) ? json_decode(base64_decode($data['response']), true) : $data;
            $orderId = $decoded['data']['merchantTransactionId'] ?? '';
            if (($decoded['code'] ?? '') === 'PAYMENT_SUCCESS' && $orderId !== '' && PaymentGateway::verifyPhonePeStatus($orderId)) {
                $this->paymentModel->markPaid($orderId, $decoded['data']['transactionId'] ?? '', $rawBody);
            }
            http_response_code(200);
            echo json_encode(['status' => 'ok']);
            return;
        }

        if ($gateway === 'paytm') {
            $orderId = $data['ORDERID'] ?? '';
            if (($data['STATUS'] ?? '') === 'TXN_SUCCESS' && $orderId !== '') {
                $this->paymentModel->markPaid($orderId, $data['TXNID'] ?? '', $rawBody);
            }
            http_response_code(200);
            echo json_encode(['status' => 'ok']);
            return;
        }

        http_response_code(404);
    }

    public function paymentSuccess(): void
    {
        $orderId = $_GET['order_id'] ?? '';
        $payment = $orderId ? $this->paymentModel->getTransaction($orderId) : null;
        include __DIR__ . '/../views/payments/success.php';
    }

    public function paymentFail(): void
    {
        include __DIR__ . '/../views/payments/failed.php';
    }
}
