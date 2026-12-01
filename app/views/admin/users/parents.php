<?php
$pageTitle = 'Parents Management';
$pageSubtitle = 'View all parent portal accounts, linked children, and combined family fee status.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Registered Parents (<?= count($parents) ?>)</h6>
        <a href="?url=adminEnquiries" class="btn btn-primary btn-sm"><i class="fa-solid fa-user-plus me-1"></i> Approve Parent Admission</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Parent & Login</th>
                    <th>Contact</th>
                    <th>Linked Children & Batches</th>
                    <th>Family Fee Summary</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($parents)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No parent accounts created yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($parents as $p):
                $phone = preg_replace('/[^0-9]/', '', $p['number']);
                $waPhone = strlen($phone) === 10 ? '91' . $phone : $phone;
            ?>
                <tr>
                    <td>
                        <div><?= e($p['name']) ?></div>
                        <span class="badge badge-soft-warning"><?= e($p['username'] ?: 'ID #' . $p['id']) ?></span>
                    </td>
                    <td class="small text-muted">
                        <?= e($p['number']) ?><br>
                        <?= e($p['email']) ?>
                    </td>
                    <td class="small">
                        <?php if (empty($p['children'])): ?>
                            <span class="text-muted">No children linked</span>
                        <?php else: ?>
                            <?php foreach ($p['children'] as $ch): ?>
                                <div class="mb-1">
                                    <span><?= e($ch['name']) ?></span>
                                    <span class="badge badge-soft-info"><?= e($ch['class'] ?: '-') ?></span>
                                    <span class="text-muted">(Due: ₹<?= number_format((float)$ch['total_due'], 0) ?>)</span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>
                    <td class="small">
                        Paid: <span style="color:var(--status-success-text);">₹<?= number_format((float)$p['family_paid'], 0) ?></span><br>
                        Total Due: <span style="color:<?= $p['family_due'] > 0 ? 'var(--status-danger-text)' : 'var(--status-success-text)' ?>;">₹<?= number_format((float)$p['family_due'], 0) ?></span>
                    </td>
                    <td class="text-nowrap">
                        <a href="https://wa.me/<?= e($waPhone) ?>" target="_blank" class="btn btn-sm btn-soft-success me-1"><i class="fab fa-whatsapp"></i></a>
                        <button class="btn btn-sm btn-soft me-1" onclick='openEditParentModal(<?= json_encode(["id" => $p["id"], "name" => $p["name"], "username" => $p["username"] ?? "", "email" => $p["email"], "number" => $p["number"], "city" => $p["city"] ?? ""], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' title="Edit Parent"><i class="fa-solid fa-pen"></i></button>
                        <form action="?url=deleteUser" method="POST" class="d-inline" onsubmit="return confirm('Delete this parent account?')">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Parent Modal -->
<div class="modal fade" id="editParentModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminUpdateUserFull" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="user_id" id="ep_id">
            <input type="hidden" name="redirect_to" value="adminParents">
            <div class="modal-header"><h5 class="modal-title">Edit Parent Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-md-6"><label class="form-label small">Parent Name *</label><input type="text" name="name" id="ep_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small">Username</label><input type="text" name="username" id="ep_username" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small">Phone *</label><input type="text" name="number" id="ep_number" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small">Email *</label><input type="email" name="email" id="ep_email" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small">City</label><input type="text" name="city" id="ep_city" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small">New Password (Optional)</label><input type="password" name="password" class="form-control" placeholder="Leave blank to keep"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
        </form>
    </div>
</div>
<script>
function openEditParentModal(p) {
    document.getElementById('ep_id').value = p.id;
    document.getElementById('ep_name').value = p.name || '';
    document.getElementById('ep_username').value = p.username || '';
    document.getElementById('ep_number').value = p.number || '';
    document.getElementById('ep_email').value = p.email || '';
    document.getElementById('ep_city').value = p.city || '';
    new bootstrap.Modal(document.getElementById('editParentModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
