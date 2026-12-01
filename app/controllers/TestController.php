<?php
require_once __DIR__ . '/../models/TestModel.php';
require_once __DIR__ . '/../models/AuthModel.php';

class TestController
{
    private $model;
    private $authModel;

    public function __construct()
    {
        $this->model = new TestModel;
        $this->authModel = new AuthModel();
    }
    public function testForm(): void
    {
        Middleware::requireAdmin();
        require_once __DIR__ . '/../models/ErpModel.php';
        $erp = new ErpModel();
        $id = !empty($_GET['id']) ? (int)$_GET['id'] : null;
        $test = $id ? $this->model->getTestById($id) : null;
        $questions = $id ? $this->model->getAllQuestions($id) : [];
        $classes = $erp->getClasses(true);
        $subjects = $erp->getSubjects(null, true);
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/academics/test-form.php';
    }

    public function addTest()
    {
        Middleware::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class = trim($_POST['class'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $test_name = trim($_POST['test_name'] ?? '');
            $chapter = trim($_POST['chapter'] ?? '');
            $status = $_POST['status'] ?? 'Live';
            $duration = (int)($_POST['duration_minutes'] ?? 30);
            $passing = (int)($_POST['passing_marks'] ?? 40);
            $instructions = trim($_POST['instructions'] ?? '');

            $newId = $this->model->insertTest($class, $subject, $test_name, $chapter, $status, $duration, $passing, $instructions);
            if ($newId > 0) {
                if (!empty($_POST['questions']) && is_array($_POST['questions'])) {
                    foreach ($_POST['questions'] as $q) {
                        $qt = trim($q['question_text'] ?? '');
                        if ($qt === '') continue;
                        $opts = [$q['option1'] ?? '', $q['option2'] ?? '', $q['option3'] ?? '', $q['option4'] ?? ''];
                        $this->model->insertQuestion($newId, $qt, $opts, (int)($q['correct_option'] ?? 1), $q['answer'] ?? null, !empty($q['time_limit']) ? (int)$q['time_limit'] : null);
                    }
                }
                Security::setFlash('success', 'Test created successfully!');
                header("Location: ?url=adminTestForm&id={$newId}");
                exit;
            }
            Security::setFlash('danger', 'Failed to create test.');
            header("Location: ?url=adminTestForm");
            exit;
        }
    }

    public function updateTestStatus()
    {
        Middleware::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $test_id = (int)$_POST['test_id'];
            $status = $_POST['status'];
            $this->model->updateTestStatus($test_id, $status);
            Security::setFlash('success', "Test status updated to {$status}.");
        }
        header("Location: ?url=adminTests");
        exit;
    }

    public function updateTest()
    {
        Middleware::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $test_id = (int)$_POST['test_id'];
            $class = trim($_POST['class'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $test_name = trim($_POST['test_name'] ?? '');
            $chapter = trim($_POST['chapter'] ?? '');
            $status = $_POST['status'] ?? 'Live';
            $duration = (int)($_POST['duration_minutes'] ?? 30);
            $passing = (int)($_POST['passing_marks'] ?? 40);
            $instructions = trim($_POST['instructions'] ?? '');

            $this->model->updateTest($test_id, $class, $subject, $test_name, $chapter, $status, $duration, $passing, $instructions);
            Security::setFlash('success', 'Test details updated.');
            header("Location: ?url=adminTestForm&id={$test_id}");
            exit;
        }
    }

    public function deleteTest(): void
    {
        Middleware::requireAdmin();
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        if ($id > 0) {
            $this->model->deleteTest($id);
            Security::setFlash('success', 'Test and its questions deleted.');
        }
        header("Location: ?url=adminTests");
        exit;
    }

    public function addQuestion()
    {
        Middleware::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $test_id = (int)$_POST['test_id'];
            $question_text = trim($_POST['question_text']);
            $options = [$_POST['option1'], $_POST['option2'], $_POST['option3'], $_POST['option4']];
            $correct_option = (int)$_POST['correct_option'];
            $answer = $_POST['answer'] ?? null;
            $time_limit = !empty($_POST['time_limit']) ? intval($_POST['time_limit']) : null;

            $this->model->insertQuestion($test_id, $question_text, $options, $correct_option, $answer, $time_limit);
            Security::setFlash('success', 'Question added.');
            header("Location: ?url=adminTestForm&id=" . $test_id);
            exit;
        }
    }

