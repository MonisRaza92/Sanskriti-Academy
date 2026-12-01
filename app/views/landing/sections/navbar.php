<?php
$headerLogo = setting('header_logo', '');
$instName   = setting('institute_name', 'Sanskriti Academy');
?>
<nav class="landing-navbar">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <a href="?url=" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
                <?php if (!empty($headerLogo)): ?>
                    <img src="<?= e($headerLogo) ?>" alt="<?= e($instName) ?>" class="landing-img-lg" style="height:36px;object-fit:contain;">
                <?php else: ?>
                    <span class="landing-brand-text"><?= e($instName) ?></span>
                <?php endif; ?>
            </a>

            <div class="d-none d-lg-flex align-items-center gap-1">
                <a href="?url=" class="landing-nav-link">Home</a>
                <?php if (!empty($landingClasses)): ?><a href="#classes" class="landing-nav-link">Classes & Batches</a><?php endif; ?>
                <a href="?url=courses" class="landing-nav-link">Courses</a>
                <a href="?url=notes" class="landing-nav-link">Notes</a>
                <?php if (!empty($landingTeachers)): ?><a href="#teachers" class="landing-nav-link">Teachers</a><?php endif; ?>
                <?php if (!empty($landingFaqs)): ?><a href="#FAQ" class="landing-nav-link">FAQs</a><?php endif; ?>
                <a href="#enquiry" class="landing-nav-link">Contact</a>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <div class="d-none d-lg-flex align-items-center gap-2">
                    <?php if (!empty($_SESSION['user_id'])):
                        $role = $_SESSION['role'] ?? 'user';
                        $dashUrl = $role === 'admin' ? '?url=admin' : ($role === 'parent' ? '?url=parent' : '?url=student');
                    ?>
                        <a href="<?= $dashUrl ?>" class="btn btn-primary"><i class="fa-solid fa-user"></i>My Portal</a>
                    <?php else: ?>
                        <a href="?url=login" class="btn btn-soft">Login</a>
                        <a href="?url=signup" class="btn btn-primary">Admission Enquiry</a>
                    <?php endif; ?>
                </div>

                <button class="landing-menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#landingMobileOffcanvas" aria-controls="landingMobileOffcanvas" aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end landing-offcanvas d-lg-none" tabindex="-1" id="landingMobileOffcanvas" aria-labelledby="landingMobileOffcanvasLabel">
    <div class="offcanvas-header">
        <span class="landing-brand-text" id="landingMobileOffcanvasLabel"><?= e($instName) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between gap-3">
        <div class="d-flex flex-column gap-1">
            <a href="?url=" class="landing-nav-link">Home</a>
            <?php if (!empty($landingClasses)): ?><a href="#classes" class="landing-nav-link" data-bs-dismiss="offcanvas">Classes & Batches</a><?php endif; ?>
            <a href="?url=courses" class="landing-nav-link">Courses</a>
            <a href="?url=notes" class="landing-nav-link">Notes</a>
            <?php if (!empty($landingTeachers)): ?><a href="#teachers" class="landing-nav-link" data-bs-dismiss="offcanvas">Teachers</a><?php endif; ?>
            <?php if (!empty($landingFaqs)): ?><a href="#FAQ" class="landing-nav-link" data-bs-dismiss="offcanvas">FAQs</a><?php endif; ?>
            <a href="#enquiry" class="landing-nav-link" data-bs-dismiss="offcanvas">Contact</a>
        </div>

        <div class="d-grid gap-2 pt-3" style="border-top:1px solid var(--divider-color);">
            <?php if (!empty($_SESSION['user_id'])):
                $role = $_SESSION['role'] ?? 'user';
                $dashUrl = $role === 'admin' ? '?url=admin' : ($role === 'parent' ? '?url=parent' : '?url=student');
            ?>
                <a href="<?= $dashUrl ?>" class="btn btn-primary w-100"><i class="fa-solid fa-user"></i>My Portal</a>
            <?php else: ?>
                <a href="?url=login" class="btn btn-soft w-100">Login</a>
                <a href="?url=signup" class="btn btn-primary w-100">Admission Enquiry</a>
            <?php endif; ?>
        </div>
    </div>
</div>
