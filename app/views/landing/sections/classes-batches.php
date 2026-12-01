<?php if (!empty($landingClasses)): ?>
<section class="landing-section" id="classes">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="section-heading">Classes & Subjects We Offer</h2>
                <p class="section-sub mb-0">Explore our academic classes and subjects. Enquire or register to view available batch timings.</p>
            </div>
            <a href="?url=signup" class="btn btn-primary btn-sm">Enquire / Register Now</a>
        </div>

        <div class="row g-3">
            <?php foreach (($landingClasses ?? []) as $cls):
                $clsSubjects = array_filter($landingSubjects ?? [], fn($s) => (int)$s['class_id'] === (int)$cls['id']);
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge badge-soft-info mb-2"><?= e($cls['class_name']) ?></span>
                        <p class="text-muted small mb-3"><?= e($cls['description'] ?: 'Structured classroom & test program') ?></p>

                        <?php if (!empty($clsSubjects)): ?>
                        <div class="mb-2">
                            <div class="small text-muted mb-2">Subjects:</div>
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach ($clsSubjects as $sub): ?>
                                    <span class="badge badge-soft-muted"><?= e($sub['subject_name']) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <a href="?url=signup" class="btn btn-soft btn-sm w-100 mt-3">Join <?= e($cls['class_name']) ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
