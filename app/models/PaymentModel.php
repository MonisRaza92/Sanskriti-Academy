<?php
require_once __DIR__ . '/../../core/database.php';

class PaymentModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function createTransaction(array $data): int
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO payments (user_id, course_id, order_id, gateway, amount, status)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            (int)($data['user_id'] ?? 0) ?: null,
            (int)($data['course_id'] ?? 0) ?: null,
            $data['order_id'],
            $data['gateway'] ?? 'unknown',
            (float)$data['amount'],
            $data['status'] ?? 'pending',
        ]);
        return (int)$this->conn->lastInsertId();
    }

    public function markPaid(string $orderId, string $gatewayPaymentId = '', string $raw = ''): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM payments WHERE order_id = ? LIMIT 1");
        $stmt->execute([$orderId]);
        $payment = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$payment) return null;

        $upd = $this->conn->prepare(
            "UPDATE payments SET status = 'paid', gateway_payment_id = ?, raw_response = ? WHERE order_id = ?"
        );
        $upd->execute([$gatewayPaymentId, $raw, $orderId]);

        if (!empty($payment['user_id']) && !empty($payment['course_id'])) {
            require_once __DIR__ . '/CoursesModel.php';
            (new CourseModel())->enrollUser((int)$payment['user_id'], (int)$payment['course_id'], (int)$payment['id']);
        }
        return $payment;
    }

    public function markFailed(string $orderId, string $raw = ''): void
    {
        $this->conn->prepare("UPDATE payments SET status = 'failed', raw_response = ? WHERE order_id = ?")->execute([$raw, $orderId]);
    }

    public function getTransaction(string $orderId): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM payments WHERE order_id = ? LIMIT 1");
        $stmt->execute([$orderId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
