<?php if (!empty($landingTeachers)): ?>
<section class="landing-section pt-2" id="teachers">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge badge-soft-info mb-2">Faculty</span>
            <h2 class="section-heading">Meet Our Expert Teachers</h2>
            <p class="section-sub">Dedicated mentors guiding every student personally.</p>
        </div>

        <div class="row g-2 g-md-3 justify-content-center">
            <?php foreach ($landingTeachers as $t): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card overflow-hidden h-100 p-0">
                    <img src="<?= e($t['photo'] ?: 'assets/images/Icons/user.webp') ?>" alt="<?= e($t['name']) ?>" class="teacher-portrait-img">
                    <div class="p-2 p-md-3">
                        <?php if (!empty($t['designation'])): ?>
                            <span class="badge badge-soft-muted mb-1 mb-md-2"><?= e($t['designation']) ?></span>
                        <?php endif; ?>
                        <h5 class="mb-1" style="font-size:0.95rem;"><?= e($t['name']) ?></h5>
                        <?php if (!empty($t['qualification'])): ?>
                            <div class="mb-1" style="color:var(--brand-primary);font-size:0.72rem;line-height:1.35;"><?= e($t['qualification']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($t['experience']) || !empty($t['subject'])): ?>
                            <div class="text-muted mb-0" style="font-size:0.7rem;line-height:1.35;">
                                <?= e($t['experience'] ?? '') ?>
                                <?= (!empty($t['experience']) && !empty($t['subject'])) ? ' • ' : '' ?>
                                <?= e($t['subject'] ?? '') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
