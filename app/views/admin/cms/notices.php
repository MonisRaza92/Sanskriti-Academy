<?php
$pageTitle = 'Notice Board';
$pageSubtitle = 'Publish important announcements and homepage ticker alerts.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Published Notices</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#noticeModal" onclick="resetNoticeForm()">
            <i class="fa-solid fa-plus me-1"></i> Publish Notice
        </button>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Notice</th>
                    <th>Audience</th>
                    <th>Expires</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($notices)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No notices published yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($notices as $n): ?>
                <tr>
                    <td>
                        <?php if ($n['is_pinned']): ?><span class="badge badge-soft-danger me-1">PINNED</span><?php endif; ?>
                        <strong><?= e($n['title']) ?></strong><br>
                        <small class="text-muted"><?= e($n['description']) ?></small>
                    </td>
                    <td><span class="badge badge-soft-info"><?= strtoupper(e($n['audience'] ?? 'all')) ?></span></td>
                    <td class="small text-muted"><?= $n['expires_at'] ? e($n['expires_at']) : 'Never' ?></td>
                    <td><?= $n['is_active'] ? '<span class="badge badge-soft-success">Active</span>' : '<span class="badge badge-soft-muted">Hidden</span>' ?></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-soft me-1" onclick='editNotice(<?= json_encode($n, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <form action="?url=adminDeleteNotice" method="POST" class="d-inline" onsubmit="return confirm('Delete this notice?')">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
                            <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="noticeModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminSaveNotice" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id" id="notice_id">
            <div class="modal-header"><h5 class="modal-title fw-bold" id="noticeModalTitle">Publish Notice</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small fw-semibold">Title *</label><input type="text" name="title" id="n_title" class="form-control" required></div>
                <div class="col-12"><label class="form-label small fw-semibold">Description</label><textarea name="description" id="n_desc" class="form-control" rows="3"></textarea></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Optional Link</label><input type="text" name="link" id="n_link" class="form-control" placeholder="?url=courses"></div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Target Audience</label>
                    <select name="audience" id="n_audience" class="form-select">
                        <option value="all">All (Website + Students + Parents)</option>
                        <option value="students">Students Portal Only</option>
                        <option value="parents">Parents Portal Only</option>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Expires At</label><input type="date" name="expires_at" id="n_expires" class="form-control"></div>
                <div class="col-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_pinned" id="n_pinned"><label class="form-check-label small fw-semibold" for="n_pinned">Pin to Top</label></div></div>
                <div class="col-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="n_active" checked><label class="form-check-label small fw-semibold" for="n_active">Active</label></div></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Notice</button></div>
        </form>
    </div>
</div>

<script>
function resetNoticeForm() {
    document.getElementById('noticeModalTitle').innerText = 'Publish Notice';
    document.getElementById('notice_id').value = '';
    document.getElementById('n_title').value = '';
    document.getElementById('n_desc').value = '';
    document.getElementById('n_link').value = '';
    document.getElementById('n_expires').value = '';
    document.getElementById('n_pinned').checked = false;
    document.getElementById('n_active').checked = true;
}
function editNotice(n) {
    document.getElementById('noticeModalTitle').innerText = 'Edit Notice';
    document.getElementById('notice_id').value = n.id;
    document.getElementById('n_title').value = n.title || '';
    document.getElementById('n_desc').value = n.description || '';
    document.getElementById('n_link').value = n.link || '';
    document.getElementById('n_expires').value = n.expires_at || '';
    document.getElementById('n_pinned').checked = parseInt(n.is_pinned) === 1;
    document.getElementById('n_active').checked = parseInt(n.is_active) === 1;
    new bootstrap.Modal(document.getElementById('noticeModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
