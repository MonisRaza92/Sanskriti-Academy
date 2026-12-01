    </main>
</div>

<!-- Edit Admin Profile Modal -->
<div class="modal fade" id="adminProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminUpdateUserFull" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="user_id" value="<?= (int)($_SESSION['user_id'] ?? 0) ?>">
            <input type="hidden" name="redirect_to" value="<?= e($_GET['url'] ?? 'admin') ?>">
            <div class="modal-header">
                <h5 class="modal-title">Edit Admin Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3 p-4">
                <div class="col-md-6"><label class="form-label small">Full Name *</label><input type="text" name="name" class="form-control" value="<?= e($_SESSION['user']['name'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label small">Username</label><input type="text" name="username" class="form-control" value="<?= e($_SESSION['user']['username'] ?? '') ?>" placeholder="Optional"></div>
                <div class="col-md-6"><label class="form-label small">Email *</label><input type="email" name="email" class="form-control" value="<?= e($_SESSION['user']['email'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label small">Phone *</label><input type="text" name="number" class="form-control" value="<?= e($_SESSION['user']['number'] ?? '') ?>" required></div>
                <div class="col-12"><label class="form-label small">New Password (leave blank to keep current)</label><input type="password" name="password" class="form-control" placeholder="Enter new password"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Admin Details</button></div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer-links.php'; ?>
<script>
function toggleAdminSidebar() {
    document.getElementById('adminSidebar').classList.toggle('open');
    document.getElementById('sidebarBackdrop').classList.toggle('show');
}
</script>
</body>
</html>
