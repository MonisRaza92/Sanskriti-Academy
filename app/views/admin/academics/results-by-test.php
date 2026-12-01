<?php
$pageTitle = 'Test Scorecard: ' . ($testName ?: 'Test');
$pageSubtitle = ($subjectAndChapter['subject'] ?? '') . (!empty($subjectAndChapter['chapter']) ? ' — ' . $subjectAndChapter['chapter'] : '');
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Student Results</h6>
        <a href="?url=adminResults" class="btn btn-soft btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to Tests</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Rank / ID</th>
                    <th>Student Name</th>
                    <th>Score</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($testResults)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No student submissions for this test yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($testResults as $idx => $res):
                $totalQ = max(1, (int)$res['total_questions']);
                $pct = round(((int)$res['total_correct'] / $totalQ) * 100, 1);
            ?>
                <tr>
                    <td><span class="badge badge-soft-muted">#<?= $idx + 1 ?></span></td>
                    <td><strong><?= e($res['name']) ?></strong></td>
                    <td><strong><?= (int)$res['total_correct'] ?></strong> / <?= (int)$res['total_questions'] ?></td>
                    <td><span class="badge <?= $pct >= 50 ? 'badge-soft-success' : 'badge-soft-danger' ?>"><?= $pct ?>%</span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
