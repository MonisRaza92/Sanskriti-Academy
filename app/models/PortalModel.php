<?php
require_once __DIR__ . '/../../core/database.php';

/**
 * Student & Parent Learning Portal Model
 */
class PortalModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getUserById(int $userId): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getStudentBatches(int $userId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT b.*, sb.roll_no, sb.joined_at, t.name AS teacher_name, c.class_name, s.subject_name
             FROM student_batches sb
             JOIN batches b ON sb.batch_id = b.id
             LEFT JOIN teachers t ON b.teacher_id = t.id
             LEFT JOIN classes c ON b.class_id = c.id
             LEFT JOIN subjects s ON b.subject_id = s.id
             WHERE sb.user_id = ? AND sb.status = 'active'
             ORDER BY b.timing ASC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentNotes(string $className = '', array $subjects = []): array
    {
        $sql = "SELECT * FROM notes ORDER BY uploaded_at DESC LIMIT 30";
        $all = $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        if ($className === '' && empty($subjects)) {
            return $all;
        }
        $filtered = array_filter($all, function ($n) use ($className, $subjects) {
            $classMatch = empty($n['class']) || $className === '' || stripos($className, $n['class']) !== false || stripos($n['class'], $className) !== false;
            return $classMatch;
        });
        return !empty($filtered) ? array_values($filtered) : $all;
    }

    public function getStudentCourses(string $className = ''): array
    {
        $all = $this->conn->query("SELECT * FROM courses ORDER BY upload_date DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
        if ($className === '') {
            return $all;
        }
        $filtered = array_filter($all, function ($c) use ($className) {
            return empty($c['class']) || stripos($className, $c['class']) !== false || stripos($c['class'], $className) !== false;
        });
        return !empty($filtered) ? array_values($filtered) : $all;
    }

    public function getStudentTestResults(int $userId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT t.id AS test_id, t.test_name, t.subject, t.chapter, t.class,
                    SUM(sa.is_correct) AS total_correct, COUNT(*) AS total_questions
             FROM student_answers sa
             JOIN tests t ON sa.test_id = t.id
             WHERE sa.user_id = ?
             GROUP BY sa.test_id
             ORDER BY sa.test_id DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentAttendance(int $userId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT a.*, b.batch_name, b.subject
             FROM attendance a
             JOIN batches b ON a.batch_id = b.id
             WHERE a.user_id = ?
             ORDER BY a.attendance_date DESC
             LIMIT 30"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentDoubts(int $userId): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM student_doubts WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function submitDoubt(int $userId, string $subject, string $question): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO student_doubts (user_id, subject_name, question) VALUES (?, ?, ?)");
        return $stmt->execute([$userId, $subject, $question]);
    }

    public function getChildrenByParentId(int $parentId): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE parent_id = ? AND role = 'user' ORDER BY id ASC");
        $stmt->execute([$parentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvailableLiveTestsForStudent(string $className, array $subjectNames): array
    {
        $rows = $this->conn->query(
            "SELECT t.*, (SELECT COUNT(*) FROM questions q WHERE q.test_id = t.id) AS question_count
             FROM tests t WHERE t.status = 'Live' ORDER BY t.id DESC"
        )->fetchAll(PDO::FETCH_ASSOC);

        $subLower = array_map(fn($s) => strtolower(trim((string)$s)), $subjectNames);
        $clsClean = strtolower(trim($className));

        return array_values(array_filter($rows, function ($t) use ($clsClean, $subLower) {
            $tClass = strtolower(trim((string)$t['class']));
            $tSub = strtolower(trim((string)$t['subject']));
            $classOk = ($clsClean === '') || ($tClass === $clsClean) || str_contains($clsClean, $tClass) || str_contains($tClass, $clsClean);
            if (!$classOk) return false;
            if (empty($subLower)) return true;
            foreach ($subLower as $s) {
                if ($s !== '' && ($tSub === $s || str_contains($tSub, $s) || str_contains($s, $tSub))) {
                    return true;
                }
            }
            return false;
        }));
    }

    public function getStudentFeeTransactions(int $userId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT ft.*, fi.invoice_no, fi.title AS invoice_title
             FROM fee_transactions ft
             JOIN fee_invoices fi ON ft.invoice_id = fi.id
             WHERE ft.user_id = ?
             ORDER BY ft.paid_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ======================== ASSIGNMENTS ======================== */
    public function getAllAssignmentsAdmin(): array
    {
        return $this->conn->query(
            "SELECT a.*, (SELECT COUNT(*) FROM assignment_submissions s WHERE s.assignment_id = a.id) AS submission_count
             FROM assignments a ORDER BY a.created_at DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createAssignment(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO assignments (class_name, subject_name, title, description, attachment_url, due_date, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['class_name'], $data['subject_name'], $data['title'],
            $data['description'], $data['attachment_url'] ?: null, $data['due_date'] ?: null, $data['created_by'] ?? null
        ]);
    }

    public function deleteAssignment(int $id): bool
    {
        $this->conn->prepare("DELETE FROM assignment_submissions WHERE assignment_id = ?")->execute([$id]);
        return $this->conn->prepare("DELETE FROM assignments WHERE id = ?")->execute([$id]);
    }

    public function getAssignmentsForStudent(int $userId, string $className, array $subjectNames): array
    {
        $rows = $this->conn->query("SELECT * FROM assignments ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
        $subsStmt = $this->conn->prepare("SELECT * FROM assignment_submissions WHERE user_id = ?");
        $subsStmt->execute([$userId]);
        $subsMap = [];
        foreach ($subsStmt->fetchAll(PDO::FETCH_ASSOC) as $s) {
            $subsMap[(int)$s['assignment_id']] = $s;
        }

        $clsClean = strtolower(trim($className));
        $subLower = array_map(fn($s) => strtolower(trim((string)$s)), $subjectNames);

        $out = [];
        foreach ($rows as $a) {
            $aClass = strtolower(trim((string)$a['class_name']));
            $aSub = strtolower(trim((string)$a['subject_name']));
            $classOk = ($clsClean === '') || ($aClass === $clsClean) || str_contains($clsClean, $aClass) || str_contains($aClass, $clsClean);
            if (!$classOk) continue;

            if (!empty($subLower)) {
                $subOk = false;
                foreach ($subLower as $s) {
                    if ($s !== '' && ($aSub === $s || str_contains($aSub, $s) || str_contains($s, $aSub))) { $subOk = true; break; }
                }
                if (!$subOk) continue;
            }
            $a['submission'] = $subsMap[(int)$a['id']] ?? null;
            $out[] = $a;
        }
        return $out;
    }

    public function submitAssignment(int $assignmentId, int $userId, string $text, string $fileUrl): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO assignment_submissions (assignment_id, user_id, submission_text, file_url)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE submission_text = VALUES(submission_text), file_url = VALUES(file_url), submitted_at = NOW()"
        );
        return $stmt->execute([$assignmentId, $userId, $text, $fileUrl ?: null]);
    }

    public function getAssignmentSubmissions(int $assignmentId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT s.*, u.name AS student_name, u.username
             FROM assignment_submissions s
             JOIN users u ON s.user_id = u.id
             WHERE s.assignment_id = ? ORDER BY s.submitted_at DESC"
        );
        $stmt->execute([$assignmentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function gradeSubmission(int $submissionId, string $marks, string $remarks): bool
    {
        return $this->conn->prepare("UPDATE assignment_submissions SET marks = ?, admin_remarks = ? WHERE id = ?")
            ->execute([$marks, $remarks, $submissionId]);
    }

    /* ======================== PARENT COMPLAINTS & HELP REQUESTS ======================== */
    public function createParentRequest(int $parentId, ?int $childId, string $type, string $subject, string $message): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO parent_requests (parent_id, child_id, request_type, subject, message) VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$parentId, $childId ?: null, $type, $subject, $message]);
    }

    public function getParentRequestsByParent(int $parentId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT pr.*, c.name AS child_name
             FROM parent_requests pr
             LEFT JOIN users c ON pr.child_id = c.id
             WHERE pr.parent_id = ? ORDER BY pr.created_at DESC"
        );
        $stmt->execute([$parentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllParentRequestsAdmin(): array
    {
        return $this->conn->query(
            "SELECT pr.*, p.name AS parent_name, p.number AS parent_phone, c.name AS child_name
             FROM parent_requests pr
             JOIN users p ON pr.parent_id = p.id
             LEFT JOIN users c ON pr.child_id = c.id
             ORDER BY pr.created_at DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function replyParentRequest(int $id, string $status, string $reply): bool
    {
        return $this->conn->prepare("UPDATE parent_requests SET status = ?, admin_reply = ? WHERE id = ?")
            ->execute([$status, $reply, $id]);
    }
}
