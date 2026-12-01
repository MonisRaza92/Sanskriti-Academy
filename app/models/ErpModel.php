<?php
require_once __DIR__ . '/../../core/database.php';

/**
 * Unified ERP & CRM Model:
 * Enquiries (CRM Leads), Batches, Student Enrollments, Fee Invoices, Transactions, Reminders, Attendance.
 */
class ErpModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    /* ======================== DASHBOARD SUMMARY ======================== */
    public function getErpStats(): array
    {
        $stats = [
            'total_students' => 0,
            'new_enquiries' => 0,
            'active_batches' => 0,
            'total_collected' => 0.00,
            'total_due' => 0.00,
            'overdue_invoices' => 0,
        ];

        $stats['total_students'] = (int)$this->conn->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
        $stats['new_enquiries'] = (int)$this->conn->query("SELECT COUNT(*) FROM enquiries WHERE status IN ('new','follow_up')")->fetchColumn();
        $stats['active_batches'] = (int)$this->conn->query("SELECT COUNT(*) FROM batches WHERE status = 'active'")->fetchColumn();
        $stats['total_collected'] = (float)$this->conn->query("SELECT COALESCE(SUM(amount),0) FROM fee_transactions")->fetchColumn();
        $stats['total_due'] = (float)$this->conn->query("SELECT COALESCE(SUM(due_amount),0) FROM fee_invoices WHERE status != 'paid'")->fetchColumn();
        $stats['overdue_invoices'] = (int)$this->conn->query("SELECT COUNT(*) FROM fee_invoices WHERE status != 'paid' AND due_date < CURDATE()")->fetchColumn();

        return $stats;
    }

    /* ======================== CRM ENQUIRIES ======================== */
    public function createEnquiry(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO enquiries (applicant_type, parent_name, parent_phone, parent_email, relation, name, phone, email, class_interested, source, message, children_json, estimated_fee)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)"
        );
        return $stmt->execute([
            $data['applicant_type'] ?? 'self',
            $data['parent_name'] ?? null,
            $data['parent_phone'] ?? null,
            $data['parent_email'] ?? null,
            $data['relation'] ?? null,
            $data['name'],
            $data['phone'],
            $data['email'] ?? null,
            $data['class_interested'] ?? null,
            $data['source'] ?? 'website',
            $data['message'] ?? null,
            $data['children_json'] ?? null,
            (float)($data['estimated_fee'] ?? 0)
        ]);
    }

    public function getEnquiries(?string $status = null): array
    {
        if ($status && $status !== 'all') {
            $stmt = $this->conn->prepare("SELECT * FROM enquiries WHERE status = ? ORDER BY created_at DESC");
            $stmt->execute([$status]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $this->conn->query("SELECT * FROM enquiries ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateEnquiry(int $id, string $status, ?string $followUpDate, string $notes): bool
    {
        $stmt = $this->conn->prepare("UPDATE enquiries SET status=?, follow_up_date=?, admin_notes=? WHERE id=?");
        return $stmt->execute([$status, $followUpDate ?: null, $notes, $id]);
    }

    public function deleteEnquiry(int $id): bool
    {
        return $this->conn->prepare("DELETE FROM enquiries WHERE id = ?")->execute([$id]);
    }

    /* ======================== BATCHES & STUDENTS ======================== */
    public function getBatches(): array
    {
        return $this->conn->query(
            "SELECT b.*, t.name AS teacher_name,
             (SELECT COUNT(*) FROM student_batches sb WHERE sb.batch_id = b.id AND sb.status = 'active') AS student_count
             FROM batches b
             LEFT JOIN teachers t ON b.teacher_id = t.id
             ORDER BY b.created_at DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveBatch(array $data, ?int $id = null): bool
    {
        $teacherId = !empty($data['teacher_id']) ? (int)$data['teacher_id'] : null;
        $classId = !empty($data['class_id']) ? (int)$data['class_id'] : null;
        $subjectId = !empty($data['subject_id']) ? (int)$data['subject_id'] : null;
        $classLevel = $data['class_level'] ?? '';
        $subjectName = $data['subject'] ?? '';

        if ($classId && $classLevel === '') {
            $cStmt = $this->conn->prepare("SELECT class_name FROM classes WHERE id = ?");
            $cStmt->execute([$classId]);
            $classLevel = $cStmt->fetchColumn() ?: '';
        }
        if ($subjectId && $subjectName === '') {
            $sStmt = $this->conn->prepare("SELECT subject_name FROM subjects WHERE id = ?");
            $sStmt->execute([$subjectId]);
            $subjectName = $sStmt->fetchColumn() ?: '';
        }

        $startDate = !empty($data['start_date']) ? $data['start_date'] : null;
        if ($id) {
            $stmt = $this->conn->prepare(
                "UPDATE batches SET batch_name=?, class_id=?, class_level=?, subject_id=?, subject=?, teacher_id=?, timing=?, monthly_fee=?, start_date=?, status=? WHERE id=?"
            );
            return $stmt->execute([
                $data['batch_name'], $classId, $classLevel, $subjectId, $subjectName, $teacherId,
                $data['timing'], (float)$data['monthly_fee'], $startDate, $data['status'], $id
            ]);
        }
        $stmt = $this->conn->prepare(
            "INSERT INTO batches (batch_name, class_id, class_level, subject_id, subject, teacher_id, timing, monthly_fee, start_date, status) VALUES (?,?,?,?,?,?,?,?,?,?)"
        );
        return $stmt->execute([
            $data['batch_name'], $classId, $classLevel, $subjectId, $subjectName, $teacherId,
            $data['timing'], (float)$data['monthly_fee'], $startDate, $data['status'] ?? 'active'
        ]);
    }

    public function deleteBatch(int $id): bool
    {
        return $this->conn->prepare("DELETE FROM batches WHERE id = ?")->execute([$id]);
    }

    public function assignStudentToBatch(int $userId, int $batchId, string $rollNo = ''): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO student_batches (user_id, batch_id, roll_no, joined_at, status)
             VALUES (?, ?, ?, CURDATE(), 'active')
             ON DUPLICATE KEY UPDATE roll_no = VALUES(roll_no), status = 'active'"
        );
        return $stmt->execute([$userId, $batchId, $rollNo ?: null]);
    }

    public function getStudentsInBatch(int $batchId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT u.id, u.name, u.email, u.number, sb.roll_no, sb.joined_at
             FROM student_batches sb
             JOIN users u ON sb.user_id = u.id
             WHERE sb.batch_id = ? AND sb.status = 'active'
             ORDER BY u.name ASC"
        );
        $stmt->execute([$batchId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllStudents(): array
    {
        return $this->conn->query("SELECT id, name, email, number, class FROM users WHERE role = 'user' ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ======================== FEE MANAGEMENT ======================== */
    public function syncOverdueStatuses(): void
    {
        $this->conn->query("UPDATE fee_invoices SET status = 'overdue' WHERE status IN ('pending','partial') AND due_amount > 0 AND due_date < CURDATE()");
    }

    public function createInvoice(array $data): bool
    {
        $total = (float)$data['total_amount'];
        $discount = (float)($data['discount'] ?? 0);
        $due = max(0, $total - $discount);
        $invoiceNo = 'INV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $batchId = !empty($data['batch_id']) ? (int)$data['batch_id'] : null;
        $billingMonth = $data['billing_month'] ?? null;

        $stmt = $this->conn->prepare(
            "INSERT INTO fee_invoices (invoice_no, user_id, batch_id, billing_month, title, total_amount, discount, paid_amount, due_amount, due_date, status, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, 0.00, ?, ?, ?, ?)"
        );
        $status = ($due <= 0) ? 'paid' : ((strtotime($data['due_date']) < strtotime(date('Y-m-d'))) ? 'overdue' : 'pending');
        return $stmt->execute([
            $invoiceNo, (int)$data['user_id'], $batchId, $billingMonth, $data['title'],
            $total, $discount, $due, $data['due_date'], $status, $data['notes'] ?? null
        ]);
    }

    /**
     * Automatically generate monthly fee invoices from enrolled batches for a given month (YYYY-MM).
     * Never deletes or overwrites previous months' unpaid invoices, so overdue balances accumulate naturally.
     */
    public function syncMonthlyBatchFees(?string $month = null): int
    {
        $month = $month ?: date('Y-m');
        $monthLabel = date('M Y', strtotime($month . '-01'));
        $dueDate = $month . '-10'; // 10th of the billing month

        $students = $this->conn->query(
            "SELECT sb.user_id, GROUP_CONCAT(CONCAT(b.batch_name, ' (₹', ROUND(b.monthly_fee,0), ')') SEPARATOR ', ') AS batch_summary,
                    SUM(b.monthly_fee) AS total_fee, MIN(b.id) AS first_batch_id
             FROM student_batches sb
             JOIN batches b ON sb.batch_id = b.id
             JOIN users u ON sb.user_id = u.id
             WHERE sb.status = 'active' AND b.status = 'active' AND b.monthly_fee > 0 AND u.role = 'user'
             GROUP BY sb.user_id"
        )->fetchAll(PDO::FETCH_ASSOC);

        $chk = $this->conn->prepare("SELECT id FROM fee_invoices WHERE user_id = ? AND billing_month = ? LIMIT 1");
        $created = 0;
        foreach ($students as $st) {
            $chk->execute([(int)$st['user_id'], $month]);
            if ($chk->fetchColumn()) {
                continue; // Already billed for this month
            }
            $this->createInvoice([
                'user_id' => (int)$st['user_id'],
                'batch_id' => (int)$st['first_batch_id'],
                'billing_month' => $month,
                'title' => "Monthly Fee ({$monthLabel}): " . $st['batch_summary'],
                'total_amount' => (float)$st['total_fee'],
                'discount' => 0,
                'due_date' => $dueDate,
                'notes' => 'Auto-generated from enrolled subject batches.',
            ]);
            $created++;
        }
        $this->syncOverdueStatuses();
        return $created;
    }

    /**
     * Collect full or partial payment across a student's pending/overdue invoices (oldest first).
     */
    public function recordStudentPayment(int $userId, float $amount, string $mode, string $refNo, ?int $collectedBy, string $remarks = ''): array
    {
        if ($amount <= 0) {
            return ['success' => false, 'error' => 'Amount must be greater than zero.'];
        }
        $stmt = $this->conn->prepare("SELECT * FROM fee_invoices WHERE user_id = ? AND due_amount > 0 ORDER BY due_date ASC, id ASC");
        $stmt->execute([$userId]);
        $pending = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($pending)) {
            return ['success' => false, 'error' => 'No pending dues found for this student.'];
        }

        $remaining = $amount;
        $receipts = [];
        foreach ($pending as $inv) {
            if ($remaining <= 0) break;
            $payNow = min($remaining, (float)$inv['due_amount']);
            $res = $this->recordPayment((int)$inv['id'], $payNow, $mode, $refNo, $collectedBy, $remarks);
            if ($res['success']) {
                $receipts[] = $res['receipt_no'];
                $remaining -= $payNow;
            }
        }

        return ['success' => !empty($receipts), 'receipt_no' => implode(', ', $receipts)];
    }

    public function buildSmartReminderText(array $student, array $pendingInvoices, float $totalDue): string
    {
        $inst = function_exists('setting') ? setting('institute_name', 'Sanskriti Academy') : 'Sanskriti Academy';
        $lines = ["Dear " . ($student['parent_name'] ?: $student['name']) . ","];
        $lines[] = "Fee Reminder from {$inst} for Student: {$student['name']}" . (!empty($student['username']) ? " ({$student['username']})" : "") . ".";
        if (!empty($student['batch_names_text'])) {
            $lines[] = "Enrolled Batches: {$student['batch_names_text']}";
        }
        if (!empty($pendingInvoices)) {
            $lines[] = "\nPending Fee Breakdown:";
            foreach ($pendingInvoices as $inv) {
                $lateDays = (int)$inv['days_late'];
                $lateTag = $lateDays > 0 ? " [LATE by {$lateDays} days]" : " [Due: {$inv['due_date']}]";
                $lines[] = "- {$inv['title']}: Rs." . number_format((float)$inv['due_amount'], 0) . $lateTag;
            }
        }
        $lines[] = "\nTotal Pending Fee: Rs." . number_format($totalDue, 0);
        $lines[] = "Please pay at the earliest to avoid late inconvenience. Thank you!";
        return implode("\n", $lines);
    }

    public function getStudentsWithFeeReport(array $filters = []): array
    {
        $this->syncOverdueStatuses();

        $sql = "SELECT u.*, p.name AS parent_name, p.number AS parent_phone, p.email AS parent_email, p.username AS parent_username
                FROM users u
                LEFT JOIN users p ON u.parent_id = p.id
                WHERE u.role = 'user'";
        $params = [];

        if (!empty($filters['search'])) {
            $q = '%' . trim($filters['search']) . '%';
            $sql .= " AND (u.name LIKE ? OR u.username LIKE ? OR u.number LIKE ? OR u.email LIKE ?)";
            array_push($params, $q, $q, $q, $q);
        }
        if (!empty($filters['class'])) {
            $sql .= " AND u.class = ?";
            $params[] = $filters['class'];
        }
        $sql .= " ORDER BY u.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch all active batch enrollments & invoices in bulk
        $batchRows = $this->conn->query(
            "SELECT sb.user_id, b.id AS batch_id, b.batch_name, b.subject, b.timing, b.monthly_fee
             FROM student_batches sb
             JOIN batches b ON sb.batch_id = b.id
             WHERE sb.status = 'active'"
        )->fetchAll(PDO::FETCH_ASSOC);

        $batchesByUser = [];
        foreach ($batchRows as $br) {
            $batchesByUser[(int)$br['user_id']][] = $br;
        }

        $invRows = $this->conn->query(
            "SELECT *, GREATEST(0, DATEDIFF(CURDATE(), due_date)) AS days_late FROM fee_invoices ORDER BY due_date ASC"
        )->fetchAll(PDO::FETCH_ASSOC);

        $invsByUser = [];
        foreach ($invRows as $ir) {
            $invsByUser[(int)$ir['user_id']][] = $ir;
        }

        $result = [];
        $batchFilter = !empty($filters['batch_id']) ? (int)$filters['batch_id'] : 0;
        $feeFilter = $filters['fee_status'] ?? 'all';

        foreach ($students as $st) {
            $uid = (int)$st['id'];
            $stBatches = $batchesByUser[$uid] ?? [];

            if ($batchFilter > 0) {
                $inBatch = false;
                foreach ($stBatches as $sb) {
                    if ((int)$sb['batch_id'] === $batchFilter) { $inBatch = true; break; }
                }
                if (!$inBatch) continue;
            }

            $monthlyBatchFee = 0.0;
            $batchNames = [];
            foreach ($stBatches as $sb) {
                $monthlyBatchFee += (float)$sb['monthly_fee'];
                $batchNames[] = $sb['batch_name'] . ' (₹' . number_format((float)$sb['monthly_fee'], 0) . ')';
            }

            $stInvs = $invsByUser[$uid] ?? [];
            $totalBilled = 0.0;
            $totalPaid = 0.0;
            $totalDue = 0.0;
            $overdueCount = 0;
            $maxDaysLate = 0;
            $pendingInvs = [];

            foreach ($stInvs as $iv) {
                $net = max(0, (float)$iv['total_amount'] - (float)$iv['discount']);
                $totalBilled += $net;
                $totalPaid += (float)$iv['paid_amount'];
                $due = (float)$iv['due_amount'];
                if ($due > 0) {
                    $totalDue += $due;
                    $pendingInvs[] = $iv;
                    if ($iv['status'] === 'overdue' || (int)$iv['days_late'] > 0) {
                        $overdueCount++;
                        $maxDaysLate = max($maxDaysLate, (int)$iv['days_late']);
                    }
                }
            }

            if ($feeFilter === 'due' && $totalDue <= 0) continue;
            if ($feeFilter === 'overdue' && $overdueCount === 0) continue;
            if ($feeFilter === 'paid' && ($totalDue > 0 || $totalBilled <= 0)) continue;

            $st['batches'] = $stBatches;
            $st['batch_names_text'] = implode(', ', $batchNames);
            $st['monthly_batch_fee'] = $monthlyBatchFee;
            $st['total_billed'] = $totalBilled;
            $st['total_paid'] = $totalPaid;
            $st['total_due'] = $totalDue;
            $st['overdue_count'] = $overdueCount;
            $st['max_days_late'] = $maxDaysLate;
            $st['pending_invoices'] = $pendingInvs;
            $st['reminder_text'] = $this->buildSmartReminderText($st, $pendingInvs, $totalDue);

            $result[] = $st;
        }

        return $result;
    }

    public function getParentsReport(): array
    {
        $parents = $this->conn->query("SELECT * FROM users WHERE role = 'parent' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        $studentsReport = $this->getStudentsWithFeeReport();

        $childrenByParent = [];
        foreach ($studentsReport as $sr) {
            if (!empty($sr['parent_id'])) {
                $childrenByParent[(int)$sr['parent_id']][] = $sr;
            }
        }

        foreach ($parents as &$p) {
            $pid = (int)$p['id'];
            $children = $childrenByParent[$pid] ?? [];
            $familyDue = 0.0;
            $familyPaid = 0.0;
            foreach ($children as $ch) {
                $familyDue += (float)$ch['total_due'];
                $familyPaid += (float)$ch['total_paid'];
            }
            $p['children'] = $children;
            $p['family_due'] = $familyDue;
            $p['family_paid'] = $familyPaid;
        }

        return $parents;
    }

    public function getInvoices(?string $status = null): array
    {
        $this->syncOverdueStatuses();
        $sql = "SELECT fi.*, u.name AS student_name, u.email AS student_email, u.number AS student_phone, b.batch_name
                FROM fee_invoices fi
                JOIN users u ON fi.user_id = u.id
                LEFT JOIN batches b ON fi.batch_id = b.id";
        if ($status && $status !== 'all') {
            $stmt = $this->conn->prepare($sql . " WHERE fi.status = ? ORDER BY fi.due_date ASC, fi.id DESC");
            $stmt->execute([$status]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $this->conn->query($sql . " ORDER BY fi.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentInvoices(int $userId): array
    {
        $this->syncOverdueStatuses();
        $stmt = $this->conn->prepare(
            "SELECT fi.*, b.batch_name
             FROM fee_invoices fi
             LEFT JOIN batches b ON fi.batch_id = b.id
             WHERE fi.user_id = ?
             ORDER BY fi.created_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function recordPayment(int $invoiceId, float $amount, string $mode, string $refNo, ?int $collectedBy, string $remarks = ''): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM fee_invoices WHERE id = ?");
        $stmt->execute([$invoiceId]);
        $inv = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$inv) {
            return ['success' => false, 'error' => 'Invoice not found.'];
        }
        if ($amount <= 0) {
            return ['success' => false, 'error' => 'Payment amount must be greater than zero.'];
        }

        $this->conn->beginTransaction();
        try {
            $receiptNo = 'RCPT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $txStmt = $this->conn->prepare(
                "INSERT INTO fee_transactions (receipt_no, invoice_id, user_id, amount, payment_mode, reference_no, collected_by, remarks)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $txStmt->execute([$receiptNo, $invoiceId, $inv['user_id'], $amount, $mode, $refNo ?: null, $collectedBy, $remarks ?: null]);

            $newPaid = (float)$inv['paid_amount'] + $amount;
            $netPayable = max(0, (float)$inv['total_amount'] - (float)$inv['discount']);
            $newDue = max(0, $netPayable - $newPaid);
            $newStatus = ($newDue <= 0) ? 'paid' : 'partial';

            $updStmt = $this->conn->prepare("UPDATE fee_invoices SET paid_amount = ?, due_amount = ?, status = ? WHERE id = ?");
            $updStmt->execute([$newPaid, $newDue, $newStatus, $invoiceId]);

            $this->conn->commit();
            return ['success' => true, 'receipt_no' => $receiptNo];
        } catch (Throwable $e) {
            $this->conn->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getTransactions(int $limit = 50): array
    {
        $stmt = $this->conn->prepare(
            "SELECT ft.*, fi.invoice_no, fi.title AS invoice_title, u.name AS student_name
             FROM fee_transactions ft
             JOIN fee_invoices fi ON ft.invoice_id = fi.id
             JOIN users u ON ft.user_id = u.id
             ORDER BY ft.paid_at DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function logFeeReminder(int $invoiceId, int $userId, string $channel, string $message, ?int $sentBy): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO fee_reminders (invoice_id, user_id, channel, message, sent_by) VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$invoiceId, $userId, $channel, $message, $sentBy]);
    }

    public function getReminders(int $limit = 50): array
    {
        $stmt = $this->conn->prepare(
            "SELECT fr.*, fi.invoice_no, u.name AS student_name, u.number AS student_phone
             FROM fee_reminders fr
             JOIN fee_invoices fi ON fr.invoice_id = fi.id
             JOIN users u ON fr.user_id = u.id
             ORDER BY fr.sent_at DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ======================== ATTENDANCE ======================== */
    public function markAttendance(int $batchId, string $date, array $statuses, ?int $markedBy): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO attendance (batch_id, user_id, attendance_date, status, marked_by)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE status = VALUES(status), marked_by = VALUES(marked_by)"
        );
        foreach ($statuses as $userId => $status) {
            if (!in_array($status, ['present', 'absent', 'late'], true)) {
                $status = 'present';
            }
            $stmt->execute([$batchId, (int)$userId, $date, $status, $markedBy]);
        }
        return true;
    }

    public function getAttendanceByBatchAndDate(int $batchId, string $date): array
    {
        $stmt = $this->conn->prepare("SELECT user_id, status FROM attendance WHERE batch_id = ? AND attendance_date = ?");
        $stmt->execute([$batchId, $date]);
        $map = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $map[$row['user_id']] = $row['status'];
        }
        return $map;
    }

    public function getStudentAttendanceSummary(int $userId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT b.batch_name,
                    COUNT(*) AS total_classes,
                    SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) AS present_count,
                    SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) AS absent_count,
                    SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) AS late_count
             FROM attendance a
             JOIN batches b ON a.batch_id = b.id
             WHERE a.user_id = ?
             GROUP BY a.batch_id"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ======================== ENROLLMENTS ======================== */
    public function getStudentEnrollments(int $userId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT e.*, c.course_name, c.thumbnail, c.teacher_name, c.category, c.class
             FROM enrollments e
             JOIN courses c ON e.course_id = c.id
             WHERE e.user_id = ? AND e.status = 'active'
             ORDER BY e.enrolled_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ======================== CLASSES & SUBJECTS ======================== */
    public function getClasses(bool $onlyActive = false): array
    {
        $sql = "SELECT c.*,
                (SELECT COUNT(*) FROM subjects s WHERE s.class_id = c.id AND s.is_active = 1) AS subject_count,
                (SELECT COUNT(*) FROM batches b WHERE b.class_id = c.id AND b.status = 'active') AS batch_count
                FROM classes c"
            . ($onlyActive ? " WHERE c.is_active = 1" : "")
            . " ORDER BY c.display_order ASC, c.id ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveClass(array $data, ?int $id = null): bool
    {
        if ($id) {
            $stmt = $this->conn->prepare("UPDATE classes SET class_name=?, description=?, display_order=?, is_active=? WHERE id=?");
            return $stmt->execute([$data['class_name'], $data['description'], (int)$data['display_order'], (int)$data['is_active'], $id]);
        }
        $stmt = $this->conn->prepare("INSERT INTO classes (class_name, description, display_order, is_active) VALUES (?,?,?,?)");
        return $stmt->execute([$data['class_name'], $data['description'], (int)$data['display_order'], (int)$data['is_active']]);
    }

    public function deleteClass(int $id): bool
    {
        $this->conn->prepare("DELETE FROM subjects WHERE class_id = ?")->execute([$id]);
        return $this->conn->prepare("DELETE FROM classes WHERE id = ?")->execute([$id]);
    }

    public function getSubjects(?int $classId = null, bool $onlyActive = false): array
    {
        $sql = "SELECT s.*, c.class_name FROM subjects s JOIN classes c ON s.class_id = c.id WHERE 1=1";
        $params = [];
        if ($classId) {
            $sql .= " AND s.class_id = ?";
            $params[] = $classId;
        }
        if ($onlyActive) {
            $sql .= " AND s.is_active = 1";
        }
        $sql .= " ORDER BY c.display_order ASC, s.subject_name ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveSubject(int $classId, string $subjectName, int $isActive = 1): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO subjects (class_id, subject_name, is_active) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE is_active = VALUES(is_active)"
        );
        return $stmt->execute([$classId, $subjectName, $isActive]);
    }

    public function deleteSubject(int $id): bool
    {
        return $this->conn->prepare("DELETE FROM subjects WHERE id = ?")->execute([$id]);
    }

    public function getActiveBatches(): array
    {
        return $this->conn->query(
            "SELECT b.*, c.class_name, t.name AS teacher_name
             FROM batches b
             LEFT JOIN classes c ON b.class_id = c.id
             LEFT JOIN teachers t ON b.teacher_id = t.id
             WHERE b.status = 'active'
             ORDER BY b.batch_name ASC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ======================== REGISTRATION REQUESTS (APPROVAL FLOW) ======================== */
    public function createRegistrationRequest(array $data): array
    {
        // Check if email already exists in users or pending requests
        $uCheck = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $uCheck->execute([$data['email']]);
        if ($uCheck->fetchColumn()) {
            return ['success' => false, 'error' => 'Email is already registered. Please login.'];
        }

        $rCheck = $this->conn->prepare("SELECT id, status FROM registration_requests WHERE email = ? ORDER BY id DESC LIMIT 1");
        $rCheck->execute([$data['email']]);
        $existingReq = $rCheck->fetch(PDO::FETCH_ASSOC);
        if ($existingReq && $existingReq['status'] === 'pending') {
            return ['success' => false, 'error' => 'A registration request with this email is already pending admin approval.'];
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO registration_requests (name, email, number, password_hash, dob, city, class_id, class_name, subjects_selected, batch_id, batch_name, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
        );
        $ok = $stmt->execute([
            $data['name'], $data['email'], $data['number'], $data['password_hash'],
            $data['dob'], $data['city'], $data['class_id'] ?: null, $data['class_name'],
            $data['subjects_selected'], $data['batch_id'] ?: null, $data['batch_name']
        ]);
        return ['success' => $ok, 'error' => $ok ? null : 'Could not save registration request.'];
    }

    public function getRegistrationRequests(?string $status = 'pending'): array
    {
        if ($status && $status !== 'all') {
            $stmt = $this->conn->prepare("SELECT * FROM registration_requests WHERE status = ? ORDER BY created_at DESC");
            $stmt->execute([$status]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $this->conn->query("SELECT * FROM registration_requests ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPendingRegistrationCount(): int
    {
        return (int)$this->conn->query("SELECT COUNT(*) FROM registration_requests WHERE status = 'pending'")->fetchColumn();
    }

    public function approveRegistration(int $requestId, ?int $adminId, string $remark = ''): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM registration_requests WHERE id = ? AND status = 'pending'");
        $stmt->execute([$requestId]);
        $req = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$req) {
            return ['success' => false, 'error' => 'Pending registration request not found.'];
        }

        $uCheck = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $uCheck->execute([$req['email']]);
        if ($uCheck->fetchColumn()) {
            return ['success' => false, 'error' => 'User with this email already exists.'];
        }

        $this->conn->beginTransaction();
        try {
            $insUser = $this->conn->prepare(
                "INSERT INTO users (name, email, number, password, city, class, course, dob, role)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'user')"
            );
            $insUser->execute([
                $req['name'], $req['email'], $req['number'], $req['password_hash'],
                $req['city'], $req['class_name'], $req['subjects_selected'], $req['dob']
            ]);
            $newUserId = (int)$this->conn->lastInsertId();

            // Assign to selected batch if provided
            if (!empty($req['batch_id'])) {
                $this->assignStudentToBatch($newUserId, (int)$req['batch_id']);
            }

            $upd = $this->conn->prepare(
                "UPDATE registration_requests SET status = 'approved', admin_remark = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?"
            );
            $upd->execute([$remark ?: 'Approved by admin', $adminId, $requestId]);

            $this->conn->commit();
            return ['success' => true, 'user_id' => $newUserId, 'name' => $req['name']];
        } catch (Throwable $e) {
            $this->conn->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function rejectRegistration(int $requestId, ?int $adminId, string $remark = ''): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE registration_requests SET status = 'rejected', admin_remark = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ? AND status = 'pending'"
        );
        return $stmt->execute([$remark ?: 'Rejected by admin', $adminId, $requestId]);
    }

    /* ======================== UNIFIED ADMISSION APPROVAL (PARENT + MULTI-CHILD) ======================== */
    private function generateUniqueUsername(string $prefix): string
    {
        do {
            $code = $prefix . strtoupper(bin2hex(random_bytes(2))) . rand(10, 99);
            $chk = $this->conn->prepare("SELECT id FROM users WHERE username = ?");
            $chk->execute([$code]);
        } while ($chk->fetchColumn());
        return $code;
    }

    public function approveEnquiryAndCreateAccounts(int $enquiryId, array $childrenInput, array $parentInput = []): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM enquiries WHERE id = ?");
        $stmt->execute([$enquiryId]);
        $enq = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$enq) {
            return ['success' => false, 'error' => 'Enquiry not found.'];
        }

        $this->conn->beginTransaction();
        try {
            $credentials = [];
            $parentId = null;

            // 1. Create or reuse Parent Account if applicant_type === 'parent'
            if ($enq['applicant_type'] === 'parent' || !empty($parentInput['create_parent'])) {
                $pEmail = trim($parentInput['email'] ?? $enq['parent_email'] ?? '');
                $pPhone = trim($parentInput['phone'] ?? $enq['parent_phone'] ?? $enq['phone']);
                $pName  = trim($parentInput['name'] ?? $enq['parent_name'] ?? $enq['name']);

                $existingParent = null;
                if ($pEmail !== '') {
                    $pChk = $this->conn->prepare("SELECT id, username FROM users WHERE email = ? AND role = 'parent' LIMIT 1");
                    $pChk->execute([$pEmail]);
                    $existingParent = $pChk->fetch(PDO::FETCH_ASSOC);
                }
                if (!$existingParent && $pPhone !== '') {
                    $pChk = $this->conn->prepare("SELECT id, username FROM users WHERE number = ? AND role = 'parent' LIMIT 1");
                    $pChk->execute([$pPhone]);
                    $existingParent = $pChk->fetch(PDO::FETCH_ASSOC);
                }

                if ($existingParent) {
                    $parentId = (int)$existingParent['id'];
                    $credentials[] = [
                        'type' => 'Parent (Existing)',
                        'name' => $pName,
                        'username' => $existingParent['username'] ?: $pPhone,
                        'password' => '(Existing password)',
                    ];
                } else {
                    $pUsername = !empty($parentInput['username']) ? trim($parentInput['username']) : $this->generateUniqueUsername('PAR-');
                    $pPassPlain = !empty($parentInput['password']) ? trim($parentInput['password']) : ('Par@' . rand(1000, 9999));
                    $pEmailSafe = $pEmail !== '' ? $pEmail : (strtolower($pUsername) . '@parent.local');

                    $insP = $this->conn->prepare(
                        "INSERT INTO users (username, name, email, number, password, city, role) VALUES (?, ?, ?, ?, ?, ?, 'parent')"
                    );
                    $insP->execute([
                        $pUsername, $pName, $pEmailSafe, $pPhone,
                        password_hash($pPassPlain, PASSWORD_DEFAULT), $enq['city'] ?? ''
                    ]);
                    $parentId = (int)$this->conn->lastInsertId();
                    $credentials[] = [
                        'type' => 'Parent',
                        'name' => $pName,
                        'username' => $pUsername,
                        'password' => $pPassPlain,
                    ];
                }
            }

            // 2. Create Student Account(s) + Assign Subject-Batches + Generate Fee Invoice
            foreach ($childrenInput as $idx => $child) {
                $sName = trim($child['name'] ?? '');
                if ($sName === '') continue;

                $sUsername = !empty($child['username']) ? trim($child['username']) : $this->generateUniqueUsername('STU-');
                $sPassPlain = !empty($child['password']) ? trim($child['password']) : ('Stu@' . rand(1000, 9999));
                $sEmail = trim($child['email'] ?? '');
                if ($sEmail === '') {
                    $sEmail = strtolower($sUsername) . '@student.local';
                }
                $sPhone = trim($child['phone'] ?? $enq['phone']);
                $sClass = trim($child['class_name'] ?? $enq['class_interested'] ?? '');
                $sSubjects = trim($child['subjects'] ?? '');
                $sDob = !empty($child['dob']) ? $child['dob'] : null;

                $insS = $this->conn->prepare(
                    "INSERT INTO users (username, name, email, number, password, class, course, dob, role, parent_id)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'user', ?)"
                );
                $insS->execute([
                    $sUsername, $sName, $sEmail, $sPhone,
                    password_hash($sPassPlain, PASSWORD_DEFAULT),
                    $sClass, $sSubjects, $sDob, $parentId
                ]);
                $studentId = (int)$this->conn->lastInsertId();

                // Assign selected batches and calculate Subject-Batch Fee
                $batchIds = $child['batch_ids'] ?? [];
                $totalFee = 0.0;
                $batchNames = [];
                if (!empty($batchIds)) {
                    $bStmt = $this->conn->prepare("SELECT id, batch_name, subject, monthly_fee FROM batches WHERE id = ?");
                    foreach ($batchIds as $bid) {
                        $bid = (int)$bid;
                        if ($bid <= 0) continue;
                        $this->assignStudentToBatch($studentId, $bid);
                        $bStmt->execute([$bid]);
                        $bRow = $bStmt->fetch(PDO::FETCH_ASSOC);
                        if ($bRow) {
                            $totalFee += (float)$bRow['monthly_fee'];
                            $batchNames[] = $bRow['subject'] . ' (' . $bRow['batch_name'] . ')';
                        }
                    }
                }

                // Auto-create Fee Invoice if fee > 0
                $discount = (float)($child['discount'] ?? 0);
                if ($totalFee > 0) {
                    $this->createInvoice([
                        'user_id' => $studentId,
                        'batch_id' => !empty($batchIds[0]) ? (int)$batchIds[0] : null,
                        'title' => 'Admission & Monthly Fee (' . implode(', ', $batchNames) . ')',
                        'total_amount' => $totalFee,
                        'discount' => $discount,
                        'due_date' => date('Y-m-d', strtotime('+7 days')),
                        'notes' => 'Auto-generated upon admission approval.',
                    ]);
                }

                $credentials[] = [
                    'type' => 'Student',
                    'name' => $sName,
                    'username' => $sUsername,
                    'password' => $sPassPlain,
                    'fee' => max(0, $totalFee - $discount),
                ];
            }

            $updEnq = $this->conn->prepare("UPDATE enquiries SET status = 'enrolled' WHERE id = ?");
            $updEnq->execute([$enquiryId]);

            $this->conn->commit();
            return ['success' => true, 'credentials' => $credentials];
        } catch (Throwable $e) {
            $this->conn->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getUsersWithHierarchy(): array
    {
        return $this->conn->query(
            "SELECT u.*, p.name AS parent_name, p.username AS parent_username, p.number AS parent_phone
             FROM users u
             LEFT JOIN users p ON u.parent_id = p.id
             ORDER BY u.role ASC, u.id DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateUserDetails(int $userId, array $data, ?array $batchIds = null): array
    {
        $username = trim($data['username'] ?? '');
        if ($username !== '') {
            $chk = $this->conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
            $chk->execute([$username, $userId]);
            if ($chk->fetchColumn()) {
                return ['success' => false, 'error' => 'Username is already taken by another user.'];
            }
        }

        $email = trim($data['email'] ?? '');
        if ($email !== '') {
            $eChk = $this->conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $eChk->execute([$email, $userId]);
            if ($eChk->fetchColumn()) {
                return ['success' => false, 'error' => 'Email is already in use by another user.'];
            }
        }

        $fields = [
            'name = ?',
            'username = ?',
            'email = ?',
            'number = ?',
            'city = ?',
            'class = ?',
            'dob = ?',
            'parent_id = ?',
        ];
        $params = [
            trim($data['name'] ?? ''),
            $username !== '' ? $username : null,
            $email,
            trim($data['number'] ?? ''),
            trim($data['city'] ?? ''),
            trim($data['class'] ?? ''),
            !empty($data['dob']) ? $data['dob'] : null,
            !empty($data['parent_id']) ? (int)$data['parent_id'] : null,
        ];

        if (!empty($data['password'])) {
            $fields[] = 'password = ?';
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $params[] = $userId;
        $stmt = $this->conn->prepare("UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?");
        $stmt->execute($params);

        // Sync student batches if provided
        if ($batchIds !== null) {
            $this->conn->prepare("UPDATE student_batches SET status = 'inactive' WHERE user_id = ?")->execute([$userId]);
            foreach ($batchIds as $bid) {
                $bid = (int)$bid;
                if ($bid > 0) {
                    $this->assignStudentToBatch($userId, $bid);
                }
            }
        }

        return ['success' => true];
    }

    public function createDirectAdmission(array $parentInput, array $childrenInput): array
    {
        $this->conn->beginTransaction();
        try {
            $credentials = [];
            $parentId = !empty($parentInput['existing_parent_id']) ? (int)$parentInput['existing_parent_id'] : null;

            if (!$parentId && !empty($parentInput['create_parent'])) {
                $pName = trim($parentInput['name'] ?? '');
                $pPhone = trim($parentInput['phone'] ?? '');
                $pEmail = trim($parentInput['email'] ?? '');
                if ($pName === '' || $pPhone === '') {
                    throw new RuntimeException('Parent name and phone are required.');
                }
                $pUsername = !empty($parentInput['username']) ? trim($parentInput['username']) : $this->generateUniqueUsername('PAR-');
                $pPassPlain = !empty($parentInput['password']) ? trim($parentInput['password']) : ('Par@' . rand(1000, 9999));
                $pEmailSafe = $pEmail !== '' ? $pEmail : (strtolower($pUsername) . '@parent.local');

                $insP = $this->conn->prepare(
                    "INSERT INTO users (username, name, email, number, password, city, role) VALUES (?, ?, ?, ?, ?, ?, 'parent')"
                );
                $insP->execute([
                    $pUsername, $pName, $pEmailSafe, $pPhone,
                    password_hash($pPassPlain, PASSWORD_DEFAULT), trim($parentInput['city'] ?? '')
                ]);
                $parentId = (int)$this->conn->lastInsertId();
                $credentials[] = [
                    'type' => 'Parent',
                    'name' => $pName,
                    'username' => $pUsername,
                    'password' => $pPassPlain,
                ];
            }

            foreach ($childrenInput as $child) {
                $sName = trim($child['name'] ?? '');
                if ($sName === '') continue;

                $sUsername = !empty($child['username']) ? trim($child['username']) : $this->generateUniqueUsername('STU-');
                $sPassPlain = !empty($child['password']) ? trim($child['password']) : ('Stu@' . rand(1000, 9999));
                $sEmail = trim($child['email'] ?? '');
                if ($sEmail === '') {
                    $sEmail = strtolower($sUsername) . '@student.local';
                }

                $insS = $this->conn->prepare(
                    "INSERT INTO users (username, name, email, number, password, city, class, dob, role, parent_id)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'user', ?)"
                );
                $insS->execute([
                    $sUsername, $sName, $sEmail, trim($child['phone'] ?? ($parentInput['phone'] ?? '')),
                    password_hash($sPassPlain, PASSWORD_DEFAULT),
                    trim($child['city'] ?? ($parentInput['city'] ?? '')),
                    trim($child['class_name'] ?? ''),
                    !empty($child['dob']) ? $child['dob'] : null,
                    $parentId
                ]);
                $studentId = (int)$this->conn->lastInsertId();

                $batchIds = $child['batch_ids'] ?? [];
                $totalFee = 0.0;
                $batchNames = [];
                if (!empty($batchIds)) {
                    $bStmt = $this->conn->prepare("SELECT id, batch_name, subject, monthly_fee FROM batches WHERE id = ?");
                    foreach ($batchIds as $bid) {
                        $bid = (int)$bid;
                        if ($bid <= 0) continue;
                        $this->assignStudentToBatch($studentId, $bid);
                        $bStmt->execute([$bid]);
                        $bRow = $bStmt->fetch(PDO::FETCH_ASSOC);
                        if ($bRow) {
                            $totalFee += (float)$bRow['monthly_fee'];
                            $batchNames[] = $bRow['batch_name'];
                        }
                    }
                }

                $discount = (float)($child['discount'] ?? 0);
                if ($totalFee > 0) {
                    $this->createInvoice([
                        'user_id' => $studentId,
                        'batch_id' => !empty($batchIds[0]) ? (int)$batchIds[0] : null,
                        'billing_month' => date('Y-m'),
                        'title' => 'Monthly Fee (' . date('M Y') . '): ' . implode(', ', $batchNames),
                        'total_amount' => $totalFee,
                        'discount' => $discount,
                        'due_date' => date('Y-m-d', strtotime('+7 days')),
                        'notes' => 'Auto-generated upon direct admission.',
                    ]);
                }

                $credentials[] = [
                    'type' => 'Student',
                    'name' => $sName,
                    'username' => $sUsername,
                    'password' => $sPassPlain,
                ];
            }

            $this->conn->commit();
            return ['success' => true, 'credentials' => $credentials];
        } catch (Throwable $e) {
            $this->conn->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
