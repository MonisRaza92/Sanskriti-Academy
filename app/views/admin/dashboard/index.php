<?php
$pageTitle = 'Dashboard Overview';
$pageSubtitle = 'Welcome back! Here is your institute performance summary.';
include __DIR__ . '/../layout/header.php';
?>

<!-- KPI Bento Grid -->
<div class="row g-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Total Students</div>
                <div class="kpi-value"><?= (int)($totalUsers ?? 0) ?></div>
            </div>
            <div class="kpi-icon" style="background: var(--brand-primary-soft); color: var(--brand-primary);">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Fee Collected</div>
                <div class="kpi-value">₹<?= number_format((float)($erpStats['total_collected'] ?? 0), 0) ?></div>
            </div>
            <div class="kpi-icon" style="background: var(--status-success-bg); color: var(--status-success-text);">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Pending / Due Fees</div>
                <div class="kpi-value">₹<?= number_format((float)($erpStats['total_due'] ?? 0), 0) ?></div>
            </div>
            <div class="kpi-icon" style="background: var(--status-warning-bg); color: var(--status-warning-text);">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="kpi-card">
            <div>
                <div class="kpi-label">Active Leads</div>
                <div class="kpi-value"><?= (int)($erpStats['new_enquiries'] ?? 0) ?></div>
            </div>
            <div class="kpi-icon" style="background: var(--status-info-bg); color: var(--status-info-text);">
                <i class="fa-solid fa-headset"></i>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Metrics + Quick Actions -->
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Students</h6>
                <a href="?url=adminUsers" class="btn btn-soft btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Class / Course</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">No students registered yet.</td></tr>
                    <?php else: ?>
                        <?php foreach (array_slice($users, 0, 6) as $u): ?>
                        <tr>
                            <td><strong><?= e($u['name']) ?></strong></td>
                            <td class="small text-muted"><?= e($u['number']) ?><br><?= e($u['email']) ?></td>
                            <td><span class="badge badge-soft-info"><?= e($u['class'] ?: '-') ?></span> <small class="text-muted"><?= e($u['course']) ?></small></td>
                            <td class="small text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h6 class="fw-bold mb-3">Quick Actions</h6>
                <div class="d-grid gap-2">
                    <a href="?url=adminFees" class="btn btn-primary text-start"><i class="fa-solid fa-plus me-2"></i>Create Fee Invoice / Collect</a>
                    <a href="?url=adminEnquiries" class="btn btn-soft text-start"><i class="fa-solid fa-headset me-2"></i>Manage CRM Enquiries</a>
                    <a href="?url=adminBatches" class="btn btn-soft text-start"><i class="fa-solid fa-clipboard-check me-2"></i>Mark Batch Attendance</a>
                    <a href="?url=adminSettings" class="btn btn-soft text-start"><i class="fa-solid fa-sliders me-2"></i>Customize Institute Branding</a>
                </div>
            </div>

            <div class="ui-divider"></div>

            <div class="row text-center g-2">
                <div class="col-4">
                    <div class="card-muted p-2">
                        <div class="fw-bold"><?= (int)($totalCourses ?? 0) ?></div>
                        <div class="text-muted" style="font-size:11px;">Courses</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card-muted p-2">
                        <div class="fw-bold"><?= (int)($totalTests ?? 0) ?></div>
                        <div class="text-muted" style="font-size:11px;">Live Tests</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card-muted p-2">
                        <div class="fw-bold"><?= (int)($totalBlogs ?? 0) ?></div>
                        <div class="text-muted" style="font-size:11px;">Blogs</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
