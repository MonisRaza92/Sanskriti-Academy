<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Portal — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
    <link rel="shortcut icon" href="<?= e(setting('favicon', 'assets/images/fav-icon.png')) ?>" type="image/x-icon">
    <link rel="stylesheet" href="css/bootstrap.css" type="text/css" media="all" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&display=swap">
    <style>:root{--institute-primary:<?= e(setting('primary_color', '#e11d48')) ?>;--institute-secondary:<?= e(setting('secondary_color', '#0f172a')) ?>;}</style>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/admin-dashboard.css" type="text/css" media="all" />
</head>
<body class="ui-modern">
<div class="container py-4">
    <div class="admin-topbar mb-3">
        <div class="d-flex align-items-center gap-3">
            <?php if (setting('header_logo', '') !== ''): ?>
                <img src="<?= e(setting('header_logo')) ?>" style="height:38px;border-radius:8px;">
            <?php endif; ?>
            <div>
                <h5 class="mb-0">Parent Portal — <?= e($parent['name'] ?? 'Parent') ?></h5>
                <small class="text-muted">Monitor your children's classes, attendance, tests, assignments, fees, and submit requests.</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="?url=" class="btn btn-soft btn-sm">Website</a>
            <a href="?url=logout" class="btn btn-soft-danger btn-sm"><i class="fa-solid fa-right-from-bracket me-1"></i>Logout</a>
        </div>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= e($flash['type']) ?> mb-3"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php if (!empty($notices)): ?>
    <div class="card p-3 mb-3" style="background: var(--brand-primary-soft);">
        <div class="small" style="color: var(--brand-primary);">
            <i class="fa-solid fa-bullhorn me-2"></i>
            <?php foreach ($notices as $idx => $nt): ?>
                <?php if ($idx > 0) echo ' &nbsp;•&nbsp; '; ?>
                <span><?= e($nt['title']) ?><?= !empty($nt['description']) ? ' — ' . e($nt['description']) : '' ?></span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Multi-Child Switcher -->
    <div class="card p-3 mb-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="small text-muted me-2"><i class="fa-solid fa-children me-1"></i> Select Child:</span>
            <?php if (empty($children)): ?>
                <span class="text-muted small">No children linked to this parent account yet. Contact admin.</span>
            <?php endif; ?>
            <?php foreach ($children as $ch): ?>
                <a href="?url=parent&child_id=<?= (int)$ch['id'] ?>" class="btn btn-sm <?= (int)$ch['id'] === $selectedChildId ? 'btn-primary' : 'btn-soft' ?>">
                    <?= e($ch['name']) ?> (<?= e($ch['class'] ?: 'Student') ?>)
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($selectedChild):
        $totalClasses = 0; $presentClasses = 0;
        foreach ($attendanceSummary as $as) { $totalClasses += (int)$as['total_classes']; $presentClasses += (int)$as['present_count']; }
        $attPct = $totalClasses > 0 ? round(($presentClasses / $totalClasses) * 100) : 100;
        $dueTotal = 0;
        foreach ($invoices as $iv) { if ($iv['status'] !== 'paid') $dueTotal += (float)$iv['due_amount']; }
    ?>
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="kpi-card"><div><div class="kpi-label">Child Username</div><div class="kpi-value" style="font-size:1.1rem;"><?= e($selectedChild['username'] ?: '-') ?></div></div><div class="kpi-icon" style="background:var(--brand-primary-soft);color:var(--brand-primary);"><i class="fa-solid fa-id-badge"></i></div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div><div class="kpi-label">Attendance</div><div class="kpi-value"><?= $attPct ?>%</div></div><div class="kpi-icon" style="background:var(--status-success-bg);color:var(--status-success-text);"><i class="fa-solid fa-calendar-check"></i></div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div><div class="kpi-label">Tests / Assignments</div><div class="kpi-value"><?= count($testResults) ?> / <?= count($assignments ?? []) ?></div></div><div class="kpi-icon" style="background:var(--status-info-bg);color:var(--status-info-text);"><i class="fa-solid fa-chart-line"></i></div></div></div>
        <div class="col-6 col-md-3"><div class="kpi-card"><div><div class="kpi-label">Pending Fees</div><div class="kpi-value" style="color:var(--status-danger-text);">₹<?= number_format($dueTotal, 0) ?></div></div><div class="kpi-icon" style="background:var(--status-warning-bg);color:var(--status-warning-text);"><i class="fa-solid fa-indian-rupee-sign"></i></div></div></div>
    </div>

    <div class="card p-4">
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pt-overview" type="button">Batches & Attendance</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#pt-academics" type="button">Tests & Assignments</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#pt-fees" type="button">Fees & Receipts</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#pt-requests" type="button">Complaints & Help (<?= count($parentRequests ?? []) ?>)</button></li>
        </ul>

        <div class="tab-content">
            <!-- Batches & Attendance -->
            <div class="tab-pane fade show active" id="pt-overview">
                <div class="row g-3">
                    <div class="col-lg-6">
                        <h6 class="mb-3">Enrolled Subject Batches & Timings</h6>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>Batch</th><th>Subject</th><th>Timing</th></tr></thead>
                                <tbody>
                                <?php if (empty($batches)): ?><tr><td colspan="3" class="text-muted small">No batches assigned.</td></tr><?php endif; ?>
                                <?php foreach ($batches as $b): ?>
                                    <tr><td><?= e($b['batch_name']) ?></td><td><span class="badge badge-soft-info"><?= e($b['subject_name'] ?: $b['subject']) ?></span></td><td class="small"><?= e($b['timing']) ?></td></tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h6 class="mb-3">Recent Attendance</h6>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>Date</th><th>Batch</th><th>Status</th></tr></thead>
                                <tbody>
                                <?php if (empty($attendanceLogs)): ?><tr><td colspan="3" class="text-muted small">No attendance records yet.</td></tr><?php endif; ?>
                                <?php foreach (array_slice($attendanceLogs, 0, 10) as $al): ?>
                                    <tr><td class="small"><?= e($al['attendance_date']) ?></td><td class="small"><?= e($al['batch_name']) ?></td><td><span class="badge <?= $al['status'] === 'present' ? 'badge-soft-success' : 'badge-soft-danger' ?>"><?= strtoupper($al['status']) ?></span></td></tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tests & Assignments -->
            <div class="tab-pane fade" id="pt-academics">
                <div class="row g-3">
                    <div class="col-lg-6">
                        <h6 class="mb-3">Test Marks & Progress</h6>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>Test</th><th>Subject</th><th>Score</th><th>%</th></tr></thead>
                                <tbody>
                                <?php if (empty($testResults)): ?><tr><td colspan="4" class="text-muted small">No tests attempted yet.</td></tr><?php endif; ?>
                                <?php foreach ($testResults as $tr): $pct = round(($tr['total_correct'] / max(1, $tr['total_questions'])) * 100, 1); ?>
                                    <tr><td class="small"><?= e($tr['test_name']) ?></td><td class="small"><?= e($tr['subject']) ?></td><td><?= (int)$tr['total_correct'] ?>/<?= (int)$tr['total_questions'] ?></td><td><span class="badge badge-soft-info"><?= $pct ?>%</span></td></tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h6 class="mb-3">Assignments Status</h6>
                        <?php if (empty($assignments)): ?><p class="text-muted small">No assignments yet.</p><?php endif; ?>
                        <?php foreach (($assignments ?? []) as $asg): $sub = $asg['submission'] ?? null; ?>
                            <div class="card-muted p-3 mb-2 d-flex justify-content-between align-items-center">
                                <div class="small">
                                    <div><?= e($asg['title']) ?></div>
                                    <span class="text-muted"><?= e($asg['subject_name']) ?> • Due: <?= e($asg['due_date'] ?: '-') ?></span>
                                </div>
                                <span class="badge <?= $sub ? 'badge-soft-success' : 'badge-soft-warning' ?>">
                                    <?= $sub ? ('Submitted' . (!empty($sub['marks']) ? ' (' . e($sub['marks']) . ')' : '')) : 'Pending' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Fees & Receipts -->
            <div class="tab-pane fade" id="pt-fees">
                <div class="row g-3">
                    <div class="col-lg-7">
                        <h6 class="mb-3">Fee Invoices</h6>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>Invoice</th><th>Due</th><th>Due Date</th><th>Status</th></tr></thead>
                                <tbody>
                                <?php if (empty($invoices)): ?><tr><td colspan="4" class="text-muted small">No invoices yet.</td></tr><?php endif; ?>
                                <?php foreach ($invoices as $iv): ?>
                                    <tr><td class="small"><?= e($iv['invoice_no']) ?><br><?= e($iv['title']) ?></td><td class="text-danger">₹<?= number_format((float)$iv['due_amount'], 0) ?></td><td class="small"><?= e($iv['due_date']) ?></td><td><span class="badge <?= $iv['status'] === 'paid' ? 'badge-soft-success' : 'badge-soft-warning' ?>"><?= strtoupper($iv['status']) ?></span></td></tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <h6 class="mb-3">Payment Receipts</h6>
                        <?php if (empty($transactions)): ?><p class="text-muted small">No payments yet.</p><?php endif; ?>
                        <?php foreach (($transactions ?? []) as $tx): ?>
                            <div class="card-muted p-3 mb-2 d-flex justify-content-between align-items-center small">
                                <div><div><?= e($tx['receipt_no']) ?></div><span class="text-muted"><?= e($tx['paid_at']) ?></span></div>
                                <span class="badge badge-soft-success">₹<?= number_format((float)$tx['amount'], 0) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Complaints & Help Requests -->
            <div class="tab-pane fade" id="pt-requests">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="card-muted p-4">
                            <h6 class="mb-3">Submit Complaint / Help Request</h6>
                            <form action="?url=submitParentRequest" method="POST" class="row g-2">
                                <?= Security::csrfField() ?>
                                <div class="col-12">
                                    <label class="form-label small">Child (Optional)</label>
                                    <select name="child_id" class="form-select">
                                        <option value="">General / All Children</option>
                                        <?php foreach ($children as $ch): ?><option value="<?= (int)$ch['id'] ?>" <?= (int)$ch['id'] === $selectedChildId ? 'selected' : '' ?>><?= e($ch['name']) ?></option><?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small">Request Type</label>
                                    <select name="request_type" class="form-select">
                                        <option value="help">Help Request</option>
                                        <option value="complaint">Complaint</option>
                                        <option value="feedback">Feedback</option>
                                    </select>
                                </div>
                                <div class="col-12"><input type="text" name="subject" class="form-control" placeholder="Subject *" required></div>
                                <div class="col-12"><textarea name="message" class="form-control" rows="3" placeholder="Describe your concern or request..." required></textarea></div>
                                <div class="col-12"><button type="submit" class="btn btn-primary w-100">Send to Admin</button></div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <h6 class="mb-3">My Submitted Requests & Admin Replies</h6>
                        <?php if (empty($parentRequests)): ?><p class="text-muted small">No complaints or help requests submitted yet.</p><?php endif; ?>
                        <?php foreach (($parentRequests ?? []) as $pr): ?>
                            <div class="card-muted p-3 mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <span class="badge badge-soft-muted me-1"><?= strtoupper($pr['request_type']) ?></span>
                                        <span class="small"><?= e($pr['subject']) ?></span>
                                    </div>
                                    <span class="badge <?= $pr['status'] === 'resolved' ? 'badge-soft-success' : 'badge-soft-warning' ?>"><?= strtoupper($pr['status']) ?></span>
                                </div>
                                <p class="small text-muted mb-1"><?= e($pr['message']) ?></p>
                                <?php if (!empty($pr['admin_reply'])): ?>
                                    <div class="small text-success">Admin Reply: <?= e($pr['admin_reply']) ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../partials/footer-links.php'; ?>
</body>
</html>
