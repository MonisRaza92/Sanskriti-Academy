<?php
require_once __DIR__ . '/../models/ErpModel.php';
require_once __DIR__ . '/../models/CmsModel.php';

class ErpController
{
    private $erpModel;
    private $cmsModel;

    public function __construct()
    {
        $this->erpModel = new ErpModel();
        $this->cmsModel = new CmsModel();
    }

    /* ======================== PUBLIC ENQUIRY SUBMISSION ======================== */
    public function submitEnquiry(): void
    {
        Security::verifyCsrf();
        $ipKey = 'enquiry_' . ($_SERVER['REMOTE_ADDR'] ?? '0');
        if (!Security::checkRateLimit($ipKey, 5, 300)) {
            Security::setFlash('danger', 'Too many enquiries submitted. Please wait a few minutes.');
            header('Location: ?url=#enquiry');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if ($name === '' || $phone === '') {
            Security::setFlash('danger', 'Name and Phone number are required.');
            header('Location: ?url=#enquiry');
            exit;
        }

        $this->erpModel->createEnquiry([
            'name' => $name,
            'phone' => $phone,
            'email' => trim($_POST['email'] ?? ''),
            'class_interested' => trim($_POST['class_interested'] ?? ''),
            'source' => 'website',
            'message' => trim($_POST['message'] ?? ''),
        ]);

        Security::setFlash('success', 'Thank you! Your enquiry has been received. Our team will contact you shortly.');
        header('Location: ?url=#enquiry');
        exit;
    }

    /* ======================== CRM ENQUIRIES & ADMISSION APPROVAL ======================== */
    public function adminEnquiries(): void
    {
        Middleware::requireAdmin();
        $statusFilter = $_GET['status'] ?? 'all';
        $enquiries = $this->erpModel->getEnquiries($statusFilter);
        $batches = $this->erpModel->getActiveBatches();
        $classes = $this->erpModel->getClasses(true);
        $parents = $this->erpModel->getParentsReport();
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/crm/enquiries.php';
    }

    public function directAdmission(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $parentInput = [
            'create_parent' => ($_POST['admission_type'] ?? 'student') === 'parent_new',
            'existing_parent_id' => ($_POST['admission_type'] ?? '') === 'parent_existing' ? (int)($_POST['existing_parent_id'] ?? 0) : null,
            'name' => trim($_POST['parent_name'] ?? ''),
            'phone' => trim($_POST['parent_phone'] ?? ''),
            'email' => trim($_POST['parent_email'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'username' => trim($_POST['parent_username'] ?? ''),
            'password' => trim($_POST['parent_password'] ?? ''),
        ];
        $childrenInput = $_POST['children'] ?? [];

        $res = $this->erpModel->createDirectAdmission($parentInput, $childrenInput);
        if ($res['success']) {
            $_SESSION['generated_credentials'] = $res['credentials'];
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'direct_admission', 'Created account(s) directly from Admissions');
            Security::setFlash('success', 'Account(s), batch enrollments & fee invoice created successfully!');
        } else {
            Security::setFlash('danger', $res['error'] ?? 'Failed to create account.');
        }
        header('Location: ?url=adminEnquiries');
        exit;
    }

    public function updateUserFull(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $userId = (int)($_POST['user_id'] ?? 0);
        $redirect = $_POST['redirect_to'] ?? 'adminUsers';
        $batchIds = isset($_POST['sync_batches']) ? ($_POST['batch_ids'] ?? []) : null;

        $res = $this->erpModel->updateUserDetails($userId, [
            'name' => $_POST['name'] ?? '',
            'username' => $_POST['username'] ?? '',
            'email' => $_POST['email'] ?? '',
            'number' => $_POST['number'] ?? '',
            'city' => $_POST['city'] ?? '',
            'class' => $_POST['class'] ?? '',
            'dob' => $_POST['dob'] ?? '',
            'parent_id' => $_POST['parent_id'] ?? null,
            'password' => $_POST['password'] ?? '',
        ], $batchIds);

        if ($res['success']) {
            if ($userId === (int)($_SESSION['user_id'] ?? 0)) {
                $_SESSION['user']['name'] = trim($_POST['name'] ?? $_SESSION['user']['name']);
                $_SESSION['user']['email'] = trim($_POST['email'] ?? $_SESSION['user']['email']);
                $_SESSION['user']['number'] = trim($_POST['number'] ?? $_SESSION['user']['number']);
                $_SESSION['user']['username'] = trim($_POST['username'] ?? ($_SESSION['user']['username'] ?? ''));
            }
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'update_user_details', "Updated user #{$userId}");
            Security::setFlash('success', 'Details updated successfully.');
        } else {
            Security::setFlash('danger', $res['error'] ?? 'Failed to update details.');
        }
        header('Location: ?url=' . $redirect);
        exit;
    }

    public function approveEnquiry(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $enquiryId = (int)($_POST['enquiry_id'] ?? 0);
        $parentInput = [
            'create_parent' => !empty($_POST['create_parent']),
            'name' => trim($_POST['parent_name'] ?? ''),
            'phone' => trim($_POST['parent_phone'] ?? ''),
            'email' => trim($_POST['parent_email'] ?? ''),
            'username' => trim($_POST['parent_username'] ?? ''),
            'password' => trim($_POST['parent_password'] ?? ''),
        ];
        $childrenInput = $_POST['children'] ?? [];

        $res = $this->erpModel->approveEnquiryAndCreateAccounts($enquiryId, $childrenInput, $parentInput);
        if ($res['success']) {
            $_SESSION['generated_credentials'] = $res['credentials'];
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'approve_admission', "Enquiry #{$enquiryId} approved & accounts created");
            Security::setFlash('success', 'Admission approved! Login credentials and fee invoice generated.');
        } else {
            Security::setFlash('danger', $res['error'] ?? 'Failed to approve admission.');
        }
        header('Location: ?url=adminEnquiries');
        exit;
    }

