<?php
require_once __DIR__ . '/../../core/database.php';

/**
 * Unified CMS Model for Teachers, FAQs, Toppers, Notices, and Audit Logs.
 */
class CmsModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    /* ======================== TEACHERS ======================== */
    public function getTeachers(bool $onlyActive = false): array
    {
        $sql = "SELECT * FROM teachers" . ($onlyActive ? " WHERE is_active = 1" : "") . " ORDER BY display_order ASC, id ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTeacherById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM teachers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function saveTeacher(array $data, ?int $id = null): bool
    {
        if ($id) {
            $stmt = $this->conn->prepare(
                "UPDATE teachers SET name=?, designation=?, qualification=?, experience=?, subject=?, bio=?, photo=?, display_order=?, is_active=? WHERE id=?"
            );
            return $stmt->execute([
                $data['name'], $data['designation'], $data['qualification'], $data['experience'],
                $data['subject'], $data['bio'], $data['photo'], (int)$data['display_order'], (int)$data['is_active'], $id
            ]);
        }
        $stmt = $this->conn->prepare(
            "INSERT INTO teachers (name, designation, qualification, experience, subject, bio, photo, display_order, is_active) VALUES (?,?,?,?,?,?,?,?,?)"
        );
        return $stmt->execute([
            $data['name'], $data['designation'], $data['qualification'], $data['experience'],
            $data['subject'], $data['bio'], $data['photo'], (int)$data['display_order'], (int)$data['is_active']
        ]);
    }

    public function deleteTeacher(int $id): bool
    {
        return $this->conn->prepare("DELETE FROM teachers WHERE id = ?")->execute([$id]);
    }

    /* ======================== FAQS ======================== */
    public function getFaqs(bool $onlyActive = false): array
    {
        $sql = "SELECT * FROM faqs" . ($onlyActive ? " WHERE is_active = 1" : "") . " ORDER BY display_order ASC, id ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveFaq(array $data, ?int $id = null): bool
    {
        if ($id) {
            $stmt = $this->conn->prepare(
                "UPDATE faqs SET question=?, answer=?, category=?, display_order=?, is_active=? WHERE id=?"
            );
            return $stmt->execute([
                $data['question'], $data['answer'], $data['category'], (int)$data['display_order'], (int)$data['is_active'], $id
            ]);
        }
        $stmt = $this->conn->prepare(
            "INSERT INTO faqs (question, answer, category, display_order, is_active) VALUES (?,?,?,?,?)"
        );
        return $stmt->execute([
            $data['question'], $data['answer'], $data['category'], (int)$data['display_order'], (int)$data['is_active']
        ]);
    }

    public function deleteFaq(int $id): bool
    {
        return $this->conn->prepare("DELETE FROM faqs WHERE id = ?")->execute([$id]);
    }

    /* ======================== TOPPERS ======================== */
    public function getToppers(bool $onlyActive = false): array
    {
        $sql = "SELECT * FROM toppers" . ($onlyActive ? " WHERE is_active = 1" : "") . " ORDER BY display_order ASC, id DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopperById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM toppers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function saveTopper(array $data, ?int $id = null): bool
    {
        if ($id) {
            $stmt = $this->conn->prepare(
                "UPDATE toppers SET student_name=?, class_name=?, score=?, subject=?, exam_year=?, photo=?, quote=?, display_order=?, is_active=? WHERE id=?"
            );
            return $stmt->execute([
                $data['student_name'], $data['class_name'], $data['score'], $data['subject'],
                $data['exam_year'], $data['photo'], $data['quote'], (int)$data['display_order'], (int)$data['is_active'], $id
            ]);
        }
        $stmt = $this->conn->prepare(
            "INSERT INTO toppers (student_name, class_name, score, subject, exam_year, photo, quote, display_order, is_active) VALUES (?,?,?,?,?,?,?,?,?)"
        );
        return $stmt->execute([
            $data['student_name'], $data['class_name'], $data['score'], $data['subject'],
            $data['exam_year'], $data['photo'], $data['quote'], (int)$data['display_order'], (int)$data['is_active']
        ]);
    }

    public function deleteTopper(int $id): bool
    {
        return $this->conn->prepare("DELETE FROM toppers WHERE id = ?")->execute([$id]);
    }

    /* ======================== NOTICES ======================== */
    public function getNotices(bool $onlyActive = false, ?string $audience = null): array
    {
        $sql = "SELECT * FROM notices WHERE 1=1";
        $params = [];
        if ($onlyActive) {
            $sql .= " AND is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE())";
        }
        if ($audience !== null) {
            $sql .= " AND audience IN ('all', ?)";
            $params[] = $audience;
        }
        $sql .= " ORDER BY is_pinned DESC, created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveNotice(array $data, ?int $id = null): bool
    {
        $expires = !empty($data['expires_at']) ? $data['expires_at'] : null;
        $audience = in_array($data['audience'] ?? 'all', ['all', 'students', 'parents'], true) ? $data['audience'] : 'all';
        if ($id) {
            $stmt = $this->conn->prepare(
                "UPDATE notices SET title=?, description=?, link=?, audience=?, is_pinned=?, is_active=?, expires_at=? WHERE id=?"
            );
            return $stmt->execute([
                $data['title'], $data['description'], $data['link'], $audience, (int)$data['is_pinned'], (int)$data['is_active'], $expires, $id
            ]);
        }
        $stmt = $this->conn->prepare(
            "INSERT INTO notices (title, description, link, audience, is_pinned, is_active, expires_at) VALUES (?,?,?,?,?,?,?)"
        );
        return $stmt->execute([
            $data['title'], $data['description'], $data['link'], $audience, (int)$data['is_pinned'], (int)$data['is_active'], $expires
        ]);
    }

    public function deleteNotice(int $id): bool
    {
        return $this->conn->prepare("DELETE FROM notices WHERE id = ?")->execute([$id]);
    }

    /* ======================== AUDIT LOGS ======================== */
    public function logAction(?int $userId, string $action, string $details = ''): void
    {
        try {
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $stmt = $this->conn->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
            $stmt->execute([$userId, $action, $details, $ip]);
        } catch (Throwable $e) {
            // Do not break flow if logging fails
        }
    }

    public function getAuditLogs(int $limit = 100): array
    {
        $stmt = $this->conn->prepare(
            "SELECT a.*, u.name AS user_name, u.email AS user_email
             FROM audit_logs a
             LEFT JOIN users u ON a.user_id = u.id
             ORDER BY a.created_at DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
