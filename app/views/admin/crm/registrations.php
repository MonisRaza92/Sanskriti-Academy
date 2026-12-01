<?php
$pageTitle = 'Student Registration Requests';
$pageSubtitle = 'Review new student signups, verify selected class/subjects/batch, and approve account creation.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex flex-wrap gap-2">
            <?php foreach (['pending' => 'Pending (' . (int)($pendingCount ?? 0) . ')', 'approved' => 'Approved', 'rejected' => 'Rejected', 'all' => 'All Requests'] as $k => $lbl): ?>
                <a href="?url=adminRegistrations&status=<?= $k ?>" class="btn btn-sm <?= ($statusFilter ?? 'pending') === $k ? 'btn-primary' : 'btn-soft' ?>"><?= $lbl ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Student Details</th>
                    <th>Class & Subjects</th>
                    <th>Selected Batch</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($requests)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No registration requests in this view.</td></tr>
            <?php endif; ?>
            <?php foreach ($requests as $req):
                $badge = ['pending' => 'badge-soft-warning', 'approved' => 'badge-soft-success', 'rejected' => 'badge-soft-danger'][$req['status']] ?? 'badge-soft-muted';
            ?>
                <tr>
                    <td>
                        <strong><?= e($req['name']) ?></strong><br>
                        <small class="text-muted"><?= e($req['email']) ?> | <?= e($req['number']) ?></small><br>
                        <small class="text-muted">City: <?= e($req['city'] ?: '-') ?> | DOB: <?= e($req['dob'] ?: '-') ?></small>
                    </td>
                    <td>
                        <span class="badge badge-soft-info"><?= e($req['class_name'] ?: 'Not Selected') ?></span><br>
                        <small class="text-muted"><?= e($req['subjects_selected'] ?: 'No subjects selected') ?></small>
                    </td>
                    <td class="small">
                        <?= $req['batch_name'] ? '<span class="badge badge-soft-muted">' . e($req['batch_name']) . '</span>' : '<span class="text-muted">None</span>' ?>
                    </td>
                    <td>
                        <span class="badge <?= $badge ?>"><?= strtoupper($req['status']) ?></span>
                        <?php if (!empty($req['admin_remark'])): ?>
                            <br><small class="text-muted"><?= e($req['admin_remark']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <?php if ($req['status'] === 'pending'): ?>
                            <form action="?url=adminApproveRegistration" method="POST" class="d-inline" onsubmit="return confirm('Approve and create student account?')">
                                <?= Security::csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
                                <button class="btn btn-sm btn-soft-success me-1"><i class="fa-solid fa-check me-1"></i>Approve</button>
                            </form>
                            <button class="btn btn-sm btn-soft-danger" onclick="openRejectModal(<?= (int)$req['id'] ?>, '<?= e(addslashes($req['name'])) ?>')"><i class="fa-solid fa-xmark me-1"></i>Reject</button>
                        <?php else: ?>
                            <small class="text-muted"><?= $req['reviewed_at'] ? date('d M Y', strtotime($req['reviewed_at'])) : '-' ?></small>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminRejectRegistration" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id" id="rej_id">
            <div class="modal-header"><h5 class="modal-title fw-bold">Reject Request: <span id="rej_name"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body p-4">
                <label class="form-label small fw-semibold">Reason / Remark (Optional)</label>
                <textarea name="admin_remark" class="form-control" rows="3" placeholder="e.g. Invalid phone number or duplicate entry"></textarea>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-soft-danger">Confirm Reject</button></div>
        </form>
    </div>
</div>

<script>
function openRejectModal(id, name) {
    document.getElementById('rej_id').value = id;
    document.getElementById('rej_name').innerText = name;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
