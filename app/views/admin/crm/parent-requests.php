<?php
$pageTitle = 'Parent Complaints & Help Requests';
$pageSubtitle = 'Review complaints, help requests, and feedback submitted by parents and send replies.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Parent & Child</th><th>Type & Subject</th><th>Message</th><th>Status</th><th>Reply</th></tr></thead>
            <tbody>
            <?php if (empty($requests)): ?><tr><td colspan="5" class="text-center text-muted py-4">No parent complaints or help requests yet.</td></tr><?php endif; ?>
            <?php foreach (($requests ?? []) as $r): ?>
                <tr>
                    <td class="small">
                        <div><?= e($r['parent_name']) ?></div>
                        <span class="text-muted"><?= e($r['parent_phone']) ?></span>
                        <?php if (!empty($r['child_name'])): ?><br><span class="badge badge-soft-info">Child: <?= e($r['child_name']) ?></span><?php endif; ?>
                    </td>
                    <td class="small">
                        <span class="badge badge-soft-muted mb-1"><?= strtoupper($r['request_type']) ?></span><br>
                        <?= e($r['subject']) ?>
                    </td>
                    <td class="small text-muted">
                        <?= nl2br(e($r['message'])) ?>
                        <?php if (!empty($r['admin_reply'])): ?><div class="text-success mt-1">Reply: <?= e($r['admin_reply']) ?></div><?php endif; ?>
                    </td>
                    <td><span class="badge <?= $r['status'] === 'resolved' ? 'badge-soft-success' : 'badge-soft-warning' ?>"><?= strtoupper($r['status']) ?></span></td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick='openReplyModal(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Reply</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="replyModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminReplyParentRequest" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id" id="pr_id">
            <div class="modal-header"><h5 class="modal-title">Reply to Parent</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12">
                    <label class="form-label small">Status</label>
                    <select name="status" id="pr_status" class="form-select">
                        <option value="open">Open</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                    </select>
                </div>
                <div class="col-12"><label class="form-label small">Reply Message *</label><textarea name="admin_reply" id="pr_reply" class="form-control" rows="4" required></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Send Reply</button></div>
        </form>
    </div>
</div>
<script>
function openReplyModal(r) {
    document.getElementById('pr_id').value = r.id;
    document.getElementById('pr_status').value = r.status || 'resolved';
    document.getElementById('pr_reply').value = r.admin_reply || '';
    new bootstrap.Modal(document.getElementById('replyModal')).show();
}
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>