    public function deleteQuestion()
    {
        Middleware::requireAdmin();
        $question_id = (int)($_POST['question_id'] ?? $_GET['id'] ?? 0);
        $test_id = (int)($_POST['test_id'] ?? $_GET['test_id'] ?? 0);
        if ($question_id > 0) {
            $this->model->deleteQuestion($question_id);
            Security::setFlash('success', 'Question deleted.');
        }
        header("Location: ?url=adminTestForm&id=" . $test_id);
        exit;
    }

    public function updateQuestion()
    {
        Middleware::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)$_POST['question_id'];
            $test_id = (int)$_POST['test_id'];
            $time_limit = !empty($_POST['time_limit']) ? intval($_POST['time_limit']) : null;
            $answer = $_POST['answer'] ?? null;

            $this->model->updateQuestion(
                $id,
                trim($_POST['question_text']),
                $_POST['option1'],
                $_POST['option2'],
                $_POST['option3'],
                $_POST['option4'],
                (int)$_POST['correct_option'],
                $time_limit,
                $answer
            );
            Security::setFlash('success', 'Question updated.');
            header("Location: ?url=adminTestForm&id=" . $test_id);
            exit;
        }
    }
    public function submitAnswer()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $user_id = $_SESSION['user_id'];
            $test_id = $_POST['test_id'] ?? 0;
            $question_id = $_POST['question_id'] ?? 0;
            $selected_option = $_POST['option'] ?? null;

            if (empty($test_id) || empty($question_id) || $selected_option === null) {
                die("Error: Required data missing.");
            }

            $questionModel = new TestModel();
            $question = $questionModel->getQuestionById($question_id);

            if (!$question) die("Error: Question not found.");

            $correct_option = $question['correct_option'];
            $is_correct = ($selected_option == $correct_option) ? 1 : 0;

            // Check if already answered
            $existingAnswer = $questionModel->getAnswer($user_id, $test_id, $question_id);

            if (!$existingAnswer) {
                $questionModel->insertAnswer($user_id, $test_id, $question_id, $selected_option, $is_correct);
            }

            // Get next question properly
            $nextQuestion = $questionModel->getNextQuestion($test_id, $user_id); // Final Fixed

            if ($nextQuestion) {
                header('Location: ?url=startTest&class=' . $_SESSION['class'] . '&subject=' . $_SESSION['subject'] . '&chapter=' . $_SESSION['chapter'] . '&test_name=' . $_SESSION['test_name'] . '&question_id=' . $nextQuestion['id'] . '&test_id=' . $test_id);
                exit;
            } else {
                header('Location: ?url=result&test_name=' . $_SESSION['test_name'] . '&subject=' . $_SESSION['subject'] . '&chapter=' . $_SESSION['chapter'] . '&test_id=' . $test_id);
                exit;
            }
        }
    }

    public function result()
    {
        $user_id = $_SESSION['user_id'];
        $test_id = $_GET['test_id'];

        $authModel = new AuthModel();
        $user = $authModel->getUserById($user_id);

        $testModel = new TestModel(); 
        $result = $testModel->getResult($user_id, $test_id);
        $data['result'] = $result;

        $testResults = $testModel->getResultsByTestId($test_id);
        $studentAnswers = $testModel->getStudentAnswers($user_id, $test_id);
        $questions = $testModel->getQuestionByQuestionId($test_id);
        $allQuestions = $testModel->getAllQuestionsByTestId($test_id);
        $testData = $testModel->getClassTestNameSubjectAndChapterByTestId($test_id);

        include_once __DIR__ . '/../views/student/test/result.php';
    }
    public function showTestResult()
    {
        $user_id = $_SESSION['user_id'];
        $test_id = $_GET['test_id'];

        $authModel = new AuthModel();
        $user = $authModel->getUserById($user_id);

        $testModel = new TestModel();
        $result = $testModel->getResult($user_id, $test_id);
        $data['result'] = $result;

        $testResults = $testModel->getResultsByTestId($test_id);
        $studentAnswers = $testModel->getStudentAnswers($user_id, $test_id);
        $questions = $testModel->getQuestionByQuestionId($test_id);
        $allQuestions = $testModel->getAllQuestionsByTestId($test_id);
        $testData = $testModel->getClassTestNameSubjectAndChapterByTestId($test_id);
        include_once __DIR__ . '/../views/student/test/result.php';
    }
}
