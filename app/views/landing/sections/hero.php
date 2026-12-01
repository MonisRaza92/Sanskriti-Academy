<section class="landing-hero-band">
    <div class="container">
        <div class="row align-items-center g-3 g-lg-4">
            <div class="col-lg-6">
                <div class="hero-badge d-none d-md-inline-flex">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span><?= e(setting('institute_tagline', "Delhi's Trusted Coaching Academy")) ?></span>
                </div>
                <h1 class="hero-title"><?= e(setting('hero_title', 'Empowering Students for 100% Board & Competitive Success')) ?></h1>
                <p class="section-sub mb-3 mb-md-4"><?= e(setting('hero_subtitle', 'Expert faculty for Class 9–12, Commerce & Arts with structured notes, subject-wise batches, regular tests, and parent tracking.')) ?></p>
                <div class="d-grid gap-2 d-sm-flex mb-3 mb-md-4">
                    <a href="<?= e(setting('hero_cta_link', '?url=signup')) ?>" class="btn btn-primary"><?= e(setting('hero_cta_text', 'Apply for Admission')) ?> <i class="fa-solid fa-arrow-right"></i></a>
                    <?php if (!empty($landingClasses)): ?>
                        <a href="#classes" class="btn btn-soft">View Classes & Batches</a>
                    <?php else: ?>
                        <a href="#enquiry" class="btn btn-soft">Request a Call Back</a>
                    <?php endif; ?>
                </div>
                <div class="hero-trust-list">
                    <span><i class="fa-solid fa-circle-check me-1" style="color:var(--brand-primary);"></i> Subject-Wise Batches</span>
                    <span><i class="fa-solid fa-circle-check me-1" style="color:var(--brand-primary);"></i> Parent & Student Portals</span>
                    <span><i class="fa-solid fa-circle-check me-1" style="color:var(--brand-primary);"></i> Weekly Mock Tests</span>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-3 mt-lg-0">
                <img src="assets/images/Section/hero-img.png" alt="<?= e(setting('institute_name', 'Sanskriti Academy')) ?>" class="img-fluid hero-img landing-img-lg">
            </div>
        </div>
    </div>
</section>
