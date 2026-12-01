<?php
if (setting('maintenance_mode', '0') === '1' && ($_SESSION['role'] ?? '') !== 'admin'): ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <title>Maintenance — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern d-flex align-items-center justify-content-center" style="min-height:100vh;background:var(--surface-bg);">
    <div class="card p-5 text-center" style="max-width:500px;">
        <i class="fa-solid fa-screwdriver-wrench fa-3x mb-3" style="color:var(--brand-primary);"></i>
        <h3 class="mb-2"><?= e(setting('institute_name', 'Sanskriti Academy')) ?></h3>
        <p class="text-muted">We are currently performing scheduled maintenance. Please check back shortly.</p>
        <a href="?url=login" class="btn btn-soft btn-sm mt-2">Admin Login</a>
    </div>
</body>
</html>
<?php exit; endif;

require_once __DIR__ . '/../../models/CmsModel.php';
require_once __DIR__ . '/../../models/ErpModel.php';
$cmsModel = new CmsModel();
$erpModel = new ErpModel();

$activeNotices   = $cmsModel->getNotices(true);
$landingTeachers = $cmsModel->getTeachers(true);
$landingFaqs     = $cmsModel->getFaqs(true);
$landingToppers  = $cmsModel->getToppers(true);
$landingClasses  = $erpModel->getClasses(true);
$landingSubjects = $erpModel->getSubjects(null, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../partials/header-links.php'; ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&display=swap">
    <link rel="stylesheet" href="css/design-system.css?v=<?= @filemtime(__DIR__ . '/../../../public/css/design-system.css') ?: 1 ?>" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css?v=<?= @filemtime(__DIR__ . '/../../../public/css/landing.css') ?: 1 ?>" type="text/css" media="all" />
    <title><?= e(setting('institute_name', 'Sanskriti Academy')) ?> — <?= e(setting('institute_tagline', "Delhi's Best Coaching Academy")) ?></title>
</head>
<body class="ui-modern landing-page">

    <?php if (!empty($activeNotices)): ?>
    <div class="landing-notice-bar">
        <i class="fa-solid fa-bullhorn me-2"></i>
        <?php foreach ($activeNotices as $i => $nt): ?>
            <?php if ($i > 0) echo ' &nbsp;•&nbsp; '; ?>
            <?php if (!empty($nt['link'])): ?>
                <a href="<?= e($nt['link']) ?>" style="color:var(--brand-primary);"><?= e($nt['title']) ?></a>
            <?php else: ?>
                <?= e($nt['title']) ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php include __DIR__ . '/sections/navbar.php'; ?>
    <?php include __DIR__ . '/sections/hero.php'; ?>
    <?php include __DIR__ . '/sections/classes-batches.php'; ?>
    <?php include __DIR__ . '/sections/why-choose-us.php'; ?>
    <?php include __DIR__ . '/sections/about.php'; ?>
    <?php include __DIR__ . '/sections/courses.php'; ?>
    <?php include __DIR__ . '/sections/toppers.php'; ?>
    <?php include __DIR__ . '/sections/teachers.php'; ?>
    <?php include __DIR__ . '/sections/faq.php'; ?>
    <?php include __DIR__ . '/sections/enquiry-footer.php'; ?>

    <?php include __DIR__ . '/../partials/footer-links.php'; ?>
</body>
</html>
