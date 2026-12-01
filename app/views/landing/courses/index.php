<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
    <title>Courses — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page">
    <?php include __DIR__ . '/../../partials/navbar.php'; ?>

    <section class="landing-section">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <span class="badge badge-soft-warning mb-2">Courses</span>
                    <h2 class="section-heading">All Courses & Video Lectures</h2>
                    <p class="section-sub mb-0">Learn at your own pace with structured courses from our expert teachers.</p>
                </div>
                <a href="?url=signup" class="btn btn-primary btn-sm">Admission Enquiry</a>
            </div>

            <div class="row g-3">
                <?php if (empty($courses)): ?>
                    <div class="col-12"><div class="card p-5 text-center text-muted">No courses available yet.</div></div>
                <?php endif; ?>
                <?php foreach (($courses ?? []) as $c): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <?php if (!empty($c['thumbnail'])): ?>
                                <img src="<?= e($c['thumbnail']) ?>" alt="<?= e($c['course_name']) ?>" class="img-fluid mb-3" style="border-radius:12px;height:185px;width:100%;object-fit:cover;">
                            <?php endif; ?>
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge badge-soft-info"><?= e($c['class'] ?: 'All') ?></span>
                                <span class="badge badge-soft-muted"><?= e($c['category'] ?: 'Course') ?></span>
                            </div>
                            <h5 class="mb-1" style="font-size:1.05rem;"><?= e($c['course_name']) ?></h5>
                            <div class="small text-muted mb-2"><?= e($c['teacher_name'] ?? '') ?></div>
                            <p class="small text-muted mb-3"><?= e(mb_strimwidth($c['description'] ?? '', 0, 100, '...')) ?></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3" style="border-top:1px solid var(--divider-color);">
                            <?php if (in_array((int)$c['id'], $enrolledCourseIds ?? [], true)): ?>
                                <span class="badge badge-soft-success"><i class="fa-solid fa-check me-1"></i>Purchased</span>
                                <a href="?url=course-details&id=<?= (int)$c['id'] ?>" class="btn btn-primary btn-sm">Continue Learning</a>
                            <?php else: ?>
                                <span style="color:var(--brand-primary);">₹<?= number_format((float)($c['price'] ?? 0), 0) ?></span>
                                <a href="?url=course-details&id=<?= (int)$c['id'] ?>" class="btn btn-primary btn-sm">View Course</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../../partials/footer.php'; ?>
    <?php include __DIR__ . '/../../partials/footer-links.php'; ?>
</body>
</html>
