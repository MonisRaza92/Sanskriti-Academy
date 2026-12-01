<header class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-soft btn-sm d-lg-none" onclick="toggleAdminSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div>
            <h5 class="fw-bold mb-0"><?= e($pageTitle ?? 'Dashboard') ?></h5>
            <?php if (!empty($pageSubtitle)): ?>
                <small class="text-muted"><?= e($pageSubtitle) ?></small>
            <?php endif; ?>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="?url=" target="_blank" class="btn btn-soft btn-sm d-none sm-inline-flex d-md-inline-flex align-items-center gap-1">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Site
        </a>
        <div class="admin-topbar-user ps-2" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#adminProfileModal" title="Edit Admin Profile">
            <img src="<?= e($_SESSION['user']['profile_image'] ?? 'assets/images/Icons/user.webp') ?>" alt="Admin">
            <div class="d-none d-md-block lh-sm">
                <div class="small"><?= e($_SESSION['user']['name'] ?? 'Admin') ?> <i class="fa-solid fa-pen ms-1 text-muted" style="font-size:10px;"></i></div>
                <div class="text-muted" style="font-size: 11px;"><?= e($_SESSION['user']['email'] ?? '') ?></div>
            </div>
        </div>
    </div>
</header>
