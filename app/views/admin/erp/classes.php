<?php
$pageTitle = 'Classes & Subjects';
$pageSubtitle = 'Manage academic classes and assign subjects to each class.';
include __DIR__ . '/../layout/header.php';
?>

<div class="row g-3">
    <!-- 1. Classes -->
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Classes / Streams</h6>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#classModal" onclick="resetClassForm()">
                    <i class="fa-solid fa-plus me-1"></i> Add Class
                </button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Class</th><th>Counts</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php if (empty($classes)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-4">No classes added yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($classes as $c): ?>
                        <tr>
                            <td>
                                <div><?= e($c['class_name']) ?></div>
                                <small class="text-muted"><?= e($c['description']) ?></small>
                            </td>
                            <td class="small">
                                <span class="badge badge-soft-info"><?= (int)$c['subject_count'] ?> Subjects</span>
                                <span class="badge badge-soft-muted"><?= (int)$c['batch_count'] ?> Batches</span>
                            </td>
                            <td class="text-nowrap">
                                <button class="btn btn-sm btn-soft me-1" onclick='editClass(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                                <form action="?url=adminDeleteClass" method="POST" class="d-inline" onsubmit="return confirm('Delete class and its subjects?')">
                                    <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 2. Subjects -->
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Subjects per Class</h6>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#subjectModal">
                    <i class="fa-solid fa-plus me-1"></i> Add Subject
                </button>
            </div>
            <div class="table-responsive" style="max-height:480px;overflow-y:auto;">
                <table class="table align-middle">
                    <thead><tr><th>Class</th><th>Subject</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php if (empty($subjects)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-4">No subjects added yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($subjects as $s): ?>
                        <tr>
                            <td><span class="badge badge-soft-muted"><?= e($s['class_name']) ?></span></td>
                            <td><?= e($s['subject_name']) ?></td>
                            <td>
                                <form action="?url=adminDeleteSubject" method="POST" class="d-inline" onsubmit="return confirm('Remove subject?')">
                                    <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                    <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Class Modal -->
<div class="modal fade" id="classModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminSaveClass" method="POST" class="modal-content">
            <?= Security::csrfField() ?><input type="hidden" name="id" id="class_id">
            <div class="modal-header"><h5 class="modal-title" id="classModalTitle">Add Class</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small">Class Name *</label><input type="text" name="class_name" id="c_name" class="form-control" placeholder="e.g. Class 12" required></div>
                <div class="col-12"><label class="form-label small">Description</label><input type="text" name="description" id="c_desc" class="form-control" placeholder="e.g. Commerce & Arts"></div>
                <div class="col-md-6"><label class="form-label small">Order</label><input type="number" name="display_order" id="c_order" class="form-control" value="0"></div>
                <div class="col-md-6 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" id="c_active" checked><label class="form-check-label small" for="c_active">Active</label></div></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Class</button></div>
        </form>
    </div>
</div>

<!-- Add Subject Modal -->
<div class="modal fade" id="subjectModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminSaveSubject" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <div class="modal-header"><h5 class="modal-title">Add Subject</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12">
                    <label class="form-label small">Select Class *</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">Choose Class...</option>
                        <?php foreach ($classes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['class_name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small">Subject Name *</label>
                    <input type="text" name="subject_name" class="form-control" placeholder="e.g. Economics" required>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Subject</button></div>
        </form>
    </div>
</div>

<script>
function resetClassForm() {
    document.getElementById('classModalTitle').innerText = 'Add Class';
    document.getElementById('class_id').value = '';
    document.getElementById('c_name').value = '';
    document.getElementById('c_desc').value = '';
    document.getElementById('c_order').value = '0';
    document.getElementById('c_active').checked = true;
}
function editClass(c) {
    document.getElementById('classModalTitle').innerText = 'Edit Class';
    document.getElementById('class_id').value = c.id;
    document.getElementById('c_name').value = c.class_name || '';
    document.getElementById('c_desc').value = c.description || '';
    document.getElementById('c_order').value = c.display_order || 0;
    document.getElementById('c_active').checked = parseInt(c.is_active) === 1;
    new bootstrap.Modal(document.getElementById('classModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
