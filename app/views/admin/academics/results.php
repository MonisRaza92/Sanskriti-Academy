<?php
$pageTitle = 'Test Results';
$pageSubtitle = 'View completed tests and inspect student scorecards.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Completed Tests (<?= (int)($totalCompletedTests ?? count($completedTests)) ?>)</h6>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Test Name</th>
                    <th>Class</th>
                    <th>Subject</th>
                    <th>Chapter</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($completedTests)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No completed tests found.</td></tr>
            <?php endif; ?>
            <?php foreach ($completedTests as $ct): ?>
                <tr>
                    <td><strong><?= e($ct['test_name']) ?></strong></td>
                    <td><span class="badge badge-soft-info"><?= e($ct['class']) ?></span></td>
                    <td><?= e($ct['subject']) ?></td>
                    <td class="small text-muted"><?= e($ct['chapter'] ?? '-') ?></td>
                    <td>
                        <a href="?url=adminResultsByTest&test_id=<?= (int)$ct['id'] ?>" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-chart-bar me-1"></i> View Results
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
