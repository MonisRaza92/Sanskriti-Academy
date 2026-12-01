<?php
$pageTitle = 'Online Assignments';
$pageSubtitle = 'Assign class & subject homework, review student submissions, and grade marks.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Published Assignments (<?= count($assignments ?? []) ?>)</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#assignModal"><i class="fa-solid fa-plus me-1"></i> Create Assignment</button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Assignment</th><th>Class / Subject</th><th>Due Date</th><th>Submissions</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($assignments)): ?><tr><td colspan="5" class="text-center text-muted py-4">No assignments created yet.</td></tr><?php endif; ?>
            <?php foreach (($assignments ?? []) as $a): ?>
                <tr>
                    <td><div><?= e($a['title']) ?></div><small class="text-muted"><?= e(mb_strimwidth($a['description'] ?? '', 0, 70, '...')) ?></small></td>
                    <td><span class="badge badge-soft-info"><?= e($a['class_name']) ?></span> <span class="badge badge-soft-muted"><?= e($a['subject_name']) ?></span></td>
                    <td class="small text-muted"><?= e($a['due_date'] ?: '-') ?></td>
                    <td><a href="?url=adminAssignments&submissions_id=<?= (int)$a['id'] ?>" class="badge badge-soft-success text-decoration-none"><?= (int)$a['submission_count'] ?> Submitted</a></td>
                    <td class="text-nowrap">
                        <a href="?url=adminAssignments&submissions_id=<?= (int)$a['id'] ?>" class="btn btn-sm btn-soft me-1" title="View Submissions"><i class="fa-solid fa-inbox"></i></a>
                        <a href="?url=adminDeleteAssignment&id=<?= (int)$a['id'] ?>" class="btn btn-sm btn-soft-danger" onclick="return confirm('Delete assignment?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($selectedAssignmentId)): ?>
<div class="card p-4">
    <h6 class="mb-3">Student Submissions (Assignment #<?= (int)$selectedAssignmentId ?>)</h6>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Student</th><th>Answer & File</th><th>Marks / Remarks</th><th>Grade</th></tr></thead>
            <tbody>
            <?php if (empty($submissions)): ?><tr><td colspan="4" class="text-center text-muted py-4">No submissions yet.</td></tr><?php endif; ?>
            <?php foreach ($submissions as $s): ?>
                <tr>
                    <td class="small"><div><?= e($s['student_name']) ?></div><span class="text-muted"><?= e($s['username']) ?></span></td>
                    <td class="small">
                        <?= nl2br(e($s['submission_text'] ?? '')) ?>
                        <?php if (!empty($s['file_url'])): ?><br><a href="<?= e($s['file_url']) ?>" target="_blank" class="btn btn-sm btn-soft mt-1">Open Attachment</a><?php endif; ?>
                    </td>
                    <td class="small"><?= e($s['marks'] ?: '-') ?><br><span class="text-muted"><?= e($s['admin_remarks'] ?: '') ?></span></td>
                    <td>
                        <form action="?url=adminGradeSubmission" method="POST" class="d-flex gap-1">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="submission_id" value="<?= (int)$s['id'] ?>">
                            <input type="hidden" name="assignment_id" value="<?= (int)$selectedAssignmentId ?>">
                            <input type="text" name="marks" class="form-control form-control-sm" placeholder="Marks" value="<?= e($s['marks'] ?? '') ?>" style="width:80px;">
                            <input type="text" name="admin_remarks" class="form-control form-control-sm" placeholder="Remarks" value="<?= e($s['admin_remarks'] ?? '') ?>">
                            <button class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminSaveAssignment" method="POST" enctype="multipart/form-data" class="modal-content">
            <?= Security::csrfField() ?>
            <div class="modal-header"><h5 class="modal-title">Create Assignment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small">Title *</label><input type="text" name="title" class="form-control" required></div>
                <div class="col-md-6">
                    <label class="form-label small">Class *</label>
                    <select name="class_name" id="asgClassSel" class="form-select" required onchange="filterAsgSubjects()">
                        <option value="">Select Class...</option>
                        <?php foreach (($classes ?? []) as $c): ?><option value="<?= e($c['class_name']) ?>" data-id="<?= (int)$c['id'] ?>"><?= e($c['class_name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">Subject *</label>
                    <select name="subject_name" id="asgSubSel" class="form-select" required><option value="">Select Subject...</option></select>
                </div>
                <div class="col-md-6"><label class="form-label small">Due Date</label><input type="date" name="due_date" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small">Attachment File (Optional)</label><input type="file" name="attachment_file" class="form-control"></div>
                <div class="col-12"><label class="form-label small">OR Attachment Link</label><input type="url" name="attachment_url" class="form-control" placeholder="https://..."></div>
                <div class="col-12"><label class="form-label small">Instructions / Questions</label><textarea name="description" class="form-control" rows="3"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Publish Assignment</button></div>
        </form>
    </div>
</div>
<script>
const asgSubjects = <?= json_encode($subjects ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
function filterAsgSubjects() {
    const sel = document.getElementById('asgClassSel');
    const cid = parseInt(sel.options[sel.selectedIndex]?.getAttribute('data-id') || 0);
    const sub = document.getElementById('asgSubSel');
    sub.innerHTML = '<option value="">Select Subject...</option>';
    asgSubjects.filter(s => parseInt(s.class_id) === cid).forEach(s => {
        sub.innerHTML += `<option value="${s.subject_name}">${s.subject_name}</option>`;
    });
}
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
