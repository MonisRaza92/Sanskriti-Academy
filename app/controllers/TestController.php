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
    public function addTest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class = $_POST['class'];
            $subject = $_POST['subject'];
            $test_name = $_POST['test_name'];
            $chapter = $_POST['chapter'];

            if ($this->model->insertTest($class, $subject, $test_name , $chapter)) {
                header("Location: adminTests");
            } else {
                $error = "Failed to create test. Please try again.";
            }
        }
    }
    public function updateTestStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $test_id = $_POST['test_id'];
            $status = $_POST['status'];

            if ($this->model->updateTestStatus($test_id, $status)) {
                header("Location: adminTests");
            } else {
                $error = "Failed to delete test. Please try again.";
            }
        }
    }
    public function updateTest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $test_id = $_POST['test_id'];
            $class = $_POST['class'];
            $test_name = $_POST['test_name'];
            $chapter = $_POST['chapter'];

            if ($this->model->updateTest($test_id, $class, $test_name, $chapter)) {
                header("Location: adminTests");
            } else {
                $error = "Failed to update test. Please try again.";
            }
        }
    }
    public function addQuestion()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $test_id = $_POST['test_id'];
            $question_text = $_POST['question_text'];
            $options = [
                $_POST['option1'],
                $_POST['option2'],
                $_POST['option3'],
                $_POST['option4']
            ];
            $correct_option = $_POST['correct_option'];
            $answer = $_POST['answer'] ?? null;
            $time_limit = !empty($_POST['time_limit']) ? intval($_POST['time_limit']) : null;
            // Save it into DB


            if ($this->model->insertQuestion($test_id, $question_text, $options, $correct_option, $answer , $time_limit)) {
                header("Location: adminTests&test_id=" . $test_id);
            } else {
                $error = "Failed to add question. Please try again.";
            }
        }
    }
    public function deleteQuestion()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $question_id = $_POST['question_id'];

            if ($this->model->deleteQuestion($question_id)) {
                header("Location: adminTests");
            } else {
                $error = "Failed to delete question. Please try again.";
            }
        }
    }
    public function updateQuestion()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['question_id'];
            $question_text = $_POST['question_text'];
            $option1 = $_POST['option1'];
            $option2 = $_POST['option2'];
            $option3 = $_POST['option3'];
            $option4 = $_POST['option4'];
            $correct_option = $_POST['correct_option'];
            $test_id = $_POST['test_id'];
            $time_limit = !empty($_POST['time_limit']) ? intval($_POST['time_limit']) : null;

            $testModel = new TestModel();
            $testModel->updateQuestion($id, $question_text, $option1, $option2, $option3, $option4, $correct_option, $time_limit);

            if ($testModel->updateQuestion($id, $question_text, $option1, $option2, $option3, $option4, $correct_option, $time_limit)) {
                header("Location: adminTests&test_id=" . $test_id);
            } else {
                echo "Error updating question.";
            }
        }

        require_once __DIR__ . '/../views/admin/edit-question.php';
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

        include_once __DIR__ . '/../views/test/result.php';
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
        include_once __DIR__ . '/../views/test/result.php';
    }
}
