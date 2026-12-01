<?php

require_once __DIR__ . '/../models/AuthModel.php';
require_once __DIR__ . '/../models/CoursesModel.php';
require_once __DIR__ . '/../models/BlogModel.php';
require_once __DIR__ . '/../models/TestModel.php';

class AuthController
{
     public function showLoginForm()
     {
          require_once __DIR__ . '/../models/ErpModel.php';
          $erp = new ErpModel();
          $classes = $erp->getClasses(true);
          $subjects = $erp->getSubjects(null, true);
          $batches = $erp->getActiveBatches();
          include __DIR__ . '/../views/auth/auth.php';
     }

     public function showSignupForm()
     {
          require_once __DIR__ . '/../models/ErpModel.php';
          $erp = new ErpModel();
          $classes = $erp->getClasses(true);
          $subjects = $erp->getSubjects(null, true);
          $batches = $erp->getActiveBatches();
          include __DIR__ . '/../views/auth/auth.php';
     }

     public function handleLogin()
     {
          if ($_SERVER['REQUEST_METHOD'] === 'POST') {
               $identifier = trim($_POST['email'] ?? ''); // can be email or number
               $password = $_POST['password'] ?? '';

               include_once __DIR__ . '/../../core/database.php';
               $db = new Database();
               $conn = $db->conn;

               $query = "SELECT * FROM users WHERE email = :identifier OR number = :identifier OR username = :identifier LIMIT 1";
               $stmt = $conn->prepare($query);
               $stmt->bindParam(":identifier", $identifier);
               $stmt->execute();
               $user = $stmt->fetch(PDO::FETCH_ASSOC);

               if ($user && password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['fname'] = $user['name'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['user'] = $user;

                    if ($user['role'] === 'admin') {
                         echo "admin";
                    } elseif ($user['role'] === 'parent') {
                         echo "parent";
                    } else {
                         echo "student";
                    }
                    exit;
               } else {
                    // Check if user has a pending enquiry
                    $reqStmt = $conn->prepare("SELECT status FROM enquiries WHERE email = :id OR phone = :id OR parent_email = :id OR parent_phone = :id ORDER BY id DESC LIMIT 1");
                    $reqStmt->execute([':id' => $identifier]);
                    $req = $reqStmt->fetch(PDO::FETCH_ASSOC);
                    if ($req && in_array($req['status'], ['new', 'contacted', 'follow_up'], true)) {
                         echo "Your admission enquiry is under review. Our team will contact you and share your login credentials soon.";
                         exit;
                    }
                    echo "Invalid username, email, or password";
               }
          } else {
               echo "Invalid request method.";
          }
     }

     public function handleSignup()
     {
          if ($_SERVER['REQUEST_METHOD'] === 'POST') {
               $applicantType = ($_POST['applicant_type'] ?? 'self') === 'parent' ? 'parent' : 'self';
               $city = trim($_POST['city'] ?? '');
               $message = trim($_POST['message'] ?? '');

               $childrenPayload = [];
               $totalEstimatedFee = 0.0;

               if ($applicantType === 'parent') {
                    $parentName = trim($_POST['parent_name'] ?? '');
                    $parentPhone = trim($_POST['parent_phone'] ?? '');
                    $parentEmail = trim($_POST['parent_email'] ?? '');
                    $relation = trim($_POST['relation'] ?? 'Parent');

                    if ($parentName === '' || $parentPhone === '') {
                         echo "Parent name and phone number are required.";
                         return;
                    }

                    $rawChildren = $_POST['children'] ?? [];
                    foreach ($rawChildren as $ch) {
                         $cName = trim($ch['name'] ?? '');
                         if ($cName === '') continue;
                         $batchIds = array_map('intval', $ch['batch_ids'] ?? []);
                         $estFee = (float)($ch['estimated_fee'] ?? 0);
                         $totalEstimatedFee += $estFee;
                         $childrenPayload[] = [
                              'name' => $cName,
                              'dob' => trim($ch['dob'] ?? ''),
                              'class_id' => (int)($ch['class_id'] ?? 0),
                              'class_name' => trim($ch['class_name'] ?? ''),
                              'subjects' => is_array($ch['subjects'] ?? null) ? implode(', ', $ch['subjects']) : trim((string)($ch['subjects'] ?? '')),
                              'batch_ids' => $batchIds,
                              'estimated_fee' => $estFee,
                         ];
                    }

                    if (empty($childrenPayload)) {
                         echo "Please add at least one child's details.";
                         return;
                    }

                    $leadName = $parentName . ' (Parent of ' . $childrenPayload[0]['name'] . ')';
                    $leadPhone = $parentPhone;
                    $leadEmail = $parentEmail;
                    $leadClass = $childrenPayload[0]['class_name'];
               } else {
                    $firstName = trim($_POST['fname'] ?? '');
                    $lastName = trim($_POST['lname'] ?? '');
                    $studentName = trim($firstName . ' ' . $lastName);
                    $studentPhone = trim($_POST['number'] ?? '');
                    $studentEmail = trim($_POST['email'] ?? '');
                    $dob = trim($_POST['dob'] ?? '');
                    $classId = (int)($_POST['class_id'] ?? 0);
                    $className = trim($_POST['class'] ?? '');
                    $subjectsArr = $_POST['subjects'] ?? [];
                    $subjectsStr = is_array($subjectsArr) ? implode(', ', $subjectsArr) : trim((string)$subjectsArr);
                    $batchIds = array_map('intval', $_POST['batch_ids'] ?? []);
                    $totalEstimatedFee = (float)($_POST['estimated_fee'] ?? 0);

                    if ($studentName === '' || $studentPhone === '') {
                         echo "Student name and phone number are required.";
                         return;
                    }

                    $childrenPayload[] = [
                         'name' => $studentName,
                         'phone' => $studentPhone,
                         'email' => $studentEmail,
                         'dob' => $dob,
                         'class_id' => $classId,
                         'class_name' => $className,
                         'subjects' => $subjectsStr,
                         'batch_ids' => $batchIds,
                         'estimated_fee' => $totalEstimatedFee,
                    ];

                    $leadName = $studentName;
                    $leadPhone = $studentPhone;
                    $leadEmail = $studentEmail;
                    $leadClass = $className;
                    $parentName = null;
                    $parentPhone = null;
                    $parentEmail = null;
                    $relation = null;
               }

               require_once __DIR__ . '/../models/ErpModel.php';
               $erp = new ErpModel();
               $ok = $erp->createEnquiry([
                    'applicant_type' => $applicantType,
                    'parent_name' => $parentName ?? null,
                    'parent_phone' => $parentPhone ?? null,
                    'parent_email' => $parentEmail ?? null,
                    'relation' => $relation ?? null,
                    'name' => $leadName,
                    'phone' => $leadPhone,
                    'email' => $leadEmail,
                    'class_interested' => $leadClass,
                    'source' => 'registration_page',
                    'message' => $message . ($city ? " | City: {$city}" : ''),
                    'children_json' => json_encode($childrenPayload),
                    'estimated_fee' => $totalEstimatedFee,
               ]);

               if ($ok) {
                    echo "pending_approval";
                    exit();
               } else {
                    echo "Something went wrong. Please try again.";
               }
          } else {
               echo "Invalid request method.";
          }
     }
     public function resetPassword()
     {
          include_once __DIR__ . '/../views/auth/forget-password.php';
     }
     public function forgetPassword()
     {
          if ($_SERVER['REQUEST_METHOD'] === 'POST') {
               $password = $_POST['password'] ?? '';
               $confirmPassword = $_POST['confirm_password'] ?? '';

               if ($password !== $confirmPassword) {
                    echo "Passwords do not match!";
                    return;
               }
               if (strlen($password) < 6) {
                    echo "Password must be at least 6 characters.";
                    return;
               }

               include_once __DIR__ . '/../../core/database.php';
               $db = new Database();
               $conn = $db->conn;

               // Verified reset flow (phone or email OTP verified)
               if (!empty($_SESSION['reset_otp_verified']) && !empty($_SESSION['reset_user_id'])) {
                    $userId = (int)$_SESSION['reset_user_id'];
                    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
                    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
                    $stmt->execute();
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
               } else {
                    // Legacy fallback
                    $email = $_POST['email'] ?? '';
                    $userOtp = $_POST['otp'] ?? '';
                    $sessionOtp = $_SESSION['signup_otp'] ?? '';
                    $sessionNumber = $_SESSION['signup_number'] ?? '';

                    if ($userOtp == '' || $userOtp != $sessionOtp) {
                         echo "Invalid OTP!";
                         return;
                    }
                    if ($email != $sessionNumber) {
                         echo "Phone number or email mismatch!";
                         return;
                    }
                    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :identifier OR number = :identifier LIMIT 1");
                    $stmt->bindParam(':identifier', $email);
                    $stmt->execute();
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
               }

               if (!$user) {
                    echo "User not found!";
                    return;
               }

               $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
               $updateStmt = $conn->prepare("UPDATE users SET password = :password WHERE id = :id");
               $updateStmt->bindParam(':password', $hashedPassword);
               $updateStmt->bindParam(':id', $user['id']);

               if ($updateStmt->execute()) {
                    unset(
                         $_SESSION['signup_otp'],
                         $_SESSION['signup_number'],
                         $_SESSION['reset_otp'],
                         $_SESSION['reset_identifier'],
                         $_SESSION['reset_user_id'],
                         $_SESSION['reset_otp_verified'],
                         $_SESSION['reset_otp_sent_at']
                    );
                    echo "success";
               } else {
                    echo "Failed to update password. Try again.";
               }
          }
     }

     public function verifyResetOtp()
     {
          header('Content-Type: application/json');
          $userOtp = trim($_POST['otp'] ?? '');
          $sessionOtp = (string)($_SESSION['reset_otp'] ?? '');
          $sentAt = (int)($_SESSION['reset_otp_sent_at'] ?? 0);

          if ($sessionOtp === '' || empty($_SESSION['reset_user_id'])) {
               echo json_encode(['ok' => false, 'message' => 'Please request an OTP first.']);
               return;
          }
          if ($sentAt > 0 && (time() - $sentAt) > 600) {
               echo json_encode(['ok' => false, 'message' => 'OTP expired. Please resend a new OTP.']);
               return;
          }
          if ($userOtp === '' || !hash_equals($sessionOtp, $userOtp)) {
               echo json_encode(['ok' => false, 'message' => 'Invalid OTP. Please check and try again.']);
               return;
          }

          $_SESSION['reset_otp_verified'] = true;
          echo json_encode(['ok' => true, 'message' => 'OTP verified! Please enter your new password.']);
     }

     public function sendOtp()
     {
          $purpose = $_POST['purpose'] ?? 'signup';
          $authModel = new AuthModel();

          if ($purpose === 'reset') {
               header('Content-Type: application/json');
               $identifier = trim($_POST['identifier'] ?? $_POST['number'] ?? '');

               $isEmail = (bool)filter_var($identifier, FILTER_VALIDATE_EMAIL);
               $isPhone = (bool)preg_match('/^\d{10}$/', $identifier);

               if (!$isEmail && !$isPhone) {
                    echo json_encode(['ok' => false, 'message' => 'Enter a valid 10-digit phone number or email address.']);
                    return;
               }

               $lastSent = (int)($_SESSION['reset_otp_sent_at'] ?? 0);
               $elapsed = time() - $lastSent;
               if ($lastSent > 0 && $elapsed < 60) {
                    $wait = 60 - $elapsed;
                    echo json_encode(['ok' => false, 'message' => "Please wait {$wait}s before requesting another OTP.", 'wait' => $wait]);
                    return;
               }

               include_once __DIR__ . '/../../core/database.php';
               $db = new Database();
               $stmt = $db->conn->prepare("SELECT id, name, email, number FROM users WHERE email = :id OR number = :id LIMIT 1");
               $stmt->bindParam(':id', $identifier);
               $stmt->execute();
               $user = $stmt->fetch(PDO::FETCH_ASSOC);

               if (!$user) {
                    echo json_encode(['ok' => false, 'message' => 'No account found with this phone number or email.']);
                    return;
               }

               $otp = (string)$authModel->generateOTP();
               $_SESSION['reset_otp'] = $otp;
               $_SESSION['reset_identifier'] = $identifier;
               $_SESSION['reset_user_id'] = (int)$user['id'];
               $_SESSION['reset_otp_verified'] = false;
               $_SESSION['reset_otp_sent_at'] = time();

               $inst = function_exists('setting') ? setting('institute_name', 'Sanskriti Academy') : 'Sanskriti Academy';
               if ($isEmail) {
                    if (class_exists('Mailer')) {
                         try {
                              $mailer = new Mailer();
                              $body = "<p>Hello " . htmlspecialchars($user['name'] ?? 'User') . ",</p>"
                                   . "<p>Your password reset OTP for <strong>{$inst}</strong> is: <strong style='font-size:18px;'>{$otp}</strong></p>"
                                   . "<p>This OTP is valid for 10 minutes. Do not share it with anyone.</p>";
                              $mailer->sendMail($identifier, "Password Reset OTP - {$inst}", $body);
                         } catch (Throwable $e) {
                              error_log("Reset OTP Mail Error: " . $e->getMessage());
                         }
                    }
                    echo json_encode(['ok' => true, 'message' => "OTP sent to your email ({$identifier}).", 'cooldown' => 60]);
                    return;
               }

               $message = "Your password reset OTP for {$inst} is {$otp}. Do not share it with anyone.";
               $smsResponse = $authModel->sendSms($identifier, $otp, $message);
               error_log("Reset SMS Response: " . $smsResponse);
               echo json_encode(['ok' => true, 'message' => "OTP sent to your mobile ({$identifier}).", 'cooldown' => 60]);
               return;
          }

          $number = $_POST['number'] ?? '';

          if (strlen($number) != 10) {
               echo "Invalid Number";
               return;
          }

          $otp = $authModel->generateOTP();

          $_SESSION['signup_otp'] = $otp;
          $_SESSION['signup_number'] = $number;

          $message = "Welcome to Sunskriti Academy, Your OTP for signup is $otp. Do not share it with anyone.";

          $smsResponse = $authModel->sendSms($number, $otp, $message);

          error_log("SMS Response: " . $smsResponse);

          echo "success";
     }
     public function updateDetails()
     {
          if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
               include_once __DIR__ . '/../../core/database.php';
               $db = new Database();
               $conn = $db->conn;

               $id = $_SESSION['user_id'];
               $name = $_POST['name'] ?? '';
               $email = $_POST['email'] ?? '';
               $number = $_POST['number'] ?? '';
               $city = $_POST['city'] ?? '';
               $class = $_POST['class'] ?? '';
               $course = $_POST['course'] ?? '';

               $query = "UPDATE users SET name = :name, email = :email, number = :number, city = :city, class = :class, course = :course WHERE id = :id";
               $stmt = $conn->prepare($query);
               $stmt->bindParam(':name', $name);
               $stmt->bindParam(':email', $email);
               $stmt->bindParam(':number', $number);
               $stmt->bindParam(':city', $city);
               $stmt->bindParam(':class', $class);
               $stmt->bindParam(':course', $course);
               $stmt->bindParam(':id', $id);

               if ($stmt->execute()) {
                    // Refresh session user
                    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
                    $stmt->bindParam(':id', $id);
                    $stmt->execute();
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    $_SESSION['user'] = $user;

                    echo "<script>alert('details_updated');window.location.href='?url=account';</script>";
               } else {
                    echo "<script>alert('update_failed');window.location.href='?url=account';</script>";
               }
          } else {
               echo "<script>alert('unauthorized');window.location.href='?url=account';</script>";
          }
     }

     
     public function deleteAccount()
     {
          if (isset($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
               $password = $_POST['password'] ?? '';

               include_once __DIR__ . '/../../core/database.php';
               $db = new Database();
               $conn = $db->conn;

               $email = $_SESSION['user']['email'];
               // Fetch user to verify password
               $query = "SELECT password FROM users WHERE email = :email";
               $stmt = $conn->prepare($query);
               $stmt->bindParam(':email', $email);
               $stmt->execute();
               $user = $stmt->fetch(PDO::FETCH_ASSOC);

               if ($user && password_verify($password, $user['password'])) {
                    // Delete account
                    $delQuery = "DELETE FROM users WHERE email = :email";
                    $delStmt = $conn->prepare($delQuery);
                    $delStmt->bindParam(':email', $email);

                    if ($delStmt->execute()) {
                         session_unset();
                         session_destroy();
                         echo "account_deleted";
                    } else {
                         echo "delete_failed";
                    }
               } else {
                    echo "invalid_password";
               }
          } else {
               echo "unauthorized";
          }
     }

     public function adminDashboard()
     {
          Middleware::requireAdmin();
          $userModel = new AuthModel();
          $users = $userModel->getAllUsers();
          $totalUsers = count($users);
          $blogsModel = new BlogModel();
          $blogs = $blogsModel->getAllBlogs();
          $totalBlogs = count($blogs);

          $courseModel = new CourseModel();
          $courses = $courseModel->getAllCourses();
          $totalCourses = count($courses);
          $categories = ['Programming', 'Design', 'Marketing', 'Business', 'Science'];

          $testModel = new TestModel();
          $tests = $testModel->getAllLiveTests();
          $totalTests = count($tests);


          require_once __DIR__ . '/../models/ErpModel.php';
          $erpStats = (new ErpModel())->getErpStats();

          // Single view file me sab pass karo
          require __DIR__ . '/../views/admin/dashboard/index.php';
          exit;
     }

     public function accountdetails()
     {
          include __DIR__ . '/../views/auth/account.php';
          exit;
     }

     public function logoutUser()
     {
          session_unset();
          session_destroy();
          header("Location: ?url=");
          exit;
     }

     public function deleteUser()
     {
          if (isset($_POST['id'])) {
               $id = $_POST['id'];
               $model = new AuthModel();
               if ($model->deleteUser($id)) {
                    echo "User deleted successfully.";
                    header("Location: ?url=adminUsers");
               } else {
                    echo "Failed to delete user.";
                    header("Location: ?url=adminUsers");
               }
          } else {
               echo "Invalid request.";
               header("Location: ?url=adminUsers");
          }
     }
     public function updateUser()
     {
          if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
               $id = $_POST['id'];
               $data = [
                    'fname' => $_POST['fname'],
                    'lname' => $_POST['lname'],
                    'email' => $_POST['email'],
                    'phone' => $_POST['phone'],
                    'dob' => $_POST['dob'],
                    'city' => $_POST['city'],
                    'course' => $_POST['course'],
                    'class' => $_POST['class']
               ];

               $model = new AuthModel();
               if ($model->updateUser($id, $data)) {
                    echo "User updated successfully.";
               } else {
                    echo "Failed to update user.";
               }
          } else {
               echo "Invalid request.";
          }
     }
}
