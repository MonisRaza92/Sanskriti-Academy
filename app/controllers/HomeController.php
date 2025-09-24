<?php
require_once __DIR__ . '/../models/CoursesModel.php';
require_once __DIR__ . '/../models/EventModel.php';
require_once __DIR__ . '/../models/NotesModel.php';
require_once __DIR__ . '/../models/BlogModel.php';

class HomeController
{
    public function view($view, $data = [])
    {
        extract($data); // $courses etc. directly usable
        require_once __DIR__ . "/../views/{$view}.php";
    }

    public function index()
    {
        $coursesModel = new CourseModel();
        $eventModel = new EventModel();
        $courses = $coursesModel->getAllCourses();
        $events = $eventModel->getAllEvents();
        $notesModel = new NotesModel();
        $notes = $notesModel->getAllNotes();
        $BlogsModel = new BlogModel();
        $blogs = $BlogsModel->getAllBlogs();

        $this->view('index', ['courses' => $courses , 'events' => $events , 'notes' => $notes , 'blogs' => $blogs]);
    }
    public function tests()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ?url=login");
            exit();
        }
        if (isset($_SESSION['user']['class'])) {
            header("Location: ?url=testSelect&class=" . $_SESSION['user']['class']);
            exit();
        }
        $testModel = new TestModel();
        $classes = $testModel->getAllClasses();

        $completedTests = $testModel->getAllCompletedTestByUserId($_SESSION['user_id']);


        include_once __DIR__ . '/../views/test/select-class.php';
    }
    public function selectTest()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ?url=login");
            exit();
        }

        $class = $_GET['class'] ?? null;
        if (!$class) {
            echo "<p>Please select a class first.</p>";
            return;
        }

        $testModel = new TestModel();
        $tests = $testModel->getTestNameByClass($class);
        if (empty($tests)) {
            echo "<p>No tests available for this class.</p>";
            return;
        }
        require_once __DIR__ . '/../views/test/select-testname.php';
    }
    public function showSubjectSelect() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ?url=login");
            exit();
        }
        $class = $_GET['class'] ?? null;
        $test_name = $_GET['test_name'] ?? null;
        if (!$class || !$test_name) {
            echo "<p>Please select a class and test first.</p>";
            return;
        }
        $testModel = new TestModel();
        $subjects = $testModel->getSubjectsByTestName($class, $test_name);
        if (empty($subjects)) {
            echo "<p>No subjects available for this class and test.</p>";
            return;
        }
        require_once __DIR__ . '/../views/test/select-subject.php';
    }
    public function showChapterSelect() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ?url=login");
            exit();
        }
        $class = $_GET['class'] ?? null;
        $subject = $_GET['subject'] ?? null;
        $test_name = $_GET['test_name'] ?? null;
        $test_id = $_GET['test_id'] ?? null;
        if (!$class || !$subject || !$test_name) {
            echo "<p>Please select a class, subject, and test first.</p>";
            return;
        }
        $testModel = new TestModel();
        $chapters = $testModel->getChapterBySubjectAndTestName($class, $subject, $test_name);
        $test_idRow = $testModel->getTestIdByClassTestNameAndSubject($class, $test_name, $subject) ?? null;
        $test_id = $test_idRow['id'] ?? 0;

        if (!$chapters) {
            echo "<p>No chapter available for this class, subject, and test.</p>";
            return;
        }
        require_once __DIR__ . '/../views/test/select-chapter.php';
    }
    public function startTest()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ?url=login");
            exit();
        }

        // Session set karna GET se (pehli baar)
        if (!isset($_SESSION['class']) || !isset($_SESSION['subject'])) {
            $_SESSION['class'] = $_GET['class'];
            $_SESSION['subject'] = $_GET['subject'];
        }
        $_SESSION['test_name'] = $_GET['test_name'];
        $_SESSION['chapter'] = $_GET['chapter'];
        $_SESSION['test_id'] = $_GET['test_id'];

        $user_id    = $_SESSION['user_id'];
        $class      = $_SESSION['class'];
        $subject    = $_SESSION['subject'];
        $test_name  = $_SESSION['test_name'];
        $chapter    = $_SESSION['chapter'];
        $test_id    = $_SESSION['test_id'];

        if (!$class || !$subject || !$test_name || !$chapter || !$test_id) {
            echo "<p>Please select a class, subject, test, and chapter first.</p>";
            return;
        }

        $testModel = new TestModel();

        // ✅ Get next unanswered question for this user & test
        $nextQuestion = $testModel->getNextQuestion($test_id, $user_id);

        if ($nextQuestion) {
            // Question available — show it
            $question = $nextQuestion;
            $data['question'] = $question;
            $data['test_id'] = $test_id;
            require_once __DIR__ . '/../views/test/start-test.php';
        } else {
            // All questions done — show result
            $result = $testModel->getResult($user_id, $test_id);
            $data['result'] = $result;

            $testResults = $testModel->getResultsByTestId($test_id);
            $studentAnswers = $testModel->getStudentAnswers($user_id, $test_id);
            $questions = $testModel->getQuestionByQuestionId($test_id);
            $allQuestions = $testModel->getAllQuestionsByTestId($test_id);
            $testData = $testModel->getClassTestNameSubjectAndChapterByTestId($test_id);

            require_once __DIR__ . '/../views/test/result.php';
        }
    }






    public function courses()
    {
        $coursesModel = new CourseModel();
        $courses = $coursesModel->getAllCourses();

        $this->view('courses', ['courses' => $courses]);
        exit();
    }

    public function notes()
    {
        $notesModel = new NotesModel();
        $notes = $notesModel->getAllNotes();

        $this->view('notes', ['notes' => $notes]);
        exit();
    }
    public function courseDetails()
    {
        if (!isset($_GET['course_id'])) {
            echo "<p>Course ID is missing.</p>";
            return;
        }

        $courseId = $_GET['course_id'];
        $coursesModel = new CourseModel();
        $course = $coursesModel->getCourseById($courseId);
        
        if (!$course) {
            echo "<p>Course not found.</p>";
            return;
        }
        $nextCourse = null;
        if (!empty($course['next_course_id'])) {
            $nextCourse = $coursesModel->getNextCourseByManualId($course['next_course_id']);
        }

        $this->view('course-details', ['course' => $course, 'nextCourse' => $nextCourse]);
    }
    public function privacyPolicy()
    {
        $this->view('privacy-policy');
    }
    public function termsAndConditions()
    {
        $this->view('term-and-conditions');
    }
}
