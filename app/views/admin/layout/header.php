<?php Middleware::requireAdmin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin Dashboard') ?> — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
    <link rel="shortcut icon" href="<?= e(setting('favicon', 'assets/images/fav-icon.png')) ?>" type="image/x-icon">
    <link rel="stylesheet" href="css/bootstrap.css" type="text/css" media="all" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <style>
        :root {
            --institute-primary: <?= e(setting('primary_color', '#e11d48')) ?>;
            --institute-secondary: <?= e(setting('secondary_color', '#0f172a')) ?>;
        }
    </style>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/admin-dashboard.css" type="text/css" media="all" />
</head>
<body class="ui-modern">
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleAdminSidebar()"></div>
<div class="admin-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="admin-main">
        <?php include __DIR__ . '/topbar.php'; ?>
        <?php $flash = $flash ?? Security::getFlash(); ?>
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show mb-0" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
