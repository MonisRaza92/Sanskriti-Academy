<?php
$pageTitle = 'Manage FAQs';
$pageSubtitle = 'Customize frequently asked questions displayed on the homepage.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">FAQ Items</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#faqModal" onclick="resetFaqForm()">
            <i class="fa-solid fa-plus me-1"></i> Add FAQ
        </button>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Question & Answer</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($faqs as $f): ?>
                <tr>
                    <td><?= (int)$f['display_order'] ?></td>
                    <td>
                        <strong><?= e($f['question']) ?></strong><br>
                        <small class="text-muted"><?= e(mb_strimwidth($f['answer'], 0, 120, '...')) ?></small>
                    </td>
                    <td><span class="badge badge-soft-muted"><?= e($f['category']) ?></span></td>
                    <td><?= $f['is_active'] ? '<span class="badge badge-soft-success">Active</span>' : '<span class="badge badge-soft-muted">Hidden</span>' ?></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-soft me-1" onclick='editFaq(<?= json_encode($f, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <form action="?url=adminDeleteFaq" method="POST" class="d-inline" onsubmit="return confirm('Delete this FAQ?')">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                            <button class="btn btn-sm btn-soft-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="faqModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminSaveFaq" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id" id="faq_id">
            <div class="modal-header"><h5 class="modal-title fw-bold" id="faqModalTitle">Add FAQ</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small fw-semibold">Question *</label><input type="text" name="question" id="f_question" class="form-control" required></div>
                <div class="col-12"><label class="form-label small fw-semibold">Answer *</label><textarea name="answer" id="f_answer" class="form-control" rows="4" required></textarea></div>
                <div class="col-md-6"><label class="form-label small fw-semibold">Category</label><input type="text" name="category" id="f_category" class="form-control" value="General"></div>
                <div class="col-md-3"><label class="form-label small fw-semibold">Order</label><input type="number" name="display_order" id="f_order" class="form-control" value="0"></div>
                <div class="col-md-3 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" id="f_active" checked><label class="form-check-label small fw-semibold" for="f_active">Active</label></div></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save FAQ</button></div>
        </form>
    </div>
</div>

<script>
function resetFaqForm() {
    document.getElementById('faqModalTitle').innerText = 'Add FAQ';
    document.getElementById('faq_id').value = '';
    document.getElementById('f_question').value = '';
    document.getElementById('f_answer').value = '';
    document.getElementById('f_category').value = 'General';
    document.getElementById('f_order').value = '0';
    document.getElementById('f_active').checked = true;
}
function editFaq(f) {
    document.getElementById('faqModalTitle').innerText = 'Edit FAQ';
    document.getElementById('faq_id').value = f.id;
    document.getElementById('f_question').value = f.question || '';
    document.getElementById('f_answer').value = f.answer || '';
    document.getElementById('f_category').value = f.category || 'General';
    document.getElementById('f_order').value = f.display_order || 0;
    document.getElementById('f_active').checked = parseInt(f.is_active) === 1;
    new bootstrap.Modal(document.getElementById('faqModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
