<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Portal — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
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
    <!-- Top Header -->
    <div class="admin-topbar mb-3">
        <div class="d-flex align-items-center gap-3">
            <?php if (setting('header_logo', '') !== ''): ?>
                <img src="<?= e(setting('header_logo')) ?>" style="height:38px;border-radius:8px;">
            <?php endif; ?>
            <div>
                <h5 class="mb-0">Welcome, <?= e($student['name'] ?? 'Student') ?></h5>
                <small class="text-muted">Username: <?= e($student['username'] ?? '-') ?> • Class: <?= e($student['class'] ?: 'All') ?></small>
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

    <?php
    $totalClasses = 0; $presentClasses = 0;
    foreach ($attendanceSummary as $as) { $totalClasses += (int)$as['total_classes']; $presentClasses += (int)$as['present_count']; }
    $attPct = $totalClasses > 0 ? round(($presentClasses / $totalClasses) * 100) : 100;
    $dueTotal = 0;
    foreach ($invoices as $iv) { if ($iv['status'] !== 'paid') $dueTotal += (float)$iv['due_amount']; }
    ?>

    <!-- KPI Row -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3"><div class="kpi-card"><div><div class="kpi-label">Enrolled Batches</div><div class="kpi-value"><?= count($batches) ?></div></div><div class="kpi-icon" style="background:var(--brand-primary-soft);color:var(--brand-primary);"><i class="fa-solid fa-chalkboard"></i></div></div></div>
        <div class="col-6 col-lg-3"><div class="kpi-card"><div><div class="kpi-label">Attendance</div><div class="kpi-value"><?= $attPct ?>%</div></div><div class="kpi-icon" style="background:var(--status-success-bg);color:var(--status-success-text);"><i class="fa-solid fa-calendar-check"></i></div></div></div>
        <div class="col-6 col-lg-3"><div class="kpi-card"><div><div class="kpi-label">Live Tests / Tasks</div><div class="kpi-value"><?= count($liveTests ?? []) ?> / <?= count($assignments ?? []) ?></div></div><div class="kpi-icon" style="background:var(--status-info-bg);color:var(--status-info-text);"><i class="fa-solid fa-clipboard-list"></i></div></div></div>
        <div class="col-6 col-lg-3"><div class="kpi-card"><div><div class="kpi-label">Pending Fee</div><div class="kpi-value">₹<?= number_format($dueTotal, 0) ?></div></div><div class="kpi-icon" style="background:var(--status-warning-bg);color:var(--status-warning-text);"><i class="fa-solid fa-indian-rupee-sign"></i></div></div></div>
    </div>

    <!-- Portal Tabs -->
    <div class="card p-4">
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#st-tests" type="button">Tests (<?= count($liveTests ?? []) ?>)</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#st-assign" type="button">Assignments (<?= count($assignments ?? []) ?>)</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#st-batches" type="button">Timetable & Batches</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#st-materials" type="button">Courses & Notes</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#st-attendance" type="button">Attendance</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#st-fees" type="button">Fees & Receipts</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#st-doubts" type="button">Notices & Doubts</button></li>
        </ul>

        <div class="tab-content">
            <!-- Live Tests (Class & Subject Filtered) + Results -->
            <div class="tab-pane fade show active" id="st-tests">
                <h6 class="mb-3">Available Live Tests for Your Class & Subjects</h6>
                <div class="row g-3 mb-4">
                    <?php if (empty($liveTests)): ?>
                        <div class="col-12"><div class="card-muted p-4 text-center text-muted small">No live tests available for your class & subjects right now.</div></div>
                    <?php endif; ?>
                    <?php foreach (($liveTests ?? []) as $lt): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card-muted p-3 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex gap-2 mb-2">
                                    <span class="badge badge-soft-info"><?= e($lt['class']) ?></span>
                                    <span class="badge badge-soft-success"><?= e($lt['subject']) ?></span>
                                </div>
                                <h6 class="mb-1"><?= e($lt['test_name']) ?></h6>
                                <small class="text-muted d-block mb-2"><?= e($lt['chapter'] ?: 'General') ?> • <?= (int)$lt['question_count'] ?> Qs • <?= (int)($lt['duration_minutes'] ?? 30) ?> mins</small>
                            </div>
                            <a href="?url=startTest&test_id=<?= (int)$lt['id'] ?>" class="btn btn-primary btn-sm w-100 mt-2"><i class="fa-solid fa-play me-1"></i> Start Test</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="ui-divider"></div>
                <h6 class="mb-3">My Completed Test Scorecards</h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Test Name</th><th>Subject</th><th>Score</th><th>Percentage</th></tr></thead>
                        <tbody>
                        <?php if (empty($testResults)): ?><tr><td colspan="4" class="text-muted text-center py-4">No tests attempted yet.</td></tr><?php endif; ?>
                        <?php foreach ($testResults as $tr): $pct = round(($tr['total_correct'] / max(1, $tr['total_questions'])) * 100, 1); ?>
                            <tr>
                                <td><?= e($tr['test_name']) ?></td>
                                <td><span class="badge badge-soft-muted"><?= e($tr['subject']) ?></span></td>
                                <td><?= (int)$tr['total_correct'] ?> / <?= (int)$tr['total_questions'] ?></td>
                                <td><span class="badge <?= $pct >= 50 ? 'badge-soft-success' : 'badge-soft-danger' ?>"><?= $pct ?>%</span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Online Assignments -->
            <div class="tab-pane fade" id="st-assign">
                <div class="d-flex flex-column gap-3">
                    <?php if (empty($assignments)): ?>
                        <div class="card-muted p-4 text-center text-muted small">No online assignments assigned for your class & subjects yet.</div>
                    <?php endif; ?>
                    <?php foreach (($assignments ?? []) as $asg):
                        $sub = $asg['submission'] ?? null;
                    ?>
                    <div class="card-muted p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <span class="badge badge-soft-info me-1"><?= e($asg['class_name']) ?></span>
                                <span class="badge badge-soft-muted me-2"><?= e($asg['subject_name']) ?></span>
                                <span class="h6 mb-0"><?= e($asg['title']) ?></span>
                            </div>
                            <span class="badge <?= $sub ? 'badge-soft-success' : 'badge-soft-warning' ?>">
                                <?= $sub ? 'Submitted' : ('Due: ' . ($asg['due_date'] ?: 'No Deadline')) ?>
                            </span>
                        </div>
                        <p class="small text-muted mb-2"><?= nl2br(e($asg['description'] ?? '')) ?></p>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <?php if (!empty($asg['attachment_url'])): ?>
                                <a href="<?= e($asg['attachment_url']) ?>" target="_blank" class="btn btn-soft btn-sm"><i class="fa-solid fa-paperclip me-1"></i> View Attachment</a>
                            <?php endif; ?>
                            <button type="button" class="btn btn-primary btn-sm" onclick='openSubmitAssignModal(<?= json_encode(["id" => $asg["id"], "title" => $asg["title"], "text" => $sub["submission_text"] ?? "", "url" => $sub["file_url"] ?? ""], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <i class="fa-solid fa-upload me-1"></i> <?= $sub ? 'Update Submission' : 'Submit Assignment' ?>
                            </button>
                            <?php if ($sub && (!empty($sub['marks']) || !empty($sub['admin_remarks']))): ?>
                                <span class="badge badge-soft-success">Marks: <?= e($sub['marks'] ?: '-') ?> • <?= e($sub['admin_remarks'] ?: '') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Batches & Timetable -->
            <div class="tab-pane fade" id="st-batches">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Batch</th><th>Subject</th><th>Timing</th><th>Teacher</th><th>Monthly Fee</th></tr></thead>
                        <tbody>
                        <?php if (empty($batches)): ?><tr><td colspan="5" class="text-muted text-center py-4">No batches assigned yet.</td></tr><?php endif; ?>
                        <?php foreach ($batches as $b): ?>
                            <tr>
                                <td><?= e($b['batch_name']) ?></td>
                                <td><span class="badge badge-soft-info"><?= e($b['subject_name'] ?: $b['subject']) ?></span></td>
                                <td class="small"><?= e($b['timing']) ?></td>
                                <td class="small text-muted"><?= e($b['teacher_name'] ?? '-') ?></td>
                                <td>₹<?= number_format((float)$b['monthly_fee'], 0) ?>/mo</td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Courses & Notes -->
            <div class="tab-pane fade" id="st-materials">
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="mb-3">Study Notes (PDFs)</h6>
                        <?php foreach ($notes as $n): ?>
                            <div class="card-muted p-3 mb-2 d-flex justify-content-between align-items-center">
                                <div><div class="small"><?= e($n['title']) ?></div><small class="text-muted"><?= e($n['subject']) ?> • <?= e($n['class']) ?></small></div>
                                <a href="<?= e($n['file']) ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fa-solid fa-download"></i></a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3">Courses</h6>
                        <?php foreach ($courses as $c):
                            $isPur = in_array((int)$c['id'], $enrolledCourseIds ?? [], true);
                        ?>
                            <div class="card-muted p-3 mb-2 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small"><?= e($c['course_name']) ?></div>
                                    <small class="text-muted"><?= e($c['teacher_name']) ?></small>
                                    <?php if ($isPur): ?><span class="badge badge-soft-success ms-1">Purchased</span><?php endif; ?>
                                </div>
                                <a href="?url=course-details&id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-primary"><?= $isPur ? 'Continue' : 'Open' ?></a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Attendance -->
            <div class="tab-pane fade" id="st-attendance">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Date</th><th>Batch</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (empty($attendanceLogs)): ?><tr><td colspan="3" class="text-muted text-center py-4">No attendance marked yet.</td></tr><?php endif; ?>
                        <?php foreach ($attendanceLogs as $al): ?>
                            <tr>
                                <td class="small"><?= e($al['attendance_date']) ?></td>
                                <td><?= e($al['batch_name']) ?> (<?= e($al['subject']) ?>)</td>
                                <td><span class="badge <?= $al['status'] === 'present' ? 'badge-soft-success' : ($al['status'] === 'absent' ? 'badge-soft-danger' : 'badge-soft-warning') ?>"><?= strtoupper($al['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Fees & Receipts -->
            <div class="tab-pane fade" id="st-fees">
                <h6 class="mb-3">Monthly Fee Invoices</h6>
                <div class="table-responsive mb-4">
                    <table class="table align-middle">
                        <thead><tr><th>Invoice</th><th>Title</th><th>Net / Paid / Due</th><th>Due Date</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (empty($invoices)): ?><tr><td colspan="5" class="text-muted text-center py-4">No fee invoices yet.</td></tr><?php endif; ?>
                        <?php foreach ($invoices as $iv): ?>
                            <tr>
                                <td><?= e($iv['invoice_no']) ?></td>
                                <td class="small"><?= e($iv['title']) ?></td>
                                <td class="small">₹<?= number_format((float)$iv['total_amount'] - (float)$iv['discount'], 0) ?> / <span class="text-success">₹<?= number_format((float)$iv['paid_amount'], 0) ?></span> / <span class="text-danger">₹<?= number_format((float)$iv['due_amount'], 0) ?></span></td>
                                <td class="small"><?= e($iv['due_date']) ?></td>
                                <td><span class="badge <?= $iv['status'] === 'paid' ? 'badge-soft-success' : ($iv['status'] === 'overdue' ? 'badge-soft-danger' : 'badge-soft-warning') ?>"><?= strtoupper($iv['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <h6 class="mb-3">Payment Receipts</h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Receipt No</th><th>Amount</th><th>Mode</th><th>Date</th></tr></thead>
                        <tbody>
                        <?php if (empty($transactions)): ?><tr><td colspan="4" class="text-muted text-center py-4">No payments recorded yet.</td></tr><?php endif; ?>
                        <?php foreach (($transactions ?? []) as $tx): ?>
                            <tr><td><?= e($tx['receipt_no']) ?></td><td class="text-success">₹<?= number_format((float)$tx['amount'], 0) ?></td><td><span class="badge badge-soft-muted"><?= strtoupper($tx['payment_mode']) ?></span></td><td class="small text-muted"><?= e($tx['paid_at']) ?></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Notices & Ask Doubt -->
            <div class="tab-pane fade" id="st-doubts">
                <form action="?url=submitDoubt" method="POST" class="row g-2 mb-4">
                    <?= Security::csrfField() ?>
                    <div class="col-md-3"><input type="text" name="subject_name" class="form-control" placeholder="Subject (e.g. Economics)" required></div>
                    <div class="col-md-7"><input type="text" name="question" class="form-control" placeholder="Type your doubt or question..." required></div>
                    <div class="col-md-2 d-grid"><button type="submit" class="btn btn-primary">Ask Doubt</button></div>
                </form>
                <?php foreach ($doubts as $d): ?>
                    <div class="card-muted p-3 mb-2">
                        <span class="badge badge-soft-info mb-1"><?= e($d['subject_name']) ?></span>
                        <div class="small"><?= e($d['question']) ?></div>
                        <?php if (!empty($d['reply'])): ?><div class="small text-success mt-1">Reply: <?= e($d['reply']) ?></div><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Submit Assignment Modal -->
<div class="modal fade" id="submitAssignModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=submitAssignment" method="POST" enctype="multipart/form-data" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="assignment_id" id="sa_id">
            <div class="modal-header"><h5 class="modal-title">Submit: <span id="sa_title"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small">Answer / Notes</label><textarea name="submission_text" id="sa_text" class="form-control" rows="4" placeholder="Write your answer or notes..."></textarea></div>
                <div class="col-12"><label class="form-label small">Upload File (PDF / Image)</label><input type="file" name="submission_file" class="form-control"></div>
                <div class="col-12"><label class="form-label small">OR Paste Link (Google Drive / Doc)</label><input type="url" name="file_url" id="sa_url" class="form-control" placeholder="https://..."></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Submit Assignment</button></div>
        </form>
    </div>
</div>
<script>
function openSubmitAssignModal(a) {
    document.getElementById('sa_id').value = a.id;
    document.getElementById('sa_title').innerText = a.title;
    document.getElementById('sa_text').value = a.text || '';
    document.getElementById('sa_url').value = (a.url && a.url.startsWith('http')) ? a.url : '';
    new bootstrap.Modal(document.getElementById('submitAssignModal')).show();
}
</script>
<?php include __DIR__ . '/../partials/footer-links.php'; ?>
</body>
</html>
