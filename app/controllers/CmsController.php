<?php
require_once __DIR__ . '/../models/SettingsModel.php';
require_once __DIR__ . '/../models/CmsModel.php';

class CmsController
{
    private $settingsModel;
    private $cmsModel;

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
        $this->cmsModel = new CmsModel();
    }

    /* ======================== SITE SETTINGS ======================== */
    public function adminSettings(): void
    {
        Middleware::requireAdmin();
        $settings = $this->settingsModel->getFlat();
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/cms/settings.php';
    }

    public function saveSettings(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $group = $_POST['setting_group'] ?? 'general';
        $allowedGroups = ['general', 'theme', 'contact', 'social', 'homepage', 'seo', 'payment'];
        if (!in_array($group, $allowedGroups, true)) {
            $group = 'general';
        }

        $inputs = $_POST['settings'] ?? [];
        $clean = [];
        foreach ($inputs as $k => $v) {
            if (preg_match('/^[a-z0-9_]+$/i', $k)) {
                $clean[$k] = trim((string)$v);
            }
        }

        // Handle checkbox toggles if in group
        if ($group === 'contact' && !isset($clean['whatsapp_enabled'])) {
            $clean['whatsapp_enabled'] = '0';
        }
        if ($group === 'seo' && !isset($clean['maintenance_mode'])) {
            $clean['maintenance_mode'] = '0';
        }
        if ($group === 'payment') {
            foreach (['pg_razorpay_enabled', 'pg_cashfree_enabled', 'pg_phonepe_enabled', 'pg_paytm_enabled'] as $pgKey) {
                if (!isset($clean[$pgKey])) {
                    $clean[$pgKey] = '0';
                }
            }
        }

        // Handle remove logo checkboxes
        foreach (['header_logo', 'footer_logo', 'favicon'] as $rmField) {
            if (!empty($_POST['remove_' . $rmField])) {
                $clean[$rmField] = '';
            }
        }

        // Handle branding file uploads (header_logo, footer_logo, favicon, hero_image, about_image)
        $imageFields = ['header_logo', 'footer_logo', 'favicon', 'hero_image', 'about_image'];
        foreach ($imageFields as $field) {
            if (!empty($_FILES[$field]['name'])) {
                $res = Security::uploadFile($_FILES[$field], 'uploads/branding', ['jpg', 'jpeg', 'png', 'webp', 'ico', 'svg'], 3145728);
                if ($res['success']) {
                    $clean[$field] = $res['path'];
                } else {
                    Security::setFlash('danger', "Upload failed for {$field}: " . $res['error']);
                    header('Location: ?url=adminSettings');
                    exit;
                }
            }
        }

        if (!empty($clean)) {
            $this->settingsModel->upsertMany($clean, $group);
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'update_settings', "Updated {$group} settings");
        }

        Security::setFlash('success', 'Institute settings saved successfully.');
        header('Location: ?url=adminSettings');
        exit;
    }

    /* ======================== TEACHERS ======================== */
    public function adminTeachers(): void
    {
        Middleware::requireAdmin();
        $teachers = $this->cmsModel->getTeachers(false);
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/cms/teachers.php';
    }

    public function saveTeacher(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $existing = $id ? $this->cmsModel->getTeacherById($id) : null;
        $photo = $existing['photo'] ?? 'assets/images/Icons/user.webp';

        if (!empty($_FILES['photo']['name'])) {
            $res = Security::uploadFile($_FILES['photo'], 'uploads/teachers', ['jpg', 'jpeg', 'png', 'webp'], 3145728);
            if ($res['success']) {
                $photo = $res['path'];
            } else {
                Security::setFlash('danger', 'Photo upload failed: ' . $res['error']);
                header('Location: ?url=adminTeachers');
                exit;
            }
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'designation' => trim($_POST['designation'] ?? ''),
            'qualification' => trim($_POST['qualification'] ?? ''),
            'experience' => trim($_POST['experience'] ?? ''),
            'subject' => trim($_POST['subject'] ?? ''),
            'bio' => trim($_POST['bio'] ?? ''),
            'photo' => $photo,
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        $this->cmsModel->saveTeacher($data, $id);
        $this->cmsModel->logAction($_SESSION['user_id'] ?? null, $id ? 'update_teacher' : 'add_teacher', $data['name']);
        Security::setFlash('success', $id ? 'Teacher updated successfully.' : 'Teacher added successfully.');
        header('Location: ?url=adminTeachers');
        exit;
    }

    public function deleteTeacher(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf($_POST['csrf_token'] ?? ($_GET['csrf_token'] ?? ''));
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id) {
            $this->cmsModel->deleteTeacher($id);
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'delete_teacher', "Deleted teacher ID {$id}");
            Security::setFlash('success', 'Teacher deleted.');
        }
        header('Location: ?url=adminTeachers');
        exit;
    }

    /* ======================== FAQS ======================== */
    public function adminFaqs(): void
    {
        Middleware::requireAdmin();
        $faqs = $this->cmsModel->getFaqs(false);
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/cms/faqs.php';
    }

    public function saveFaq(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $data = [
            'question' => trim($_POST['question'] ?? ''),
            'answer' => trim($_POST['answer'] ?? ''),
            'category' => trim($_POST['category'] ?? 'General'),
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        $this->cmsModel->saveFaq($data, $id);
        $this->cmsModel->logAction($_SESSION['user_id'] ?? null, $id ? 'update_faq' : 'add_faq', $data['question']);
        Security::setFlash('success', $id ? 'FAQ updated.' : 'FAQ added.');
        header('Location: ?url=adminFaqs');
        exit;
    }

    public function deleteFaq(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf($_POST['csrf_token'] ?? ($_GET['csrf_token'] ?? ''));
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id) {
            $this->cmsModel->deleteFaq($id);
            $this->cmsModel->logAction($_SESSION['user_id'] ?? null, 'delete_faq', "Deleted FAQ ID {$id}");
            Security::setFlash('success', 'FAQ deleted.');
        }
        header('Location: ?url=adminFaqs');
        exit;
    }

    /* ======================== TOPPERS ======================== */
    public function adminToppers(): void
    {
        Middleware::requireAdmin();
        $toppers = $this->cmsModel->getToppers(false);
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/cms/toppers.php';
    }

    public function saveTopper(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $existing = $id ? $this->cmsModel->getTopperById($id) : null;
        $photo = $existing['photo'] ?? 'assets/images/Icons/user.webp';

        if (!empty($_FILES['photo']['name'])) {
            $res = Security::uploadFile($_FILES['photo'], 'uploads/toppers', ['jpg', 'jpeg', 'png', 'webp'], 3145728);
            if ($res['success']) {
                $photo = $res['path'];
            } else {
                Security::setFlash('danger', 'Photo upload failed: ' . $res['error']);
                header('Location: ?url=adminToppers');
                exit;
            }
        }

        $data = [
            'student_name' => trim($_POST['student_name'] ?? ''),
            'class_name' => trim($_POST['class_name'] ?? ''),
            'score' => trim($_POST['score'] ?? ''),
            'subject' => trim($_POST['subject'] ?? ''),
            'exam_year' => trim($_POST['exam_year'] ?? date('Y')),
            'photo' => $photo,
            'quote' => trim($_POST['quote'] ?? ''),
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        $this->cmsModel->saveTopper($data, $id);
        $this->cmsModel->logAction($_SESSION['user_id'] ?? null, $id ? 'update_topper' : 'add_topper', $data['student_name']);
        Security::setFlash('success', $id ? 'Topper updated.' : 'Topper added.');
        header('Location: ?url=adminToppers');
        exit;
    }

    public function deleteTopper(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf($_POST['csrf_token'] ?? ($_GET['csrf_token'] ?? ''));
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id) {
            $this->cmsModel->deleteTopper($id);
            Security::setFlash('success', 'Topper deleted.');
        }
        header('Location: ?url=adminToppers');
        exit;
    }

    /* ======================== NOTICES ======================== */
    public function adminNotices(): void
    {
        Middleware::requireAdmin();
        $notices = $this->cmsModel->getNotices(false);
        $flash = Security::getFlash();
        include __DIR__ . '/../views/admin/cms/notices.php';
    }

    public function saveNotice(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf();

        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'link' => trim($_POST['link'] ?? ''),
            'audience' => $_POST['audience'] ?? 'all',
            'is_pinned' => isset($_POST['is_pinned']) ? 1 : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'expires_at' => trim($_POST['expires_at'] ?? ''),
        ];

        $this->cmsModel->saveNotice($data, $id);
        $this->cmsModel->logAction($_SESSION['user_id'] ?? null, $id ? 'update_notice' : 'add_notice', $data['title']);
        Security::setFlash('success', $id ? 'Notice updated.' : 'Notice published.');
        header('Location: ?url=adminNotices');
        exit;
    }

    public function deleteNotice(): void
    {
        Middleware::requireAdmin();
        Security::verifyCsrf($_POST['csrf_token'] ?? ($_GET['csrf_token'] ?? ''));
        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id) {
            $this->cmsModel->deleteNotice($id);
            Security::setFlash('success', 'Notice deleted.');
        }
        header('Location: ?url=adminNotices');
        exit;
    }

    /* ======================== AUDIT LOGS ======================== */
    public function adminAuditLogs(): void
    {
        Middleware::requireAdmin();
        $logs = $this->cmsModel->getAuditLogs(150);
        include __DIR__ . '/../views/admin/system/audit-logs.php';
    }
}
