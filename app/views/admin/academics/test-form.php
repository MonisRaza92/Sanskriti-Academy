<?php
$isEdit = !empty($test);
$pageTitle = $isEdit ? 'Edit Test: ' . $test['test_name'] : 'Create New Test';
$pageSubtitle = $isEdit ? 'Update test configuration, status, and add/edit questions.' : 'Configure test details and optionally add initial questions.';
include __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-1">
    <a href="?url=adminTests" class="btn btn-soft btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to Tests</a>
    <?php if ($isEdit): ?>
        <a href="?url=adminResultsByTest&test_id=<?= (int)$test['id'] ?>" class="btn btn-soft btn-sm"><i class="fa-solid fa-chart-bar me-1"></i> View Student Results</a>
    <?php endif; ?>
</div>

<!-- Test Details Form -->
<div class="card p-4">
    <h6 class="mb-3"><?= $isEdit ? 'Test Details' : 'New Test Information' ?></h6>
    <form action="?url=<?= $isEdit ? 'updateTest' : 'adminAddTest' ?>" method="POST">
        <?php if ($isEdit): ?>
            <input type="hidden" name="test_id" value="<?= (int)$test['id'] ?>">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small">Test Name *</label>
                <input type="text" name="test_name" class="form-control" placeholder="e.g. Macro Economics Unit Test 1" value="<?= e($test['test_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Class *</label>
                <select name="class" id="testClassSelect" class="form-select" required onchange="filterTestSubjects()">
                    <option value="">Select Class...</option>
                    <?php foreach (($classes ?? []) as $c): ?>
                        <option value="<?= e($c['class_name']) ?>" data-id="<?= (int)$c['id'] ?>" <?= ($test['class'] ?? '') === $c['class_name'] ? 'selected' : '' ?>><?= e($c['class_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Subject *</label>
                <select name="subject" id="testSubjectSelect" class="form-select" required>
                    <option value="">Select Subject...</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Chapter / Topic</label>
                <input type="text" name="chapter" class="form-control" placeholder="e.g. National Income" value="<?= e($test['chapter'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Duration (Minutes)</label>
                <input type="number" name="duration_minutes" class="form-control" value="<?= e($test['duration_minutes'] ?? '30') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Passing Marks (%)</label>
                <input type="number" name="passing_marks" class="form-control" value="<?= e($test['passing_marks'] ?? '40') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="Live" <?= ($test['status'] ?? 'Live') === 'Live' ? 'selected' : '' ?>>Live</option>
                    <option value="Completed" <?= ($test['status'] ?? '') === 'Completed' ? 'selected' : '' ?>>Completed</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label small">Instructions / Description</label>
                <textarea name="instructions" class="form-control" rows="2" placeholder="Optional test rules for students..."><?= e($test['instructions'] ?? '') ?></textarea>
            </div>
        </div>

        <?php if (!$isEdit): ?>
        <div class="ui-divider my-4"></div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="mb-0">Initial Questions (Optional)</h6>
                <small class="text-muted">You can add questions right now or after creating the test.</small>
            </div>
            <button type="button" class="btn btn-soft btn-sm" onclick="addInitialQuestionRow()">
                <i class="fa-solid fa-plus me-1"></i> Add Question Row
            </button>
        </div>
        <div id="initQuestionsWrap" class="d-flex flex-column gap-2 mb-3"></div>
        <?php endif; ?>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> <?= $isEdit ? 'Update Test Details' : 'Create Test' ?></button>
        </div>
    </form>
</div>

<?php if ($isEdit): ?>
<!-- Questions Bank on Same Page -->
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="mb-0">Questions Bank (<?= count($questions ?? []) ?>)</h6>
            <small class="text-muted">Add, edit, or delete MCQ questions for this test.</small>
        </div>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#questionModal" onclick="resetQuestionModal()">
            <i class="fa-solid fa-plus me-1"></i> Add Question
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>#</th><th>Question & Options</th><th>Correct / Time</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($questions)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No questions added yet. Click "+ Add Question".</td></tr>
            <?php endif; ?>
            <?php foreach (($questions ?? []) as $idx => $q): ?>
                <tr>
                    <td><span class="badge badge-soft-muted">#<?= $idx + 1 ?></span></td>
                    <td class="small">
                        <div><?= e($q['question_text']) ?></div>
                        <div class="text-muted mt-1">
                            1) <?= e($q['option1']) ?> &nbsp;|&nbsp;
                            2) <?= e($q['option2']) ?> &nbsp;|&nbsp;
                            3) <?= e($q['option3']) ?> &nbsp;|&nbsp;
                            4) <?= e($q['option4']) ?>
                        </div>
                        <?php if (!empty($q['answer'])): ?>
                            <div class="text-success mt-1">Explanation: <?= e($q['answer']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="small">
                        <span class="badge badge-soft-success">Opt <?= (int)$q['correct_option'] ?></span>
                        <?php if (!empty($q['time_limit'])): ?>
                            <br><span class="text-muted"><?= (int)$q['time_limit'] ?>s</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <button type="button" class="btn btn-sm btn-soft me-1" onclick='editQuestion(<?= json_encode($q, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' title="Edit Question"><i class="fa-solid fa-pen"></i></button>
                        <a href="?url=deleteQuestion&id=<?= (int)$q['id'] ?>&test_id=<?= (int)$test['id'] ?>" class="btn btn-sm btn-soft-danger" onclick="return confirm('Delete this question?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add / Edit Question Modal -->
<div class="modal fade" id="questionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="?url=adminAddQuestion" method="POST" class="modal-content" id="questionForm">
            <input type="hidden" name="test_id" value="<?= (int)$test['id'] ?>">
            <input type="hidden" name="question_id" id="q_id">
            <div class="modal-header"><h5 class="modal-title" id="questionModalTitle">Add Question</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small">Question Text *</label><textarea name="question_text" id="q_text" class="form-control" rows="2" required></textarea></div>
                <div class="col-md-6"><label class="form-label small">Option 1 *</label><input type="text" name="option1" id="q_opt1" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small">Option 2 *</label><input type="text" name="option2" id="q_opt2" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small">Option 3 *</label><input type="text" name="option3" id="q_opt3" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small">Option 4 *</label><input type="text" name="option4" id="q_opt4" class="form-control" required></div>
                <div class="col-md-4">
                    <label class="form-label small">Correct Option *</label>
                    <select name="correct_option" id="q_correct" class="form-select" required>
                        <option value="1">Option 1</option><option value="2">Option 2</option>
                        <option value="3">Option 3</option><option value="4">Option 4</option>
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label small">Time Limit (Seconds)</label><input type="number" name="time_limit" id="q_time" class="form-control" placeholder="e.g. 60"></div>
                <div class="col-md-4"><label class="form-label small">Answer Explanation</label><input type="text" name="answer" id="q_ans" class="form-control" placeholder="Optional"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Question</button></div>
        </form>
    </div>
</div>

<script>
function resetQuestionModal() {
    document.getElementById('questionForm').action = '?url=adminAddQuestion';
    document.getElementById('questionModalTitle').innerText = 'Add Question';
    document.getElementById('q_id').value = '';
    document.getElementById('q_text').value = '';
    document.getElementById('q_opt1').value = '';
    document.getElementById('q_opt2').value = '';
    document.getElementById('q_opt3').value = '';
    document.getElementById('q_opt4').value = '';
    document.getElementById('q_correct').value = '1';
    document.getElementById('q_time').value = '';
    document.getElementById('q_ans').value = '';
}
function editQuestion(q) {
    document.getElementById('questionForm').action = '?url=updateQuestion';
    document.getElementById('questionModalTitle').innerText = 'Edit Question';
    document.getElementById('q_id').value = q.id;
    document.getElementById('q_text').value = q.question_text || '';
    document.getElementById('q_opt1').value = q.option1 || '';
    document.getElementById('q_opt2').value = q.option2 || '';
    document.getElementById('q_opt3').value = q.option3 || '';
    document.getElementById('q_opt4').value = q.option4 || '';
    document.getElementById('q_correct').value = q.correct_option || '1';
    document.getElementById('q_time').value = q.time_limit || '';
    document.getElementById('q_ans').value = q.answer || '';
    new bootstrap.Modal(document.getElementById('questionModal')).show();
}
</script>
<?php else: ?>
<script>
let qIdx = 0;
function addInitialQuestionRow() {
    const i = qIdx++;
    const html = `
    <div class="card-muted p-3" id="initQ_${i}">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small">Question #${i + 1}</span>
            <button type="button" class="btn btn-sm btn-soft-danger" onclick="document.getElementById('initQ_${i}').remove()"><i class="fa-solid fa-trash"></i></button>
        </div>
        <div class="row g-2">
            <div class="col-12"><input type="text" name="questions[${i}][question_text]" class="form-control form-control-sm" placeholder="Question Text *" required></div>
            <div class="col-md-3"><input type="text" name="questions[${i}][option1]" class="form-control form-control-sm" placeholder="Option 1 *" required></div>
            <div class="col-md-3"><input type="text" name="questions[${i}][option2]" class="form-control form-control-sm" placeholder="Option 2 *" required></div>
            <div class="col-md-3"><input type="text" name="questions[${i}][option3]" class="form-control form-control-sm" placeholder="Option 3 *" required></div>
            <div class="col-md-3"><input type="text" name="questions[${i}][option4]" class="form-control form-control-sm" placeholder="Option 4 *" required></div>
            <div class="col-md-4"><select name="questions[${i}][correct_option]" class="form-select form-select-sm"><option value="1">Correct: Option 1</option><option value="2">Correct: Option 2</option><option value="3">Correct: Option 3</option><option value="4">Correct: Option 4</option></select></div>
            <div class="col-md-4"><input type="number" name="questions[${i}][time_limit]" class="form-control form-control-sm" placeholder="Time Limit (sec)"></div>
            <div class="col-md-4"><input type="text" name="questions[${i}][answer]" class="form-control form-control-sm" placeholder="Explanation (Optional)"></div>
        </div>
    </div>`;
    document.getElementById('initQuestionsWrap').insertAdjacentHTML('beforeend', html);
}
</script>
<?php endif; ?>

<script>
const testAllSubjects = <?= json_encode($subjects ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const initialTestSubject = <?= json_encode($test['subject'] ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
function filterTestSubjects() {
    const sel = document.getElementById('testClassSelect');
    const opt = sel.options[sel.selectedIndex];
    const classId = parseInt(opt ? (opt.getAttribute('data-id') || 0) : 0);
    const subSel = document.getElementById('testSubjectSelect');
    subSel.innerHTML = '<option value="">Select Subject...</option>';
    testAllSubjects.filter(s => parseInt(s.class_id) === classId).forEach(s => {
        const o = document.createElement('option');
        o.value = s.subject_name;
        o.text = s.subject_name;
        if (initialTestSubject && initialTestSubject === s.subject_name) o.selected = true;
        subSel.appendChild(o);
    });
}
document.addEventListener('DOMContentLoaded', filterTestSubjects);
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
