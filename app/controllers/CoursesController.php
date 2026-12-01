<?php
require_once __DIR__ . '/../models/CoursesModel.php';

class CourseController
{
    private $model;

    public function __construct()
    {
        $this->model = new CourseModel();
    }

    private function resolveMediaInput(string $fileKey, string $urlKey, string $uploadDir, array $allowedExts, string $fallback = ''): string
    {
        if (!empty($_FILES[$fileKey]['name'])) {
            $res = Security::uploadFile($_FILES[$fileKey], $uploadDir, $allowedExts, 52428800);
            if ($res['success']) {
                return $res['path'];
            }
        }
        $url = trim($_POST[$urlKey] ?? '');
        return $url !== '' ? $url : $fallback;
    }

    public function courseForm(): void
    {
        Middleware::requireAdmin();
        $id = !empty($_GET['id']) ? (int)$_GET['id'] : null;
        $course = $id ? $this->model->getCourseById($id) : null;
        $lessons = $id ? $this->model->getLessonsByCourseId($id) : [];
        $categories = ['Commerce', 'Arts', 'Science', 'Programming', 'Competitive'];
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/academics/course-form.php';
    }

    public function addCourse(): void
    {
        Middleware::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $filePath = $this->resolveMediaInput('course_file', 'file_url', 'uploads/courses', ['mp4', 'webm', 'ogg', 'pdf', 'jpg', 'jpeg', 'png', 'webp']);
            $thumbnailPath = $this->resolveMediaInput('thumbnail', 'thumbnail_url', 'uploads/courses/thumbnails', ['jpg', 'jpeg', 'png', 'webp']);

            $data = [
                'course_name' => trim($_POST['course_name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'file_path' => $filePath,
                'file_type' => $_POST['file_type'] ?? 'video',
                'price' => (float)($_POST['price'] ?? 0),
                'teacher_name' => trim($_POST['teacher_name'] ?? ''),
                'category' => trim($_POST['category'] ?? ''),
                'class' => trim($_POST['class'] ?? ''),
                'thumbnail' => $thumbnailPath,
                'next_course_id' => !empty($_POST['next_course_id']) ? (int)$_POST['next_course_id'] : null,
            ];

            $newId = $this->model->addCourse($data);

            // Save any initial lessons added on the Create Course page
            if ($newId > 0 && !empty($_POST['lessons']) && is_array($_POST['lessons'])) {
                foreach ($_POST['lessons'] as $idx => $ls) {
                    $title = trim($ls['lesson_title'] ?? '');
                    $url = trim($ls['content_url'] ?? '');
                    if ($title !== '' && $url !== '') {
                        $this->model->addLesson([
                            'course_id' => $newId,
                            'lesson_title' => $title,
                            'lesson_type' => $ls['lesson_type'] ?? 'video',
                            'content_url' => $url,
                            'duration' => trim($ls['duration'] ?? ''),
                            'is_free_preview' => !empty($ls['is_free_preview']) ? 1 : 0,
                            'display_order' => (int)($ls['display_order'] ?? $idx),
                        ]);
                    }
                }
            }

            Security::setFlash('success', 'Course created successfully.');
            header("Location: ?url=adminCourseForm&id={$newId}");
            exit;
        }
    }

    public function updateCourse(): void
    {
        Middleware::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $existing = $this->model->getCourseById($id);
            if (!$existing) {
                header("Location: ?url=adminCourses");
                exit;
            }

            $filePath = $this->resolveMediaInput('course_file', 'file_url', 'uploads/courses', ['mp4', 'webm', 'ogg', 'pdf', 'jpg', 'jpeg', 'png', 'webp'], $existing['file_path'] ?? '');
            $thumbnailPath = $this->resolveMediaInput('thumbnail', 'thumbnail_url', 'uploads/courses/thumbnails', ['jpg', 'jpeg', 'png', 'webp'], $existing['thumbnail'] ?? '');

            $data = [
                'id' => $id,
                'course_name' => trim($_POST['course_name'] ?? $existing['course_name']),
                'description' => trim($_POST['description'] ?? $existing['description']),
                'file_path' => $filePath,
                'file_type' => $_POST['file_type'] ?? $existing['file_type'],
                'price' => (float)($_POST['price'] ?? $existing['price']),
                'teacher_name' => trim($_POST['teacher_name'] ?? $existing['teacher_name']),
                'category' => trim($_POST['category'] ?? $existing['category']),
                'class' => trim($_POST['class'] ?? $existing['class']),
                'thumbnail' => $thumbnailPath,
                'next_course_id' => !empty($_POST['next_course_id']) ? (int)$_POST['next_course_id'] : null,
            ];

            $this->model->updateCourse($data);
            Security::setFlash('success', 'Course updated successfully.');
            header("Location: ?url=adminCourseForm&id={$id}");
            exit;
        }
    }

    public function deleteCourse(): void
    {
        Middleware::requireAdmin();
        if (isset($_GET['id'])) {
            $this->model->deleteCourse((int)$_GET['id']);
            Security::setFlash('success', 'Course deleted.');
        }
        header("Location: ?url=adminCourses");
        exit;
    }

    public function addLesson(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $courseId = (int)($_POST['course_id'] ?? 0);
        $contentUrl = $this->resolveMediaInput('lesson_file', 'content_url', 'uploads/courses/lessons', ['mp4', 'webm', 'ogg', 'pdf', 'jpg', 'jpeg', 'png', 'webp']);

        if ($courseId > 0 && !empty($_POST['lesson_title']) && $contentUrl !== '') {
            $this->model->addLesson([
                'course_id' => $courseId,
                'lesson_title' => trim($_POST['lesson_title']),
                'lesson_type' => $_POST['lesson_type'] ?? 'video',
                'content_url' => $contentUrl,
                'duration' => trim($_POST['duration'] ?? ''),
                'is_free_preview' => isset($_POST['is_free_preview']) ? 1 : 0,
                'display_order' => (int)($_POST['display_order'] ?? 0),
            ]);
            Security::setFlash('success', 'Lesson added to course.');
        } else {
            Security::setFlash('danger', 'Lesson title and file/link are required.');
        }
        header("Location: ?url=adminCourseForm&id={$courseId}");
        exit;
    }

    public function deleteLesson(): void
    {
        Middleware::requireAdmin();
        $lessonId = (int)($_GET['id'] ?? 0);
        $courseId = (int)($_GET['course_id'] ?? 0);
        if ($lessonId > 0) {
            $this->model->deleteLesson($lessonId);
            Security::setFlash('success', 'Lesson removed.');
        }
        header("Location: ?url=adminCourseForm&id={$courseId}");
        exit;
    }
}