    public function updateEnquiry(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'new';
        $followUp = $_POST['follow_up_date'] ?? null;
        $notes = trim($_POST['admin_notes'] ?? '');

        if ($id) {
            $this->erpModel->updateEnquiry($id, $status, $followUp, $notes);
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'update_enquiry', "Enquiry #{$id} -> {$status}");
            Security::setFlash('success', 'Enquiry lead updated.');
        }
        header('Location: ?url=adminEnquiries');
        exit;
    }

    public function deleteEnquiry(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf($_POST['csrf_token'] ?? ($_GET['csrf_token'] ?? ''));
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id) {
            $this->erpModel->deleteEnquiry($id);
            Security::setFlash('success', 'Enquiry deleted.');
        }
        header('Location: ?url=adminEnquiries');
        exit;
    }

    /* ======================== BATCHES & ATTENDANCE ======================== */
    public function adminBatches(): void
    {
        Middleware::requireAdmin();
        $batches = $this->erpModel->getBatches();
        $classes = $this->erpModel->getClasses(true);
        $subjects = $this->erpModel->getSubjects(null, true);
        $teachers = $this->cmsModel->getTeachers(true);
        $students = $this->erpModel->getAllStudents();
        $selectedBatchId = (int)($_GET['batch_id'] ?? ($batches[0]['id'] ?? 0));
        $attendanceDate = $_GET['date'] ?? date('Y-m-d');
        $batchStudents = $selectedBatchId ? $this->erpModel->getStudentsInBatch($selectedBatchId) : [];
        $attendanceMap = $selectedBatchId ? $this->erpModel->getAttendanceByBatchAndDate($selectedBatchId, $attendanceDate) : [];
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/erp/batches.php';
    }

    public function saveBatch(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $data = [
            'batch_name' => trim($_POST['batch_name'] ?? ''),
            'class_id' => $_POST['class_id'] ?? null,
            'class_level' => trim($_POST['class_level'] ?? ''),
            'subject_id' => $_POST['subject_id'] ?? null,
            'subject' => trim($_POST['subject'] ?? ''),
            'teacher_id' => $_POST['teacher_id'] ?? null,
            'timing' => trim($_POST['timing'] ?? ''),
            'monthly_fee' => (float)($_POST['monthly_fee'] ?? 0),
            'start_date' => $_POST['start_date'] ?? null,
            'status' => $_POST['status'] ?? 'active',
        ];
        $this->erpModel->saveBatch($data, $id);
        $this->cmsModel->logAction($_SESSION['user_id'] ?? null, $id ? 'update_batch' : 'create_batch', $data['batch_name']);
        Security::setFlash('success', $id ? 'Batch updated.' : 'Batch created.');
        header('Location: ?url=adminBatches');
        exit;
    }

    public function deleteBatch(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf($_POST['csrf_token'] ?? ($_GET['csrf_token'] ?? ''));
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id) {
            $this->erpModel->deleteBatch($id);
            Security::setFlash('success', 'Batch deleted.');
        }
        header('Location: ?url=adminBatches');
        exit;
    }

    public function assignStudentToBatch(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $userId = (int)($_POST['user_id'] ?? 0);
        $batchId = (int)($_POST['batch_id'] ?? 0);
        $rollNo = trim($_POST['roll_no'] ?? '');

        if ($userId && $batchId) {
            $this->erpModel->assignStudentToBatch($userId, $batchId, $rollNo);
            Security::setFlash('success', 'Student assigned to batch.');
        }
        header("Location: ?url=adminBatches&batch_id={$batchId}");
        exit;
    }

    public function saveAttendance(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $batchId = (int)($_POST['batch_id'] ?? 0);
        $date = $_POST['attendance_date'] ?? date('Y-m-d');
        $statuses = $_POST['attendance'] ?? [];

        if ($batchId && !empty($statuses)) {
            $this->erpModel->markAttendance($batchId, $date, $statuses, $_SESSION['user_id'] ?? null);
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'mark_attendance', "Batch #{$batchId} on {$date}");
            Security::setFlash('success', "Attendance saved for {$date}.");
        }
        header("Location: ?url=adminBatches&batch_id={$batchId}&date={$date}");
        exit;
    }

    /* ======================== FEE MANAGEMENT & REMINDERS ======================== */
    public function adminFees(): void
    {
        Middleware::requireAdmin();
        $this->erpModel->syncMonthlyBatchFees();
        $statusFilter = $_GET['status'] ?? 'all';
        $invoices = $this->erpModel->getInvoices($statusFilter);
        $studentsWithDue = $this->erpModel->getStudentsWithFeeReport(['fee_status' => 'due']);
        $transactions = $this->erpModel->getTransactions(30);
        $reminders = $this->erpModel->getReminders(30);
        $students = $this->erpModel->getAllStudents();
        $batches = $this->erpModel->getBatches();
        $stats = $this->erpModel->getErpStats();
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/erp/fees.php';
    }

    public function syncMonthlyFees(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $month = $_POST['billing_month'] ?? date('Y-m');
        $count = $this->erpModel->syncMonthlyBatchFees($month);
        $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'sync_monthly_fees', "Generated {$count} batch invoices for {$month}");
        Security::setFlash('success', "Batch fees synced for {$month}: {$count} new monthly invoice(s) generated.");
        header('Location: ?url=adminFees');
        exit;
    }

    public function recordStudentPayment(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $userId = (int)($_POST['user_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $mode = $_POST['payment_mode'] ?? 'cash';
        $refNo = trim($_POST['reference_no'] ?? '');
        $remarks = trim($_POST['remarks'] ?? '');
        $redirect = $_POST['redirect_to'] ?? 'adminFees';

        $res = $this->erpModel->recordStudentPayment($userId, $amount, $mode, $refNo, $_SESSION['user_id'] ?? null, $remarks);
        if ($res['success']) {
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'collect_student_fee', "Student #{$userId} paid ₹{$amount} ({$res['receipt_no']})");
            Security::setFlash('success', "Payment recorded! Receipt(s): {$res['receipt_no']}");
        } else {
            Security::setFlash('danger', $res['error'] ?? 'Payment failed.');
        }
        header('Location: ?url=' . $redirect);
        exit;
    }

    public function sendBulkEmailReminders(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $dueStudents = $this->erpModel->getStudentsWithFeeReport(['fee_status' => 'due']);
        $sent = 0;
        $mailer = class_exists('Mailer') ? new Mailer() : null;
        $inst = setting('institute_name', 'Sanskriti Academy');

        foreach ($dueStudents as $st) {
            $toEmail = !empty($st['parent_email']) ? $st['parent_email'] : ($st['email'] ?? '');
            if ($toEmail === '' || str_ends_with($toEmail, '.local')) continue;

            $invId = !empty($st['pending_invoices'][0]['id']) ? (int)$st['pending_invoices'][0]['id'] : 0;
            $msg = $st['reminder_text'];
            $this->erpModel->logFeeReminder($invId, (int)$st['id'], 'email', $msg, $_SESSION['user_id'] ?? null);

            if ($mailer) {
                try {
                    $mailer->sendMail($toEmail, "Fee Payment Reminder - {$inst}", nl2br(e($msg)));
                } catch (Throwable $e) {}
            }
            $sent++;
        }

        $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'bulk_fee_reminders', "Sent {$sent} email reminders");
        Security::setFlash('success', "Email fee reminders processed & logged for {$sent} due student(s)/parent(s).");
        header('Location: ?url=adminFees');
        exit;
    }

    public function createInvoice(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $this->erpModel->createInvoice([
            'user_id' => (int)($_POST['user_id'] ?? 0),
            'batch_id' => $_POST['batch_id'] ?? null,
            'title' => trim($_POST['title'] ?? 'Monthly Tuition Fee'),
            'total_amount' => (float)($_POST['total_amount'] ?? 0),
            'discount' => (float)($_POST['discount'] ?? 0),
            'due_date' => $_POST['due_date'] ?? date('Y-m-d', strtotime('+7 days')),
            'notes' => trim($_POST['notes'] ?? ''),
        ]);

        $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'create_invoice', "Created fee invoice for student #" . (int)$_POST['user_id']);
        Security::setFlash('success', 'Fee invoice created successfully.');
        header('Location: ?url=adminFees');
        exit;
    }

    public function recordFeePayment(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $invoiceId = (int)($_POST['invoice_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $mode = $_POST['payment_mode'] ?? 'cash';
        $refNo = trim($_POST['reference_no'] ?? '');
        $remarks = trim($_POST['remarks'] ?? '');

        $res = $this->erpModel->recordPayment($invoiceId, $amount, $mode, $refNo, $_SESSION['user_id'] ?? null, $remarks);
        if ($res['success']) {
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'record_fee_payment', "Receipt {$res['receipt_no']} (₹{$amount})");
            Security::setFlash('success', "Payment recorded! Receipt No: {$res['receipt_no']}");
        } else {
            Security::setFlash('danger', $res['error'] ?? 'Failed to record payment.');
        }
        header('Location: ?url=adminFees');
        exit;
    }

    public function sendFeeReminder(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $invoiceId = (int)($_POST['invoice_id'] ?? 0);
        $userId = (int)($_POST['user_id'] ?? 0);
        $channel = $_POST['channel'] ?? 'whatsapp';
        $message = trim($_POST['message'] ?? '');
        $studentEmail = trim($_POST['student_email'] ?? '');
        $studentPhone = preg_replace('/[^0-9]/', '', $_POST['student_phone'] ?? '');

        if ($userId && $message !== '') {
            if ($invoiceId <= 0) {
                $stInvs = $this->erpModel->getStudentInvoices($userId);
                foreach ($stInvs as $si) {
                    if ((float)$si['due_amount'] > 0) { $invoiceId = (int)$si['id']; break; }
                }
            }
            $this->erpModel->logFeeReminder($invoiceId, $userId, $channel, $message, $_SESSION['user_id'] ?? null);
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'send_fee_reminder', "Sent {$channel} reminder for student #{$userId}");

            if ($channel === 'email' && $studentEmail !== '' && class_exists('Mailer')) {
                try {
                    $mailer = new Mailer();
                    $mailer->sendMail($studentEmail, 'Fee Payment Reminder - ' . setting('institute_name', 'Sanskriti Academy'), nl2br(e($message)));
                } catch (Throwable $e) {
                    // Logged in fee_reminders even if local SMTP is not configured
                }
            }

            if ($channel === 'whatsapp' && $studentPhone !== '') {
                $waPhone = (strlen($studentPhone) === 10) ? ('91' . $studentPhone) : $studentPhone;
                $waUrl = 'https://wa.me/' . $waPhone . '?text=' . urlencode($message);
                $_SESSION['whatsapp_redirect'] = $waUrl;
            }

            Security::setFlash('success', 'Fee reminder logged & triggered successfully.');
        }
        $redirect = $_POST['redirect_to'] ?? 'adminFees';
        header('Location: ?url=' . $redirect);
        exit;
    }

    /* ======================== CLASSES, SUBJECTS & BATCHES ======================== */
    public function adminClasses(): void
    {
        Middleware::requireAdmin();
        $classes = $this->erpModel->getClasses(false);
        $subjects = $this->erpModel->getSubjects(null, false);
        $batches = $this->erpModel->getBatches();
        $teachers = $this->cmsModel->getTeachers(true);
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/erp/classes.php';
    }

    public function saveClass(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $data = [
            'class_name' => trim($_POST['class_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        if ($data['class_name'] !== '') {
            $this->erpModel->saveClass($data, $id);
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, $id ? 'update_class' : 'add_class', $data['class_name']);
            Security::setFlash('success', $id ? 'Class updated.' : 'Class added.');
        }
        header('Location: ?url=adminClasses');
        exit;
    }

    public function deleteClass(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->erpModel->deleteClass($id);
            Security::setFlash('success', 'Class and its subjects deleted.');
        }
        header('Location: ?url=adminClasses');
        exit;
    }

    public function saveSubject(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $classId = (int)($_POST['class_id'] ?? 0);
        $subjectName = trim($_POST['subject_name'] ?? '');
        if ($classId && $subjectName !== '') {
            $this->erpModel->saveSubject($classId, $subjectName, 1);
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'add_subject', "{$subjectName} (Class #{$classId})");
            Security::setFlash('success', 'Subject added to class.');
        }
        header('Location: ?url=adminClasses');
        exit;
    }

    public function deleteSubject(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->erpModel->deleteSubject($id);
            Security::setFlash('success', 'Subject removed.');
        }
        header('Location: ?url=adminClasses');
        exit;
    }

    /* ======================== REGISTRATION APPROVAL FLOW ======================== */
    public function adminRegistrations(): void
    {
        Middleware::requireAdmin();
        $statusFilter = $_GET['status'] ?? 'pending';
        $requests = $this->erpModel->getRegistrationRequests($statusFilter);
        $pendingCount = $this->erpModel->getPendingRegistrationCount();
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/crm/registrations.php';
    }

    public function approveRegistration(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $remark = trim($_POST['admin_remark'] ?? '');
        $res = $this->erpModel->approveRegistration($id, $_SESSION['user_id'] ?? null, $remark);
        if ($res['success']) {
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'approve_registration', "Approved student: {$res['name']} (User #{$res['user_id']})");
            Security::setFlash('success', "Student '{$res['name']}' approved and account created!");
        } else {
            Security::setFlash('danger', $res['error'] ?? 'Could not approve registration.');
        }
        header('Location: ?url=adminRegistrations');
        exit;
    }

    public function rejectRegistration(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $remark = trim($_POST['admin_remark'] ?? '');
        if ($id) {
            $this->erpModel->rejectRegistration($id, $_SESSION['user_id'] ?? null, $remark);
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'reject_registration', "Rejected request #{$id}");
            Security::setFlash('warning', 'Registration request rejected.');
        }
        header('Location: ?url=adminRegistrations');
        exit;
    }

    /* ======================== ADMIN ONLINE ASSIGNMENTS ======================== */
    public function adminAssignments(): void
    {
        Middleware::requireAdmin();
        require_once __DIR__ . '/../models/PortalModel.php';
        $pm = new PortalModel();
        $assignments = $pm->getAllAssignmentsAdmin();
        $classes = $this->erpModel->getClasses(true);
        $subjects = $this->erpModel->getSubjects(null, true);
        $selectedAssignmentId = (int)($_GET['submissions_id'] ?? 0);
        $submissions = $selectedAssignmentId ? $pm->getAssignmentSubmissions($selectedAssignmentId) : [];
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/academics/assignments.php';
    }

    public function saveAssignment(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        require_once __DIR__ . '/../models/PortalModel.php';
        $pm = new PortalModel();

        $attachment = trim($_POST['attachment_url'] ?? '');
        if (!empty($_FILES['attachment_file']['name'])) {
            $res = Security::uploadFile($_FILES['attachment_file'], 'uploads/assignments', ['pdf', 'jpg', 'jpeg', 'png', 'webp'], 15728640);
            if ($res['success']) $attachment = $res['path'];
        }

        $pm->createAssignment([
            'class_name' => trim($_POST['class_name'] ?? ''),
            'subject_name' => trim($_POST['subject_name'] ?? ''),
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'attachment_url' => $attachment,
            'due_date' => $_POST['due_date'] ?? null,
            'created_by' => $_SESSION['user_id'] ?? null,
        ]);
        Security::setFlash('success', 'Assignment published to students.');
        header('Location: ?url=adminAssignments');
        exit;
    }

    public function deleteAssignment(): void
    {
        Middleware::requireAdmin();
        require_once __DIR__ . '/../models/PortalModel.php';
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            (new PortalModel())->deleteAssignment($id);
            Security::setFlash('success', 'Assignment deleted.');
        }
        header('Location: ?url=adminAssignments');
        exit;
    }

    public function gradeSubmission(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        require_once __DIR__ . '/../models/PortalModel.php';
        $subId = (int)($_POST['submission_id'] ?? 0);
        $assignId = (int)($_POST['assignment_id'] ?? 0);
        if ($subId) {
            (new PortalModel())->gradeSubmission($subId, trim($_POST['marks'] ?? ''), trim($_POST['admin_remarks'] ?? ''));
            Security::setFlash('success', 'Submission graded.');
        }
        header("Location: ?url=adminAssignments&submissions_id={$assignId}");
        exit;
    }

    /* ======================== ADMIN PARENT COMPLAINTS & HELP REQUESTS ======================== */
    public function adminParentRequests(): void
    {
        Middleware::requireAdmin();
        require_once __DIR__ . '/../models/PortalModel.php';
        $requests = (new PortalModel())->getAllParentRequestsAdmin();
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/crm/parent-requests.php';
    }

    public function replyParentRequest(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();
        require_once __DIR__ . '/../models/PortalModel.php';
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            (new PortalModel())->replyParentRequest($id, $_POST['status'] ?? 'resolved', trim($_POST['admin_reply'] ?? ''));
            Security::setFlash('success', 'Reply sent to parent.');
        }
        header('Location: ?url=adminParentRequests');
        exit;
    }
}
