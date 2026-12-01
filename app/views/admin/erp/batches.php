<?php
$pageTitle = 'Batches & Attendance';
$pageSubtitle = 'Manage classroom batches, student assignments, and daily attendance.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Active & Upcoming Batches</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#batchModal" onclick="resetBatchForm()">
            <i class="fa-solid fa-plus me-1"></i> Create Batch
        </button>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Batch</th>
                    <th>Teacher / Timing</th>
                    <th>Monthly Fee</th>
                    <th>Students</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($batches)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No batches created yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($batches as $b): ?>
                <tr style="<?= $selectedBatchId === (int)$b['id'] ? 'background: var(--brand-primary-soft);' : '' ?>">
                    <td>
                        <a href="?url=adminBatches&batch_id=<?= (int)$b['id'] ?>" class="fw-bold text-decoration-none" style="color: var(--brand-primary);"><?= e($b['batch_name']) ?></a><br>
                        <small class="text-muted"><?= e($b['class_level']) ?> | <?= e($b['subject']) ?></small>
                    </td>
                    <td class="small text-muted"><?= e($b['teacher_name'] ?? 'Unassigned') ?><br><?= e($b['timing']) ?></td>
                    <td class="fw-semibold">₹<?= number_format((float)$b['monthly_fee'], 2) ?></td>
                    <td><span class="badge badge-soft-info"><?= (int)$b['student_count'] ?></span></td>
                    <td><span class="badge <?= $b['status'] === 'active' ? 'badge-soft-success' : 'badge-soft-muted' ?>"><?= e(ucfirst($b['status'])) ?></span></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-soft me-1" onclick='editBatch(<?= json_encode($b, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <form action="?url=adminDeleteBatch" method="POST" class="d-inline" onsubmit="return confirm('Delete this batch?')">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                            <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($selectedBatchId): ?>
<div class="row g-3">
    <div class="col-md-5">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-user-plus me-1"></i> Assign Student to Batch</h6>
            <form action="?url=adminAssignStudent" method="POST">
                <?= Security::csrfField() ?>
                <input type="hidden" name="batch_id" value="<?= $selectedBatchId ?>">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Student</label>
                    <select name="user_id" class="form-select" required>
                        <option value="">Select Student...</option>
                        <?php foreach ($students as $st): ?>
                            <option value="<?= (int)$st['id'] ?>"><?= e($st['name']) ?> (<?= e($st['number']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Roll No (Optional)</label>
                    <input type="text" name="roll_no" class="form-control" placeholder="e.g. SA-101">
                </div>
                <button type="submit" class="btn btn-primary w-100">Assign Student</button>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-clipboard-check me-1"></i> Mark Attendance</h6>
                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="url" value="adminBatches">
                    <input type="hidden" name="batch_id" value="<?= $selectedBatchId ?>">
                    <input type="date" name="date" class="form-control form-control-sm" value="<?= e($attendanceDate) ?>" onchange="this.form.submit()">
                </form>
            </div>
            <form action="?url=adminSaveAttendance" method="POST">
                <?= Security::csrfField() ?>
                <input type="hidden" name="batch_id" value="<?= $selectedBatchId ?>">
                <input type="hidden" name="attendance_date" value="<?= e($attendanceDate) ?>">
                <?php if (empty($batchStudents)): ?>
                    <p class="text-muted small">No students assigned to this batch yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Student</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php foreach ($batchStudents as $bs):
                                $cur = $attendanceMap[$bs['id']] ?? 'present';
                            ?>
                                <tr>
                                    <td class="small"><strong><?= e($bs['name']) ?></strong> <?= $bs['roll_no'] ? '(' . e($bs['roll_no']) . ')' : '' ?></td>
                                    <td>
                                        <select name="attendance[<?= (int)$bs['id'] ?>]" class="form-select form-select-sm">
                                            <option value="present" <?= $cur === 'present' ? 'selected' : '' ?>>Present</option>
                                            <option value="absent" <?= $cur === 'absent' ? 'selected' : '' ?>>Absent</option>
                                            <option value="late" <?= $cur === 'late' ? 'selected' : '' ?>>Late</option>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3">Save Attendance</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="modal fade" id="batchModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminSaveBatch" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id" id="batch_id">
            <div class="modal-header"><h5 class="modal-title fw-bold" id="batchModalTitle">Create Batch</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small">Batch Name *</label><input type="text" name="batch_name" id="b_name" class="form-control" required></div>
                <div class="col-md-6">
                    <label class="form-label small">Class *</label>
                    <select name="class_id" id="b_class_id" class="form-select" required onchange="filterBatchSubjects()">
                        <option value="">Select Class...</option>
                        <?php foreach (($classes ?? []) as $c): ?>
                            <option value="<?= (int)$c['id'] ?>"><?= e($c['class_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Subject *</label>
                    <select name="subject_id" id="b_subject_id" class="form-select" required>
                        <option value="">Select Subject...</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Teacher</label>
                    <select name="teacher_id" id="b_teacher" class="form-select">
                        <option value="">Select Teacher</option>
                        <?php foreach ($teachers as $t): ?>
                            <option value="<?= (int)$t['id'] ?>"><?= e($t['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Timing</label><input type="text" name="timing" id="b_timing" class="form-control" placeholder="4:00 PM - 5:30 PM"></div>
                <div class="col-md-4"><label class="form-label small fw-semibold">Monthly Fee (₹)</label><input type="number" step="0.01" name="monthly_fee" id="b_fee" class="form-control" value="0"></div>
                <div class="col-md-4"><label class="form-label small fw-semibold">Start Date</label><input type="date" name="start_date" id="b_start" class="form-control"></div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" id="b_status" class="form-select">
                        <option value="active">Active</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Batch</button></div>
        </form>
    </div>
</div>

<script>
const allBatchSubjects = <?= json_encode($subjects ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
function filterBatchSubjects(selectedSubId = null) {
    const classId = parseInt(document.getElementById('b_class_id').value || 0);
    const subSel = document.getElementById('b_subject_id');
    subSel.innerHTML = '<option value="">Select Subject...</option>';
    allBatchSubjects.filter(s => parseInt(s.class_id) === classId).forEach(s => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.text = s.subject_name;
        if (selectedSubId && parseInt(selectedSubId) === parseInt(s.id)) opt.selected = true;
        subSel.appendChild(opt);
    });
}
function resetBatchForm() {
    document.getElementById('batchModalTitle').innerText = 'Create Batch';
    document.getElementById('batch_id').value = '';
    document.getElementById('b_name').value = '';
    document.getElementById('b_class_id').value = '';
    filterBatchSubjects();
    document.getElementById('b_teacher').value = '';
    document.getElementById('b_timing').value = '';
    document.getElementById('b_fee').value = '0';
    document.getElementById('b_start').value = '';
    document.getElementById('b_status').value = 'active';
}
function editBatch(b) {
    document.getElementById('batchModalTitle').innerText = 'Edit Batch';
    document.getElementById('batch_id').value = b.id;
    document.getElementById('b_name').value = b.batch_name || '';
    document.getElementById('b_class_id').value = b.class_id || '';
    filterBatchSubjects(b.subject_id);
    document.getElementById('b_teacher').value = b.teacher_id || '';
    document.getElementById('b_timing').value = b.timing || '';
    document.getElementById('b_fee').value = b.monthly_fee || 0;
    document.getElementById('b_start').value = b.start_date || '';
    document.getElementById('b_status').value = b.status || 'active';
    new bootstrap.Modal(document.getElementById('batchModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
