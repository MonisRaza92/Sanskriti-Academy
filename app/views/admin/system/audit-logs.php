<?php
$pageTitle = 'Security Audit Logs';
$pageSubtitle = 'Track administrative actions, settings updates, and fee operations.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="table-responsive" style="max-height:620px;overflow-y:auto;">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Admin</th>
                    <th>Action</th>
                    <th>Details</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($logs)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No audit logs recorded yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($logs as $l): ?>
                <tr>
                    <td class="text-nowrap small text-muted"><?= e($l['created_at']) ?></td>
                    <td><strong><?= e($l['user_name'] ?? 'System') ?></strong></td>
                    <td><span class="badge badge-soft-info"><?= e($l['action']) ?></span></td>
                    <td class="small"><?= e($l['details']) ?></td>
                    <td class="small text-muted"><?= e($l['ip_address']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
