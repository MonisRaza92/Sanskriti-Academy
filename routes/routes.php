<?php
/**
 * Clean Central Application Router
 */
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/CoursesController.php';
require_once __DIR__ . '/../app/controllers/BlogController.php';
require_once __DIR__ . '/../app/controllers/TestController.php';
require_once __DIR__ . '/../app/controllers/PaymentController.php';
require_once __DIR__ . '/../app/controllers/CmsController.php';
require_once __DIR__ . '/../app/controllers/ErpController.php';
require_once __DIR__ . '/../app/controllers/PortalController.php';
require_once __DIR__ . '/../core/Mailer.php';

$routes = [
    // ======================== PUBLIC PAGES ========================
    ''                    => 'HomeController@index',
    'courses'             => 'HomeController@courses',
    'course-details'      => 'HomeController@courseDetails',
    'notes'               => 'HomeController@notes',
    'blogs'               => 'BlogController@showAllBlogs',
    'blog'                => 'BlogController@viewBlog',
    'privacy-policy'      => 'HomeController@privacyPolicy',
    'terms-and-conditions'=> 'HomeController@termsAndConditions',
    'submitEnquiry'       => 'ErpController@submitEnquiry',

    // ======================== AUTHENTICATION ========================
    'login'               => 'AuthController@showLoginForm',
    'signup'              => 'AuthController@showSignupForm',
    'loginSubmit'         => 'AuthController@handleLogin',
    'signupSubmit'        => 'AuthController@handleSignup',
    'logout'              => 'AuthController@logoutUser',
    'sendOtp'             => 'AuthController@sendOtp',
    'verifyResetOtp'      => 'AuthController@verifyResetOtp',
    'reset-password'      => 'AuthController@resetPassword',
    'forget-password'     => 'AuthController@forgetPassword',
    'forgotPassword'      => 'AuthController@resetPassword',
    'resetPassword'       => 'AuthController@handleResetPassword',

    // ======================== STUDENT & PARENT PORTALS ========================
    'student'             => 'PortalController@studentDashboard',
    'submitAssignment'    => 'PortalController@submitAssignment',
    'submitDoubt'         => 'PortalController@submitDoubt',
    'parent'              => 'PortalController@parentDashboard',
    'submitParentRequest' => 'PortalController@submitParentRequest',
    'account'             => 'AuthController@accountdetails',
    'changePassword'      => 'AuthController@changePassword',
    'updateDetails'       => 'AuthController@updateDetails',
    'deleteAccount'       => 'AuthController@deleteAccount',
    'tests'               => 'HomeController@tests',
    'testSelect'          => 'HomeController@selectTest',
    'subjectSelect'       => 'HomeController@showSubjectSelect',
    'chapterSelect'       => 'HomeController@showChapterSelect',
    'startTest'           => 'HomeController@startTest',
    'selectTest'          => 'TestController@selectTest',
    'submitAnswer'        => 'TestController@submitAnswer',
    'result'              => 'TestController@result',
    'showTestResult'      => 'TestController@showTestResult',
    'viewTestResults'     => 'TestController@viewTestResults',

    // ======================== PAYMENTS ========================
    'payment'             => 'PaymentController@payment',
    'callback'            => 'PaymentController@callback',
    'paymentWebhook'      => 'PaymentController@webhook',
    'buy-course'          => 'PaymentController@buyCourse',
    'payment-success'     => 'PaymentController@paymentSuccess',
    'payment-fail'        => 'PaymentController@paymentFail',

    // ======================== ADMIN DASHBOARD & USERS ========================
    'admin'               => 'AuthController@adminDashboard',
    'adminUsers'          => 'AdminController@adminUsers',
    'adminParents'        => 'AdminController@adminParents',
    'adminUpdateUserFull' => 'ErpController@updateUserFull',
    'admin/showUsers'     => 'AuthController@showUsers',
    'updateUser'          => 'AuthController@updateUser',
    'deleteUser'          => 'AuthController@deleteUser',
    'export-users-csv'    => 'AdminController@exportUsersToCSV',

    // ======================== ADMIN ACADEMICS (COURSES, NOTES, TESTS, BLOGS, EVENTS) ========================
    'adminCourses'        => 'AdminController@adminCourses',
    'adminCourseForm'     => 'CourseController@courseForm',
    'admin/showCourses'   => 'AuthController@showCourses',
    'resources'           => 'CourseController@resources',
    'addCourse'           => 'CourseController@addCourse',
    'viewCourses'         => 'CourseController@viewCourses',
    'viewCourse'          => 'CourseController@viewCourse',
    'updateCourse'        => 'CourseController@updateCourse',
    'deleteCourse'        => 'CourseController@deleteCourse',
    'adminAddLesson'      => 'CourseController@addLesson',
    'adminDeleteLesson'   => 'CourseController@deleteLesson',

    'adminNotes'          => 'AdminController@adminNotes',
    'adminNotesUpload'    => 'AdminController@adminNotesUpload',
    'adminNotesDelete'    => 'AdminController@adminNotesDelete',

    'adminTests'          => 'AdminController@adminTests',
    'adminTestForm'       => 'TestController@testForm',
    'deleteTest'          => 'TestController@deleteTest',
    'adminResults'        => 'AdminController@adminResults',
    'adminResultsByTest'  => 'AdminController@adminResultsByTest',
    'adminAddTest'        => 'TestController@addTest',
    'updateTest'          => 'TestController@updateTest',
    'updateTestStatus'    => 'TestController@updateTestStatus',
    'adminAddQuestion'    => 'TestController@addQuestion',
    'updateQuestion'      => 'TestController@updateQuestion',
    'deleteQuestion'      => 'TestController@deleteQuestion',

    'adminEvents'         => 'AdminController@adminEvents',
    'adminAddEvent'       => 'AdminController@addEvent',
    'adminUpdateEvent'    => 'AdminController@updateEvent',
    'adminDeleteEvent'    => 'AdminController@deleteEvent',

    'adminBlogs'          => 'BlogController@showAdminBlogs',
    'handleBlogUpload'    => 'BlogController@handleUpload',
    'deleteBlog'          => 'BlogController@deleteBlog',

    // ======================== ADMIN CRM & ERP ========================
    'adminRegistrations'       => 'ErpController@adminRegistrations',
    'adminApproveRegistration' => 'ErpController@approveRegistration',
    'adminRejectRegistration'  => 'ErpController@rejectRegistration',
    'adminEnquiries'           => 'ErpController@adminEnquiries',
    'adminDirectAdmission'     => 'ErpController@directAdmission',
    'adminApproveEnquiry'      => 'ErpController@approveEnquiry',
    'adminUpdateEnquiry'       => 'ErpController@updateEnquiry',
    'adminDeleteEnquiry'       => 'ErpController@deleteEnquiry',
    'adminClasses'             => 'ErpController@adminClasses',
    'adminSaveClass'           => 'ErpController@saveClass',
    'adminDeleteClass'         => 'ErpController@deleteClass',
    'adminSaveSubject'         => 'ErpController@saveSubject',
    'adminDeleteSubject'       => 'ErpController@deleteSubject',
    'adminBatches'             => 'ErpController@adminBatches',
    'adminSaveBatch'           => 'ErpController@saveBatch',
    'adminDeleteBatch'         => 'ErpController@deleteBatch',
    'adminAssignStudent'       => 'ErpController@assignStudentToBatch',
    'adminSaveAttendance'      => 'ErpController@saveAttendance',
    'adminFees'                => 'ErpController@adminFees',
    'adminSyncMonthlyFees'     => 'ErpController@syncMonthlyFees',
    'adminCreateInvoice'       => 'ErpController@createInvoice',
    'adminRecordPayment'       => 'ErpController@recordFeePayment',
    'adminRecordStudentPayment'=> 'ErpController@recordStudentPayment',
    'adminSendFeeReminder'     => 'ErpController@sendFeeReminder',
    'adminBulkEmailReminders'  => 'ErpController@sendBulkEmailReminders',
    'adminAssignments'         => 'ErpController@adminAssignments',
    'adminSaveAssignment'      => 'ErpController@saveAssignment',
    'adminDeleteAssignment'    => 'ErpController@deleteAssignment',
    'adminGradeSubmission'     => 'ErpController@gradeSubmission',
    'adminParentRequests'      => 'ErpController@adminParentRequests',
    'adminReplyParentRequest'  => 'ErpController@replyParentRequest',

    // ======================== ADMIN CMS & SYSTEM ========================
    'adminSettings'       => 'CmsController@adminSettings',
    'adminSaveSettings'   => 'CmsController@saveSettings',
    'adminTeachers'       => 'CmsController@adminTeachers',
    'adminSaveTeacher'    => 'CmsController@saveTeacher',
    'adminDeleteTeacher'  => 'CmsController@deleteTeacher',
    'adminFaqs'           => 'CmsController@adminFaqs',
    'adminSaveFaq'        => 'CmsController@saveFaq',
    'adminDeleteFaq'      => 'CmsController@deleteFaq',
    'adminToppers'        => 'CmsController@adminToppers',
    'adminSaveTopper'     => 'CmsController@saveTopper',
    'adminDeleteTopper'   => 'CmsController@deleteTopper',
    'adminNotices'        => 'CmsController@adminNotices',
    'adminSaveNotice'     => 'CmsController@saveNotice',
    'adminDeleteNotice'   => 'CmsController@deleteNotice',
    'adminAuditLogs'      => 'CmsController@adminAuditLogs',
];

function handleRequest(array $routes): void
{
    $url = trim($_GET['url'] ?? '', '/');

    if (!array_key_exists($url, $routes)) {
        http_response_code(404);
        echo "Page not found!";
        return;
    }

    [$controllerName, $action] = explode('@', $routes[$url]);
    if (!class_exists($controllerName)) {
        http_response_code(500);
        echo "Controller {$controllerName} not found.";
        return;
    }

    $controller = new $controllerName();
    if (!method_exists($controller, $action)) {
        http_response_code(500);
        echo "Action {$action} not found on {$controllerName}.";
        return;
    }

    if ($url === 'blog' && isset($_GET['slug'])) {
        $controller->viewBlog($_GET['slug']);
    } else {
        $controller->$action();
    }
}

handleRequest($routes);
