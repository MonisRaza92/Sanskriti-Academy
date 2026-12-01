<?php $currentPage = $_GET['url'] ?? 'admin'; ?>
<aside class="admin-sidebar-modern" id="adminSidebar">
    <div class="sidebar-brand">
        <a href="?url=admin" class="d-flex align-items-center gap-2 text-decoration-none">
            <?php if (setting('header_logo', '') !== ''): ?>
                <img src="<?= e(setting('header_logo')) ?>" alt="<?= e(setting('institute_name', 'Sanskriti Academy')) ?>">
            <?php else: ?>
                <span style="color: var(--brand-secondary); font-size: 1.05rem;"><?= e(setting('institute_name', 'Sanskriti Academy')) ?></span>
            <?php endif; ?>
        </a>
    </div>

    <ul class="sidebar-nav">
        <li class="<?= $currentPage === 'admin' ? 'active-li' : '' ?>">
            <a href="?url=admin"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        </li>

        <div class="sidebar-section-label">Admissions & ERP</div>
        <li class="<?= $currentPage === 'adminEnquiries' ? 'active-li' : '' ?>">
            <a href="?url=adminEnquiries"><i class="fa-solid fa-headset"></i> Enquiries & Admissions</a>
        </li>
        <li class="<?= $currentPage === 'adminClasses' ? 'active-li' : '' ?>">
            <a href="?url=adminClasses"><i class="fa-solid fa-layer-group"></i> Classes & Subjects</a>
        </li>
        <li class="<?= $currentPage === 'adminBatches' ? 'active-li' : '' ?>">
            <a href="?url=adminBatches"><i class="fa-solid fa-chalkboard-user"></i> Batches & Attendance</a>
        </li>
        <li class="<?= $currentPage === 'adminUsers' ? 'active-li' : '' ?>">
            <a href="?url=adminUsers"><i class="fa-solid fa-user-graduate"></i> Students</a>
        </li>
        <li class="<?= $currentPage === 'adminParents' ? 'active-li' : '' ?>">
            <a href="?url=adminParents"><i class="fa-solid fa-user-group"></i> Parents</a>
        </li>
        <li class="<?= $currentPage === 'adminParentRequests' ? 'active-li' : '' ?>">
            <a href="?url=adminParentRequests"><i class="fa-solid fa-comments"></i> Parent Requests</a>
        </li>
        <li class="<?= $currentPage === 'adminFees' ? 'active-li' : '' ?>">
            <a href="?url=adminFees"><i class="fa-solid fa-indian-rupee-sign"></i> Fees & Reminders</a>
        </li>

        <div class="sidebar-section-label">Learning Hub</div>
        <li class="<?= $currentPage === 'adminCourses' ? 'active-li' : '' ?>">
            <a href="?url=adminCourses"><i class="fa-solid fa-book-open"></i> Courses</a>
        </li>
        <li class="<?= $currentPage === 'adminNotes' ? 'active-li' : '' ?>">
            <a href="?url=adminNotes"><i class="fa-solid fa-file-lines"></i> Notes</a>
        </li>
        <li class="<?= in_array($currentPage, ['adminTests', 'adminTestForm', 'adminResults', 'adminResultsByTest'], true) ? 'active-li' : '' ?>">
            <a href="?url=adminTests"><i class="fa-solid fa-clipboard-question"></i> Tests & Results</a>
        </li>
        <li class="<?= $currentPage === 'adminAssignments' ? 'active-li' : '' ?>">
            <a href="?url=adminAssignments"><i class="fa-solid fa-list-check"></i> Assignments</a>
        </li>

        <div class="sidebar-section-label">Website & Settings</div>
        <li class="<?= $currentPage === 'adminTeachers' ? 'active-li' : '' ?>">
            <a href="?url=adminTeachers"><i class="fa-solid fa-user-tie"></i> Teachers & FAQs</a>
        </li>
        <li class="<?= in_array($currentPage, ['adminNotices', 'adminToppers', 'adminBlogs', 'adminEvents'], true) ? 'active-li' : '' ?>">
            <a href="?url=adminNotices"><i class="fa-solid fa-bullhorn"></i> Notices & Content</a>
        </li>
        <li class="<?= $currentPage === 'adminSettings' ? 'active-li' : '' ?>">
            <a href="?url=adminSettings"><i class="fa-solid fa-sliders"></i> Institute Settings</a>
        </li>
        <li class="<?= $currentPage === 'adminAuditLogs' ? 'active-li' : '' ?>">
            <a href="?url=adminAuditLogs"><i class="fa-solid fa-shield-halved"></i> Audit Logs</a>
        </li>
        <li class="mt-2">
            <a href="?url=logout" style="color: var(--status-danger-text);"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </li>
    </ul>
</aside>
