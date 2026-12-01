<?php
$headerLogo = setting('header_logo', '');
$instName   = setting('institute_name', 'Sanskriti Academy');
?>
<nav class="landing-navbar">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        <a href="?url=" class="d-flex align-items-center gap-2 text-decoration-none">
            <?php if (!empty($headerLogo)): ?>
                <img src="<?= e($headerLogo) ?>" alt="<?= e($instName) ?>" style="height:40px;border-radius:10px;object-fit:contain;">
            <?php else: ?>
                <span style="color:var(--brand-secondary);font-size:1.15rem;letter-spacing:-0.01em;"><?= e($instName) ?></span>
            <?php endif; ?>
        </a>

        <div class="d-none d-lg-flex align-items-center gap-1">
            <a href="?url=" class="landing-nav-link">Home</a>
            <a href="#classes" class="landing-nav-link">Classes & Batches</a>
            <a href="?url=courses" class="landing-nav-link">Courses</a>
            <a href="?url=notes" class="landing-nav-link">Notes</a>
            <a href="#teachers" class="landing-nav-link">Teachers</a>
            <a href="#FAQ" class="landing-nav-link">FAQs</a>
            <a href="#enquiry" class="landing-nav-link">Contact</a>
        </div>

        <div class="d-flex align-items-center gap-2">
            <?php if (!empty($_SESSION['user_id'])):
                $role = $_SESSION['role'] ?? 'user';
                $dashUrl = $role === 'admin' ? '?url=admin' : ($role === 'parent' ? '?url=parent' : '?url=student');
            ?>
                <a href="<?= $dashUrl ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-user me-1"></i>My Portal</a>
            <?php else: ?>
                <a href="?url=login" class="btn btn-soft btn-sm">Login</a>
                <a href="?url=signup" class="btn btn-primary btn-sm">Admission Enquiry</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
