<?php
$pageTitle = 'Toppers & Results';
$pageSubtitle = 'Showcase top-performing students and board exam achievements.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Toppers Showcase</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#topperModal" onclick="resetTopperForm()">
            <i class="fa-solid fa-plus me-1"></i> Add Topper
        </button>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Student</th>
                    <th>Score / Class</th>
                    <th>Year</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($toppers)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No toppers added yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($toppers as $tp): ?>
                <tr>
                    <td><img src="<?= e($tp['photo'] ?: 'assets/images/Icons/user.webp') ?>" class="rounded-circle object-fit-cover" style="width:45px;height:45px;"></td>
                    <td><strong><?= e($tp['student_name']) ?></strong><br><small class="text-muted"><?= e($tp['subject']) ?></small></td>
                    <td><span class="badge badge-soft-warning"><?= e($tp['score']) ?></span> <small class="text-muted"><?= e($tp['class_name']) ?></small></td>
                    <td><?= e($tp['exam_year']) ?></td>
                    <td><?= $tp['is_active'] ? '<span class="badge badge-soft-success">Active</span>' : '<span class="badge badge-soft-muted">Hidden</span>' ?></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-soft me-1" onclick='editTopper(<?= json_encode($tp, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <form action="?url=adminDeleteTopper" method="POST" class="d-inline" onsubmit="return confirm('Delete this topper?')">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$tp['id'] ?>">
                            <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="topperModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminSaveTopper" method="POST" enctype="multipart/form-data" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id" id="topper_id">
            <div class="modal-header"><h5 class="modal-title fw-bold" id="topperModalTitle">Add Topper</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-md-6"><label class="form-label small fw-semibold">Student Name *</label><input type="text" name="student_name" id="tp_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Score / Percentage *</label><input type="text" name="score" id="tp_score" class="form-control" placeholder="e.g. 98.4%" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Class</label><input type="text" name="class_name" id="tp_class" class="form-control" placeholder="e.g. Class 12"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Subject</label><input type="text" name="subject" id="tp_subject" class="form-control"></div>
                <div class="col-md-4"><label class="form-label small fw-semibold">Exam Year</label><input type="text" name="exam_year" id="tp_year" class="form-control" value="<?= date('Y') ?>"></div>
                <div class="col-md-4"><label class="form-label small fw-semibold">Order</label><input type="number" name="display_order" id="tp_order" class="form-control" value="0"></div>
                <div class="col-md-4 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" id="tp_active" checked><label class="form-check-label small fw-semibold" for="tp_active">Active</label></div></div>
                <div class="col-12"><label class="form-label small fw-semibold">Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
                <div class="col-12"><label class="form-label small fw-semibold">Student Quote</label><textarea name="quote" id="tp_quote" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Topper</button></div>
        </form>
    </div>
</div>

<script>
function resetTopperForm() {
    document.getElementById('topperModalTitle').innerText = 'Add Topper';
    document.getElementById('topper_id').value = '';
    document.getElementById('tp_name').value = '';
    document.getElementById('tp_score').value = '';
    document.getElementById('tp_class').value = '';
    document.getElementById('tp_subject').value = '';
    document.getElementById('tp_year').value = '<?= date('Y') ?>';
    document.getElementById('tp_order').value = '0';
    document.getElementById('tp_quote').value = '';
    document.getElementById('tp_active').checked = true;
}
function editTopper(tp) {
    document.getElementById('topperModalTitle').innerText = 'Edit Topper';
    document.getElementById('topper_id').value = tp.id;
    document.getElementById('tp_name').value = tp.student_name || '';
    document.getElementById('tp_score').value = tp.score || '';
    document.getElementById('tp_class').value = tp.class_name || '';
    document.getElementById('tp_subject').value = tp.subject || '';
    document.getElementById('tp_year').value = tp.exam_year || '';
    document.getElementById('tp_order').value = tp.display_order || 0;
    document.getElementById('tp_quote').value = tp.quote || '';
    document.getElementById('tp_active').checked = parseInt(tp.is_active) === 1;
    new bootstrap.Modal(document.getElementById('topperModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
