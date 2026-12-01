<?php if (!empty($courses)): ?>
<section class="landing-section pt-2" id="courses">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-heading">Featured Courses</h2>
                <p class="section-sub mb-0">Learn anytime with structured video courses and study materials.</p>
            </div>
            <a href="?url=courses" class="btn btn-soft btn-sm">View All Courses</a>
        </div>

        <div class="row g-3">
            <?php foreach (array_slice($courses, 0, 3) as $c): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card p-3 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <?php if (!empty($c['thumbnail'])): ?>
                            <img src="<?= e($c['thumbnail']) ?>" alt="<?= e($c['course_name']) ?>" class="img-fluid mb-3" style="border-radius:12px;height:180px;width:100%;object-fit:cover;">
                        <?php endif; ?>
                        <div class="d-flex gap-2 mb-2">
                            <span class="badge badge-soft-info"><?= e($c['class'] ?: 'All') ?></span>
                            <span class="badge badge-soft-muted"><?= e($c['category'] ?: 'Course') ?></span>
                        </div>
                        <h5 class="mb-1" style="font-size:1.05rem;"><?= e($c['course_name']) ?></h5>
                        <p class="text-muted small mb-3"><?= e(mb_strimwidth($c['description'] ?? '', 0, 90, '...')) ?></p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2" style="border-top:1px solid var(--divider-color);">
                        <span style="color:var(--brand-primary);">₹<?= number_format((float)($c['price'] ?? 0), 0) ?></span>
                        <a href="?url=course-details&id=<?= (int)$c['id'] ?>" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
