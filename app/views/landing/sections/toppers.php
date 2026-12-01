<?php if (!empty($landingToppers)): ?>
<section class="landing-section pt-2" id="toppers">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge badge-soft-success mb-2">Our Results</span>
            <h2 class="section-heading">Toppers & Achievers</h2>
            <p class="section-sub">Consistent 100% results year after year.</p>
        </div>

        <div class="row g-3 justify-content-center">
            <?php foreach ($landingToppers as $tp): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card p-3 p-md-4 text-center h-100">
                    <img src="<?= e($tp['photo'] ?: 'assets/images/Icons/user.webp') ?>" alt="<?= e($tp['student_name']) ?>" class="rounded-circle mx-auto mb-3 object-fit-cover" style="width:76px;height:76px;">
                    <span class="badge badge-soft-warning mx-auto mb-2"><?= e($tp['score']) ?></span>
                    <h6 class="mb-1"><?= e($tp['student_name']) ?></h6>
                    <div class="small text-muted mb-2"><?= e($tp['class_name']) ?> • <?= e($tp['subject']) ?> (<?= e($tp['exam_year']) ?>)</div>
                    <?php if (!empty($tp['quote'])): ?>
                        <p class="small text-muted mb-0">"<?= e($tp['quote']) ?>"</p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
