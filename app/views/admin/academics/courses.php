<?php
$pageTitle = 'Manage Courses';
$pageSubtitle = 'View all courses, lesson counts, full details popup, and edit curriculum.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">All Courses (<?= (int)($totalCourses ?? count($courses)) ?>)</h6>
        <a href="?url=adminCourseForm" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Add Course
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Class / Category</th>
                    <th>Lessons</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($courses)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No courses uploaded yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($courses as $c):
                $cid = (int)$c['id'];
                $courseLessons = $lessonsByCourse[$cid] ?? [];
                $lCount = count($courseLessons);
            ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <?php if (!empty($c['thumbnail'])): ?>
                                <img src="<?= e($c['thumbnail']) ?>" class="rounded object-fit-cover" style="width:52px;height:38px;border-radius:10px;">
                            <?php endif; ?>
                            <div>
                                <div><?= e($c['course_name']) ?></div>
                                <small class="text-muted"><?= e($c['teacher_name'] ?: '-') ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-soft-info"><?= e($c['class'] ?: 'All') ?></span>
                        <span class="badge badge-soft-muted"><?= e($c['category'] ?: 'General') ?></span>
                    </td>
                    <td>
                        <span class="badge badge-soft-info"><?= $lCount ?> Lesson(s)</span>
                    </td>
                    <td>₹<?= number_format((float)($c['price'] ?? 0), 2) ?></td>
                    <td class="text-nowrap">
                        <button type="button" class="btn btn-sm btn-soft me-1" onclick='openCourseDetailsModal(<?= json_encode(["course" => $c, "lessons" => $courseLessons], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' title="View Full Details & Lessons">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        <a href="?url=adminCourseForm&id=<?= $cid ?>" class="btn btn-sm btn-soft me-1" title="Edit Course & Lessons">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <a href="?url=deleteCourse&id=<?= $cid ?>" class="btn btn-sm btn-soft-danger" onclick="return confirm('Delete this course?')" title="Delete">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- View Full Course Details & Lessons Popup Modal -->
<div class="modal fade" id="courseDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cd_title">Course Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-4" id="cd_thumb_wrap"></div>
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap gap-2 mb-2" id="cd_badges"></div>
                        <p class="small text-muted mb-2" id="cd_teacher"></p>
                        <p class="small mb-2" id="cd_desc"></p>
                        <div style="color:var(--brand-primary);" id="cd_price"></div>
                    </div>
                </div>
                <div class="ui-divider"></div>
                <h6 class="mb-3">Lessons (<span id="cd_lesson_count">0</span>)</h6>
                <div id="cd_lessons_list" class="d-flex flex-column gap-2"></div>
            </div>
            <div class="modal-footer">
                <a href="#" id="cd_edit_link" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen me-1"></i> Edit Course & Lessons</a>
            </div>
        </div>
    </div>
</div>

<script>
function openCourseDetailsModal(payload) {
    const c = payload.course || {};
    const lessons = payload.lessons || [];
    document.getElementById('cd_title').innerText = c.course_name || 'Course Details';
    document.getElementById('cd_teacher').innerText = 'Instructor: ' + (c.teacher_name || 'Not specified');
    document.getElementById('cd_desc').innerText = c.description || 'No description provided.';
    document.getElementById('cd_price').innerText = 'Price: ₹' + (parseFloat(c.price || 0).toFixed(2));
    document.getElementById('cd_edit_link').href = '?url=adminCourseForm&id=' + c.id;

    document.getElementById('cd_badges').innerHTML =
        `<span class="badge badge-soft-info">${c.class || 'All'}</span>` +
        `<span class="badge badge-soft-muted">${c.category || 'General'}</span>` +
        `<span class="badge badge-soft-muted">${(c.file_type || 'video').toUpperCase()}</span>`;

    const thumbWrap = document.getElementById('cd_thumb_wrap');
    thumbWrap.innerHTML = c.thumbnail
        ? `<img src="${c.thumbnail}" class="img-fluid" style="border-radius:12px;width:100%;max-height:150px;object-fit:cover;">`
        : `<div class="card-muted p-4 text-center text-muted small">No Thumbnail</div>`;

    document.getElementById('cd_lesson_count').innerText = lessons.length;
    const list = document.getElementById('cd_lessons_list');
    if (!lessons.length) {
        list.innerHTML = '<div class="text-muted small">No lessons added yet.</div>';
    } else {
        list.innerHTML = lessons.map((ls, idx) => `
            <div class="card-muted p-3 d-flex justify-content-between align-items-center">
                <div class="small">
                    <span class="badge badge-soft-muted me-2">#${idx + 1}</span>
                    <span>${ls.lesson_title}</span>
                    ${ls.duration ? `<span class="text-muted ms-2">(${ls.duration})</span>` : ''}
                </div>
                <div>
                    <span class="badge ${parseInt(ls.is_free_preview) === 1 ? 'badge-soft-success' : 'badge-soft-warning'} me-2">
                        ${parseInt(ls.is_free_preview) === 1 ? 'Free Preview' : 'Enrolled'}
                    </span>
                    <a href="${ls.content_url}" target="_blank" class="btn btn-sm btn-soft"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                </div>
            </div>
        `).join('');
    }
    new bootstrap.Modal(document.getElementById('courseDetailsModal')).show();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
