<?php
require_once __DIR__ . '/../models/PortalModel.php';
require_once __DIR__ . '/../models/ErpModel.php';
require_once __DIR__ . '/../models/CmsModel.php';
require_once __DIR__ . '/../models/CoursesModel.php';

class PortalController
{
    private $portalModel;
    private $erpModel;
    private $cmsModel;

    public function __construct()
    {
        $this->portalModel = new PortalModel();
        $this->erpModel = new ErpModel();
        $this->cmsModel = new CmsModel();
    }

    private function extractStudentSubjects(array $student, array $batches): array
    {
        $subjects = [];
        foreach ($batches as $b) {
            if (!empty($b['subject_name'])) $subjects[] = $b['subject_name'];
            elseif (!empty($b['subject'])) $subjects[] = $b['subject'];
        }
        if (!empty($student['course'])) {
            foreach (explode(',', $student['course']) as $cs) {
                $cs = trim($cs);
                if ($cs !== '') $subjects[] = $cs;
            }
        }
        return array_values(array_unique($subjects));
    }

    public function studentDashboard(): void
    {
        Middleware::requireAuth();
        $userId = (int)$_SESSION['user_id'];
        $student = $this->portalModel->getUserById($userId);

        $batches = $this->portalModel->getStudentBatches($userId);
        $subjectNames = $this->extractStudentSubjects($student ?? [], $batches);
        $className = $student['class'] ?? '';

        $liveTests = $this->portalModel->getAvailableLiveTestsForStudent($className, $subjectNames);
        $assignments = $this->portalModel->getAssignmentsForStudent($userId, $className, $subjectNames);
        $notes = $this->portalModel->getStudentNotes($className, $subjectNames);
        $courses = $this->portalModel->getStudentCourses($className);
        $enrolledCourseIds = (new CourseModel())->getEnrolledCourseIds($userId);
        $testResults = $this->portalModel->getStudentTestResults($userId);
        $attendanceSummary = $this->erpModel->getStudentAttendanceSummary($userId);
        $attendanceLogs = $this->portalModel->getStudentAttendance($userId);
        $invoices = $this->erpModel->getStudentInvoices($userId);
        $transactions = $this->portalModel->getStudentFeeTransactions($userId);
        $doubts = $this->portalModel->getStudentDoubts($userId);
        $notices = $this->cmsModel->getNotices(true, 'students');
        $flash = Security::getFlash();

        include __DIR__ . '/../views/student/index.php';
    }

    public function submitAssignment(): void
    {
        Middleware::requireAuth();
        Security::verifyCsrf();
        $userId = (int)$_SESSION['user_id'];
        $assignmentId = (int)($_POST['assignment_id'] ?? 0);
        $text = trim($_POST['submission_text'] ?? '');
        $fileUrl = trim($_POST['file_url'] ?? '');

        if (!empty($_FILES['submission_file']['name'])) {
            $res = Security::uploadFile($_FILES['submission_file'], 'uploads/assignments', ['pdf', 'jpg', 'jpeg', 'png', 'webp'], 10485760);
            if ($res['success']) {
                $fileUrl = $res['path'];
            }
        }

        if ($assignmentId > 0 && ($text !== '' || $fileUrl !== '')) {
            $this->portalModel->submitAssignment($assignmentId, $userId, $text, $fileUrl);
            Security::setFlash('success', 'Assignment submitted successfully!');
        } else {
            Security::setFlash('danger', 'Please provide your answer text or attach a file/link.');
        }
        header('Location: ?url=student');
        exit;
    }

    public function submitDoubt(): void
    {
        Middleware::requireAuth();
        Security::verifyCsrf();
        $userId = (int)$_SESSION['user_id'];
        $subject = trim($_POST['subject_name'] ?? 'General');
        $question = trim($_POST['question'] ?? '');

        if ($question !== '') {
            $this->portalModel->submitDoubt($userId, $subject, $question);
            Security::setFlash('success', 'Your doubt has been submitted to the faculty.');
        }
        header('Location: ?url=student');
        exit;
    }

    public function parentDashboard(): void
    {
        Middleware::requireAuth();
        $parentId = (int)$_SESSION['user_id'];
        $parent = $this->portalModel->getUserById($parentId);
        $children = $this->portalModel->getChildrenByParentId($parentId);

        $selectedChildId = (int)($_GET['child_id'] ?? ($children[0]['id'] ?? 0));
        $selectedChild = null;
        foreach ($children as $ch) {
            if ((int)$ch['id'] === $selectedChildId) {
                $selectedChild = $ch;
                break;
            }
        }
        if (!$selectedChild && !empty($children)) {
            $selectedChild = $children[0];
            $selectedChildId = (int)$selectedChild['id'];
        }

        $batches = $selectedChildId ? $this->portalModel->getStudentBatches($selectedChildId) : [];
        $subjectNames = $selectedChild ? $this->extractStudentSubjects($selectedChild, $batches) : [];
        $className = $selectedChild['class'] ?? '';

        $liveTests = $selectedChildId ? $this->portalModel->getAvailableLiveTestsForStudent($className, $subjectNames) : [];
        $assignments = $selectedChildId ? $this->portalModel->getAssignmentsForStudent($selectedChildId, $className, $subjectNames) : [];
        $testResults = $selectedChildId ? $this->portalModel->getStudentTestResults($selectedChildId) : [];
        $attendanceSummary = $selectedChildId ? $this->erpModel->getStudentAttendanceSummary($selectedChildId) : [];
        $attendanceLogs = $selectedChildId ? $this->portalModel->getStudentAttendance($selectedChildId) : [];
        $invoices = $selectedChildId ? $this->erpModel->getStudentInvoices($selectedChildId) : [];
        $transactions = $selectedChildId ? $this->portalModel->getStudentFeeTransactions($selectedChildId) : [];
        $doubts = $selectedChildId ? $this->portalModel->getStudentDoubts($selectedChildId) : [];
        $notices = $this->cmsModel->getNotices(true, 'parents');
        $parentRequests = $this->portalModel->getParentRequestsByParent($parentId);
        $flash = Security::getFlash();

        include __DIR__ . '/../views/parent/index.php';
    }

    public function submitParentRequest(): void
    {
        Middleware::requireAuth();
        Security::verifyCsrf();
        $parentId = (int)$_SESSION['user_id'];
        $childId = !empty($_POST['child_id']) ? (int)$_POST['child_id'] : null;
        $type = $_POST['request_type'] ?? 'help';
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($subject !== '' && $message !== '') {
            $this->portalModel->createParentRequest($parentId, $childId, $type, $subject, $message);
            Security::setFlash('success', 'Your request has been sent to the institute administration.');
        } else {
            Security::setFlash('danger', 'Subject and message are required.');
        }
        header('Location: ?url=parent');
        exit;
    }
}
