<?php
require_once __DIR__ . '/../../core/database.php';
class CourseModel
{
    private $db;
    private $conn;

    public function __construct()
    {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

    public function getAllCourses()
    {
        $stmt = $this->conn->prepare("SELECT * FROM courses ORDER BY upload_date DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addCourse($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO courses (course_name, description, file_path, file_type, price, teacher_name, category, class, thumbnail, next_course_id)
            VALUES (:course_name, :description, :file_path, :file_type, :price, :teacher_name, :category, :class, :thumbnail, :next_course_id)");
        $stmt->execute($data);
        return (int)$this->conn->lastInsertId();
    }

    public function deleteCourse($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM courses WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getCourseById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM courses WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getNextCourseByManualId($nextCourseId)
    {
        if (!$nextCourseId) return null;

        $stmt = $this->conn->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$nextCourseId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function updateCourse($data)
    {
        $query = "UPDATE courses SET 
                    course_name = :course_name,
                    description = :description,
                    file_path = :file_path,
                    file_type = :file_type,
                    price = :price,
                    teacher_name = :teacher_name,
                    category = :category,
                    class = :class,
                    thumbnail = :thumbnail,
                    next_course_id = :next_course_id
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    public function getLessonsByCourseId(int $courseId): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM course_lessons WHERE course_id = ? ORDER BY display_order ASC, id ASC");
        $stmt->execute([$courseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllLessonsGrouped(): array
    {
        $rows = $this->conn->query("SELECT * FROM course_lessons ORDER BY display_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $grouped = [];
        foreach ($rows as $r) {
            $grouped[(int)$r['course_id']][] = $r;
        }
        return $grouped;
    }

    public function addLesson(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO course_lessons (course_id, lesson_title, lesson_type, content_url, duration, is_free_preview, display_order)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            (int)$data['course_id'],
            $data['lesson_title'],
            $data['lesson_type'],
            $data['content_url'],
            $data['duration'] ?? '',
            (int)($data['is_free_preview'] ?? 0),
            (int)($data['display_order'] ?? 0),
        ]);
    }

    public function deleteLesson(int $lessonId): bool
    {
        return $this->conn->prepare("DELETE FROM course_lessons WHERE id = ?")->execute([$lessonId]);
    }

    public function isUserEnrolled(int $userId, int $courseId): bool
    {
        if ($userId <= 0 || $courseId <= 0) return false;
        $stmt = $this->conn->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ? AND status = 'active' LIMIT 1");
        $stmt->execute([$userId, $courseId]);
        return (bool)$stmt->fetchColumn();
    }

    public function getEnrolledCourseIds(int $userId): array
    {
        if ($userId <= 0) return [];
        $stmt = $this->conn->prepare("SELECT course_id FROM enrollments WHERE user_id = ? AND status = 'active'");
        $stmt->execute([$userId]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function enrollUser(int $userId, int $courseId, ?int $paymentId = null): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO enrollments (user_id, course_id, payment_id, status)
             VALUES (?, ?, ?, 'active')
             ON DUPLICATE KEY UPDATE status = 'active', payment_id = COALESCE(VALUES(payment_id), payment_id)"
        );
        return $stmt->execute([$userId, $courseId, $paymentId]);
    }
}
