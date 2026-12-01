<section class="landing-hero-band">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span><?= e(setting('institute_tagline', "Delhi's Trusted Coaching Academy")) ?></span>
                </div>
                <h1 class="hero-title"><?= e(setting('hero_title', 'Empowering Students for 100% Board & Competitive Success')) ?></h1>
                <p class="section-sub mb-4"><?= e(setting('hero_subtitle', 'Expert faculty for Class 9–12, Commerce & Arts with structured notes, subject-wise batches, regular tests, and parent tracking.')) ?></p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="<?= e(setting('hero_cta_link', '?url=signup')) ?>" class="btn btn-primary"><?= e(setting('hero_cta_text', 'Apply for Admission')) ?> <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    <a href="#classes" class="btn btn-soft">View Classes & Batches</a>
                </div>
                <div class="d-flex flex-wrap gap-3 text-muted small">
                    <span><i class="fa-solid fa-circle-check me-1" style="color:var(--brand-primary);"></i> Subject-Wise Batches</span>
                    <span><i class="fa-solid fa-circle-check me-1" style="color:var(--brand-primary);"></i> Parent & Student Portals</span>
                    <span><i class="fa-solid fa-circle-check me-1" style="color:var(--brand-primary);"></i> Weekly Mock Tests</span>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="assets/images/Section/hero-img.png" alt="<?= e(setting('institute_name', 'Sanskriti Academy')) ?>" class="img-fluid" style="max-height:380px;border-radius:var(--radius-xl);">
            </div>
        </div>
    </div>
</section>
