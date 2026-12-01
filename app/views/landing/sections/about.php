<section class="landing-section pt-2" id="about">
    <div class="container">
        <div class="card p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="badge badge-soft-warning mb-2">About Us</span>
                    <h2 class="section-heading"><?= e(setting('about_title', 'About ' . setting('institute_name', 'Sanskriti Academy'))) ?></h2>
                    <p class="section-sub mb-4"><?= e(setting('about_description', 'Sanskriti Academy is dedicated to delivering top-quality education in Commerce and Arts. We focus on result-oriented teaching with expert faculty.')) ?></p>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card-muted p-3">
                                <div class="mb-1" style="color:var(--brand-primary);"><i class="fa-solid fa-chalkboard-user"></i></div>
                                <div class="small">Experienced Faculty</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card-muted p-3">
                                <div class="mb-1" style="color:var(--brand-primary);"><i class="fa-solid fa-chart-line"></i></div>
                                <div class="small">Regular Mock Tests</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="assets/images/Students/51df12ccb1bb085b1da5a0a3fc1f2889.jpg" alt="Students" class="img-fluid" style="border-radius:var(--radius-xl);max-height:340px;object-fit:cover;width:100%;">
                </div>
            </div>
        </div>
    </div>
</section>
