<section class="landing-section pt-2" id="teachers">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge badge-soft-info mb-2">Faculty</span>
            <h2 class="section-heading">Meet Our Expert Teachers</h2>
            <p class="section-sub">Dedicated mentors guiding every student personally.</p>
        </div>

        <div class="row g-3">
            <?php foreach (($landingTeachers ?? []) as $t): ?>
            <div class="col-lg-6">
                <div class="card p-4 h-100">
                    <div class="row align-items-center g-3">
                        <div class="col-sm-4 text-center">
                            <img src="<?= e($t['photo'] ?: 'assets/images/Icons/user.webp') ?>" alt="<?= e($t['name']) ?>" class="img-fluid" style="border-radius:var(--radius-xl);height:160px;width:100%;object-fit:cover;">
                        </div>
                        <div class="col-sm-8">
                            <span class="badge badge-soft-muted mb-1"><?= e($t['designation']) ?></span>
                            <h5 class="mb-1"><?= e($t['name']) ?></h5>
                            <?php if (!empty($t['qualification'])): ?>
                                <div class="small mb-1" style="color:var(--brand-primary);"><?= e($t['qualification']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($t['experience'])): ?>
                                <div class="small text-muted mb-2"><?= e($t['experience']) ?> • <?= e($t['subject']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($t['bio'])): ?>
                                <p class="small text-muted mb-0"><?= e($t['bio']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
