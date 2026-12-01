<?php
$isEdit = !empty($course);
$pageTitle = $isEdit ? 'Edit Course: ' . $course['course_name'] : 'Add New Course';
$pageSubtitle = $isEdit ? 'Update course details and manage its lessons.' : 'Create a new course and optionally add initial lessons.';
include __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-1">
    <a href="?url=adminCourses" class="btn btn-soft btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to All Courses</a>
    <?php if ($isEdit): ?>
        <a href="?url=course-details&id=<?= (int)$course['id'] ?>" target="_blank" class="btn btn-soft btn-sm"><i class="fa-solid fa-eye me-1"></i> Preview on Site</a>
    <?php endif; ?>
</div>

<!-- Course Details Form -->
<div class="card p-4">
    <h6 class="mb-3"><?= $isEdit ? 'Course Information' : 'Create Course' ?></h6>
    <form action="?url=<?= $isEdit ? 'updateCourse' : 'addCourse' ?>" method="POST" enctype="multipart/form-data">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int)$course['id'] ?>">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small">Course Name *</label>
                <input type="text" name="course_name" class="form-control" value="<?= e($course['course_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small">Teacher Name</label>
                <input type="text" name="teacher_name" class="form-control" value="<?= e($course['teacher_name'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small">Price (₹, 0 = Free)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= e($course['price'] ?? '0') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small">Class</label>
                <input type="text" name="class" class="form-control" placeholder="e.g. Class 12" value="<?= e($course['class'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small">Category</label>
                <select name="category" class="form-select">
                    <?php foreach (($categories ?? ['Commerce', 'Arts', 'Science', 'Programming']) as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= ($course['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Content Type</label>
                <select name="file_type" class="form-select">
                    <option value="video" <?= ($course['file_type'] ?? '') === 'video' ? 'selected' : '' ?>>Video</option>
                    <option value="pdf" <?= ($course['file_type'] ?? '') === 'pdf' ? 'selected' : '' ?>>PDF / Document</option>
                    <option value="link" <?= ($course['file_type'] ?? '') === 'link' ? 'selected' : '' ?>>External Link</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Upload Intro File (Optional)</label>
                <input type="file" name="course_file" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small">OR Paste Video / File URL</label>
                <input type="url" name="file_url" class="form-control" placeholder="https://youtube.com/..." value="<?= e((!empty($course['file_path']) && str_starts_with($course['file_path'], 'http')) ? $course['file_path'] : '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label small">Upload Thumbnail (Optional)</label>
                <input type="file" name="thumbnail" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label small">OR Paste Thumbnail Image URL</label>
                <input type="url" name="thumbnail_url" class="form-control" placeholder="https://..." value="<?= e((!empty($course['thumbnail']) && str_starts_with($course['thumbnail'], 'http')) ? $course['thumbnail'] : '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label small">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= e($course['description'] ?? '') ?></textarea>
            </div>
        </div>

        <?php if (!$isEdit): ?>
        <div class="ui-divider my-4"></div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="mb-0">Initial Lessons (Optional)</h6>
                <small class="text-muted">You can add lessons now or after saving the course.</small>
            </div>
            <button type="button" class="btn btn-soft btn-sm" onclick="addInitialLessonRow()">
                <i class="fa-solid fa-plus me-1"></i> Add Lesson Row
            </button>
        </div>
        <div id="initialLessonsWrap" class="d-flex flex-column gap-2 mb-3"></div>
        <?php endif; ?>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> <?= $isEdit ? 'Update Course Details' : 'Create Course' ?></button>
        </div>
    </form>
</div>

<?php if ($isEdit): ?>
<!-- Existing Course Lessons Section (Same Page) -->
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="mb-0">Course Lessons (<?= count($lessons ?? []) ?>)</h6>
            <small class="text-muted">Manage video lectures, PDFs, or external YouTube/Drive links for this course.</small>
        </div>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#lessonModal">
            <i class="fa-solid fa-plus me-1"></i> Add Lesson
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Order</th><th>Lesson Title</th><th>Type & Source</th><th>Duration</th><th>Preview</th><th>Action</th></tr></thead>
            <tbody>
            <?php if (empty($lessons)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No lessons added yet. Click "+ Add Lesson" to build the curriculum.</td></tr>
            <?php endif; ?>
            <?php foreach (($lessons ?? []) as $ls): ?>
                <tr>
                    <td><?= (int)$ls['display_order'] ?></td>
                    <td><?= e($ls['lesson_title']) ?></td>
                    <td class="small">
                        <span class="badge badge-soft-muted"><?= strtoupper(e($ls['lesson_type'])) ?></span>
                        <span class="text-muted"><?= e(mb_strimwidth($ls['content_url'], 0, 50, '...')) ?></span>
                    </td>
                    <td class="small text-muted"><?= e($ls['duration'] ?: '-') ?></td>
                    <td><?= $ls['is_free_preview'] ? '<span class="badge badge-soft-success">Free Preview</span>' : '<span class="badge badge-soft-warning">Enrolled Only</span>' ?></td>
                    <td>
                        <a href="?url=adminDeleteLesson&id=<?= (int)$ls['id'] ?>&course_id=<?= (int)$course['id'] ?>" class="btn btn-sm btn-soft-danger" onclick="return confirm('Delete this lesson?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Lesson Modal -->
<div class="modal fade" id="lessonModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="?url=adminAddLesson" method="POST" enctype="multipart/form-data" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="course_id" value="<?= (int)$course['id'] ?>">
            <div class="modal-header"><h5 class="modal-title">Add Lesson</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3 p-4">
                <div class="col-12"><label class="form-label small">Lesson Title *</label><input type="text" name="lesson_title" class="form-control" placeholder="e.g. Chapter 1: Introduction" required></div>
                <div class="col-md-6">
                    <label class="form-label small">Type</label>
                    <select name="lesson_type" class="form-select">
                        <option value="video">Video</option>
                        <option value="pdf">PDF Notes</option>
                        <option value="link">External Link</option>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label small">Duration</label><input type="text" name="duration" class="form-control" placeholder="e.g. 25 mins"></div>
                <div class="col-12"><label class="form-label small">Upload Video / PDF File (Optional)</label><input type="file" name="lesson_file" class="form-control"></div>
                <div class="col-12"><label class="form-label small">OR Paste Video / YouTube / PDF Link *</label><input type="url" name="content_url" class="form-control" placeholder="https://youtube.com/watch?v=... or https://..."></div>
                <div class="col-md-6"><label class="form-label small">Order</label><input type="number" name="display_order" class="form-control" value="<?= count($lessons ?? []) + 1 ?>"></div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_free_preview" id="ls_free">
                        <label class="form-check-label small" for="ls_free">Free Preview (Public)</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Add Lesson</button></div>
        </form>
    </div>
</div>
<?php else: ?>
<script>
let lessonIdx = 0;
function addInitialLessonRow() {
    const i = lessonIdx++;
    const html = `
    <div class="card-muted p-3" id="initLesson_${i}">
        <div class="row g-2 align-items-center">
            <div class="col-md-3"><input type="text" name="lessons[${i}][lesson_title]" class="form-control form-control-sm" placeholder="Lesson Title *" required></div>
            <div class="col-md-2">
                <select name="lessons[${i}][lesson_type]" class="form-select form-select-sm">
                    <option value="video">Video</option><option value="pdf">PDF</option><option value="link">Link</option>
                </select>
            </div>
            <div class="col-md-4"><input type="url" name="lessons[${i}][content_url]" class="form-control form-control-sm" placeholder="Video / PDF URL *" required></div>
            <div class="col-md-2"><input type="text" name="lessons[${i}][duration]" class="form-control form-control-sm" placeholder="Duration"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-soft-danger" onclick="document.getElementById('initLesson_${i}').remove()"><i class="fa-solid fa-trash"></i></button></div>
        </div>
    </div>`;
    document.getElementById('initialLessonsWrap').insertAdjacentHTML('beforeend', html);
}
</script>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
