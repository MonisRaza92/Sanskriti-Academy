<?php
$pageTitle = 'Manage Teachers';
$pageSubtitle = 'Add, edit, reorder, and customize faculty profiles shown on the website.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Faculty Profiles</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#teacherModal" onclick="resetTeacherForm()">
            <i class="fa-solid fa-plus me-1"></i> Add Teacher
        </button>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name & Role</th>
                    <th>Qualification / Subject</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($teachers as $t): ?>
                <tr>
                    <td><img src="<?= e($t['photo'] ?: 'assets/images/Icons/user.webp') ?>" class="rounded-circle object-fit-cover" style="width:46px;height:46px;"></td>
                    <td>
                        <strong><?= e($t['name']) ?></strong><br>
                        <small class="text-muted"><?= e($t['designation']) ?> (<?= e($t['experience']) ?>)</small>
                    </td>
                    <td>
                        <span class="small"><?= e($t['qualification']) ?></span><br>
                        <span class="badge badge-soft-info"><?= e($t['subject']) ?></span>
                    </td>
                    <td><?= (int)$t['display_order'] ?></td>
                    <td><?= $t['is_active'] ? '<span class="badge badge-soft-success">Active</span>' : '<span class="badge badge-soft-muted">Hidden</span>' ?></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-soft me-1" onclick='editTeacher(<?= json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <form action="?url=adminDeleteTeacher" method="POST" class="d-inline" onsubmit="return confirm('Delete this teacher?')">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                            <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="teacherModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="?url=adminSaveTeacher" method="POST" enctype="multipart/form-data" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id" id="teacher_id">
            <div class="modal-header"><h5 class="modal-title fw-bold" id="teacherModalTitle">Add Teacher</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-md-6"><label class="form-label small fw-semibold">Full Name *</label><input type="text" name="name" id="t_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Designation</label><input type="text" name="designation" id="t_designation" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Qualification</label><input type="text" name="qualification" id="t_qualification" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Experience</label><input type="text" name="experience" id="t_experience" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Subject</label><input type="text" name="subject" id="t_subject" class="form-control"></div>
                <div class="col-md-3"><label class="form-label small fw-semibold">Order</label><input type="number" name="display_order" id="t_order" class="form-control" value="0"></div>
                <div class="col-md-3 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" id="t_active" checked><label class="form-check-label small fw-semibold" for="t_active">Active</label></div></div>
                <div class="col-12"><label class="form-label small fw-semibold">Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
                <div class="col-12"><label class="form-label small fw-semibold">Bio / Description</label><textarea name="bio" id="t_bio" class="form-control" rows="3"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Teacher</button></div>
        </form>
    </div>
</div>

<script>
function resetTeacherForm() {
    document.getElementById('teacherModalTitle').innerText = 'Add Teacher';
    document.getElementById('teacher_id').value = '';
    document.getElementById('t_name').value = '';
    document.getElementById('t_designation').value = '';
    document.getElementById('t_qualification').value = '';
    document.getElementById('t_experience').value = '';
    document.getElementById('t_subject').value = '';
    document.getElementById('t_order').value = '0';
    document.getElementById('t_bio').value = '';
    document.getElementById('t_active').checked = true;
}
function editTeacher(t) {
    document.getElementById('teacherModalTitle').innerText = 'Edit Teacher';
    document.getElementById('teacher_id').value = t.id;
    document.getElementById('t_name').value = t.name || '';
    document.getElementById('t_designation').value = t.designation || '';
    document.getElementById('t_qualification').value = t.qualification || '';
    document.getElementById('t_experience').value = t.experience || '';
    document.getElementById('t_subject').value = t.subject || '';
    document.getElementById('t_order').value = t.display_order || 0;
    document.getElementById('t_bio').value = t.bio || '';
    document.getElementById('t_active').checked = parseInt(t.is_active) === 1;
    new bootstrap.Modal(document.getElementById('teacherModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
