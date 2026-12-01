<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
    <title><?= e($course['course_name'] ?? 'Course Details') ?> — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page">
    <?php include __DIR__ . '/../../partials/navbar.php'; ?>

    <section class="landing-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="?url=courses" class="btn btn-soft btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to Courses</a>
                <?php if (!empty($isEnrolled)): ?>
                    <span class="badge badge-soft-success"><i class="fa-solid fa-circle-check me-1"></i>Purchased & Unlocked</span>
                <?php endif; ?>
            </div>

            <div class="card p-4 p-md-5 mb-4">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-6">
                        <div id="lessonPlayerWrap">
                            <?php if (!empty($course['thumbnail'])): ?>
                                <img src="<?= e($course['thumbnail']) ?>" alt="<?= e($course['course_name']) ?>" class="img-fluid" style="border-radius:var(--radius-xl);width:100%;max-height:360px;object-fit:cover;">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="d-flex gap-2 mb-2">
                            <span class="badge badge-soft-info"><?= e($course['class'] ?: 'All') ?></span>
                            <span class="badge badge-soft-muted"><?= e($course['category'] ?: 'Course') ?></span>
                        </div>
                        <h2 class="section-heading mb-2"><?= e($course['course_name']) ?></h2>
                        <div class="small text-muted mb-3">Instructor: <?= e($course['teacher_name'] ?: 'Expert Faculty') ?> • <?= count($lessons ?? []) ?> Lesson(s)</div>
                        <p class="section-sub mb-4"><?= nl2br(e($course['description'] ?? '')) ?></p>

                        <div class="card-muted p-3 mb-3 d-flex justify-content-between align-items-center">
                            <?php if (!empty($isEnrolled)): ?>
                                <div>
                                    <div class="small text-muted">Status</div>
                                    <div style="color:var(--status-success-text);">Purchased — Full Access Unlocked</div>
                                </div>
                                <a href="#curriculum" class="btn btn-primary">Watch Lessons</a>
                            <?php else: ?>
                                <div>
                                    <div class="small text-muted">Course Fee</div>
                                    <div style="font-size:1.4rem;color:var(--brand-primary);">₹<?= number_format((float)($course['price'] ?? 0), 0) ?></div>
                                </div>
                                <a href="?url=buy-course&course_id=<?= (int)$course['id'] ?>" class="btn btn-primary"><?= (float)$course['price'] <= 0 ? 'Enroll Free' : 'Buy Course Now' ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Multi-Lesson Curriculum -->
            <div class="card p-4" id="curriculum">
                <h5 class="mb-3">Course Lessons (<?= count($lessons ?? []) ?>)</h5>
                <?php if (empty($lessons)): ?>
                    <p class="text-muted small mb-0">No lessons added yet.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($lessons as $idx => $ls):
                            $canAccess = !empty($isEnrolled) || !empty($ls['is_free_preview']);
                        ?>
                        <div class="card-muted p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <span class="badge badge-soft-muted me-2">#<?= $idx + 1 ?></span>
                                <span><?= e($ls['lesson_title']) ?></span>
                                <?php if (!empty($ls['duration'])): ?><small class="text-muted ms-2">(<?= e($ls['duration']) ?>)</small><?php endif; ?>
                                <?php if (!empty($ls['is_free_preview'])): ?><span class="badge badge-soft-success ms-2">Free Preview</span><?php endif; ?>
                            </div>
                            <div>
                                <?php if ($canAccess): ?>
                                    <button type="button" class="btn btn-sm btn-primary" onclick='playLesson(<?= json_encode($ls, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                        <i class="fa-solid fa-play me-1"></i> Open
                                    </button>
                                <?php else: ?>
                                    <span class="badge badge-soft-warning"><i class="fa-solid fa-lock me-1"></i>Locked</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script>
    function playLesson(ls) {
        const wrap = document.getElementById('lessonPlayerWrap');
        const url = ls.content_url || '';
        if (ls.lesson_type === 'video') {
            if (url.includes('youtube.com/watch?v=') || url.includes('youtu.be/')) {
                let vid = url.includes('youtu.be/') ? url.split('youtu.be/')[1].split('?')[0] : new URL(url).searchParams.get('v');
                wrap.innerHTML = `<iframe width="100%" height="340" src="https://www.youtube.com/embed/${vid}" style="border-radius:16px;border:none;" allowfullscreen></iframe>`;
            } else {
                wrap.innerHTML = `<video width="100%" height="340" controls autoplay style="border-radius:16px;"><source src="${url}"></video>`;
            }
        } else {
            window.open(url, '_blank');
        }
        wrap.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    </script>

    <?php include __DIR__ . '/../../partials/footer.php'; ?>
    <?php include __DIR__ . '/../../partials/footer-links.php'; ?>
</body>
</html>
