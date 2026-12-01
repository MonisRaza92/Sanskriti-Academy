<?php
$pageTitle = 'Tests & Results';
$pageSubtitle = 'Manage live & completed tests, inspect questions, and view student scorecards.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex flex-wrap gap-2">
            <a href="?url=adminTests&status=Live" class="btn btn-sm <?= ($statusFilter ?? 'Live') === 'Live' ? 'btn-primary' : 'btn-soft' ?>">Live Tests (<?= (int)($liveCount ?? 0) ?>)</a>
            <a href="?url=adminTests&status=Completed" class="btn btn-sm <?= ($statusFilter ?? '') === 'Completed' ? 'btn-primary' : 'btn-soft' ?>">Completed Tests (<?= (int)($completedCount ?? 0) ?>)</a>
        </div>
        <a href="?url=adminTestForm" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Create New Test
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Test & Chapter</th>
                    <th>Class / Subject</th>
                    <th>Questions</th>
                    <th>Duration / Pass</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($tests)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No tests found in this filter.</td></tr>
            <?php endif; ?>
            <?php foreach ($tests as $t):
                $tid = (int)$t['id'];
                $tQuestions = $questionsByTest[$tid] ?? [];
                $isLive = ($t['status'] ?? 'Live') === 'Live';
            ?>
                <tr>
                    <td>
                        <div><?= e($t['test_name']) ?></div>
                        <small class="text-muted"><?= e($t['chapter'] ?: 'General') ?></small>
                    </td>
                    <td>
                        <span class="badge badge-soft-info"><?= e($t['class']) ?></span>
                        <span class="badge badge-soft-muted"><?= e($t['subject']) ?></span>
                    </td>
                    <td><span class="badge badge-soft-info"><?= count($tQuestions) ?> Qs</span></td>
                    <td class="small text-muted"><?= (int)($t['duration_minutes'] ?? 30) ?>m • Pass <?= (int)($t['passing_marks'] ?? 40) ?>%</td>
                    <td>
                        <form action="?url=updateTestStatus" method="POST" class="d-inline">
                            <input type="hidden" name="test_id" value="<?= $tid ?>">
                            <input type="hidden" name="status" value="<?= $isLive ? 'Completed' : 'Live' ?>">
                            <button type="submit" class="badge <?= $isLive ? 'badge-soft-success' : 'badge-soft-muted' ?>" title="Click to toggle status" style="cursor:pointer;">
                                <?= $isLive ? 'LIVE' : 'COMPLETED' ?>
                            </button>
                        </form>
                    </td>
                    <td class="text-nowrap">
                        <button type="button" class="btn btn-sm btn-soft me-1" onclick='openTestDetailsModal(<?= json_encode(["test" => $t, "questions" => $tQuestions], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' title="View Full Details & Questions">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        <a href="?url=adminResultsByTest&test_id=<?= $tid ?>" class="btn btn-sm btn-soft me-1" title="Student Results">
                            <i class="fa-solid fa-chart-bar"></i>
                        </a>
                        <a href="?url=adminTestForm&id=<?= $tid ?>" class="btn btn-sm btn-soft me-1" title="Edit Test & Questions">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <a href="?url=deleteTest&id=<?= $tid ?>" class="btn btn-sm btn-soft-danger" onclick="return confirm('Delete this test and all its questions?')" title="Delete">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- View Full Test Details & Questions Popup Modal -->
<div class="modal fade" id="testDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="td_title">Test Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex flex-wrap gap-2 mb-2" id="td_badges"></div>
                <p class="small text-muted mb-2" id="td_meta"></p>
                <p class="small mb-3" id="td_instructions"></p>
                <div class="ui-divider"></div>
                <h6 class="mb-3">Questions (<span id="td_q_count">0</span>)</h6>
                <div id="td_q_list" class="d-flex flex-column gap-2" style="max-height:360px;overflow-y:auto;"></div>
            </div>
            <div class="modal-footer">
                <a href="#" id="td_results_link" class="btn btn-soft btn-sm"><i class="fa-solid fa-chart-bar me-1"></i> View Results</a>
                <a href="#" id="td_edit_link" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen me-1"></i> Edit Test & Questions</a>
            </div>
        </div>
    </div>
</div>

<script>
function openTestDetailsModal(payload) {
    const t = payload.test || {};
    const qs = payload.questions || [];
    document.getElementById('td_title').innerText = t.test_name || 'Test Details';
    document.getElementById('td_badges').innerHTML =
        `<span class="badge badge-soft-info">${t.class || '-'}</span>` +
        `<span class="badge badge-soft-muted">${t.subject || '-'}</span>` +
        `<span class="badge ${t.status === 'Live' ? 'badge-soft-success' : 'badge-soft-muted'}">${t.status || 'Live'}</span>`;
    document.getElementById('td_meta').innerText =
        `Chapter: ${t.chapter || 'General'} • Duration: ${t.duration_minutes || 30} mins • Passing: ${t.passing_marks || 40}%`;
    document.getElementById('td_instructions').innerText = t.instructions || 'No special instructions.';
    document.getElementById('td_edit_link').href = '?url=adminTestForm&id=' + t.id;
    document.getElementById('td_results_link').href = '?url=adminResultsByTest&test_id=' + t.id;

    document.getElementById('td_q_count').innerText = qs.length;
    const list = document.getElementById('td_q_list');
    if (!qs.length) {
        list.innerHTML = '<div class="text-muted small">No questions added yet.</div>';
    } else {
        list.innerHTML = qs.map((q, i) => `
            <div class="card-muted p-3 small">
                <div class="mb-1"><span class="badge badge-soft-muted me-2">#${i + 1}</span>${q.question_text}</div>
                <div class="text-muted">1) ${q.option1} | 2) ${q.option2} | 3) ${q.option3} | 4) ${q.option4} — <span class="badge badge-soft-success">Ans: Opt ${q.correct_option}</span></div>
            </div>
        `).join('');
    }
    new bootstrap.Modal(document.getElementById('testDetailsModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
