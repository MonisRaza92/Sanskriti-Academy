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
               $email = $_POST['email'];
               $password = $_POST['password'];
               $confirmPassword = $_POST['confirm_password'];

               $userOtp = isset($_POST['otp']) ? $_POST['otp'] : '';
               $sessionOtp = isset($_SESSION['signup_otp']) ? $_SESSION['signup_otp'] : '';
               $sessionNumber = isset($_SESSION['signup_number']) ? $_SESSION['signup_number'] : '';

               // OTP Validation
               if ($userOtp != $sessionOtp) {
                    echo "Invalid OTP!";
                    return;
               }

               // Email or number match check
               if ($email != $sessionNumber) {
                    echo "Phone number or email mismatch!";
                    return;
               }

               // Password match check
               if ($password !== $confirmPassword) {
                    echo "Passwords do not match!";
                    return;
               }

               // Password length validation
               if (strlen($password) < 6) {
                    echo "Password must be at least 6 characters.";
                    return;
               }

               include_once __DIR__ . '/../../core/database.php';
               $db = new Database();
               $conn = $db->conn;

               $identifier = $email; // Use same value for email or phone
               $query = "SELECT * FROM users WHERE email = :identifier OR number = :identifier LIMIT 1";
               $stmt = $conn->prepare($query);
               $stmt->bindParam(":identifier", $identifier);
               $stmt->execute();
               $user = $stmt->fetch(PDO::FETCH_ASSOC);

               if (!$user) {
                    echo "User not found! Please Resigter";
                    return;
               }

               // Hash the new password
               $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

               // Update password in database
               $updateQuery = "UPDATE users SET password = :password WHERE id = :id";
               $updateStmt = $conn->prepare($updateQuery);
               $updateStmt->bindParam(":password", $hashedPassword);
               $updateStmt->bindParam(":id", $user['id']);

               if ($updateStmt->execute()) {
                    // Clear OTP session
                    unset($_SESSION['signup_otp']);
                    unset($_SESSION['signup_number']);
                    // Auto login
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user'] = $user;
                    $_SESSION['role'] = $user['role'] ?? 'user';

                    echo "Password updated successfully. You can now login.";
                    
               } else {
                    echo "Failed to update password. Try again.";
               }
          }
     }

     public function sendOtp()
     {
          $number = $_POST['number'] ?? '';

          if (strlen($number) != 10) {
               echo "Invalid Number";
               return;
          }

          $authModel = new AuthModel();
          $otp = $authModel->generateOTP();

          $_SESSION['signup_otp'] = $otp;
          $_SESSION['signup_number'] = $number;

          $message = "Welcome to Sunskriti Academy, Your OTP for signup is $otp. Do not share it with anyone.";

          $smsResponse = $authModel->sendSms($number, $otp, $message);

          // Debugging SMS API Response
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
