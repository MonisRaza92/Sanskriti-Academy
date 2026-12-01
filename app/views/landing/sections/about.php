<section class="landing-section landing-white-band mb-3 mb-md-4" id="about">
    <div class="container">
        <div class="row align-items-stretch g-3 g-md-4 g-lg-5">
            <div class="col-lg-6">
                <span class="badge badge-soft-warning mb-2">About Us</span>
                <h2 class="section-heading"><?= e(setting('about_title', 'About ' . setting('institute_name', 'Sanskriti Academy'))) ?></h2>
                <p class="section-sub mb-2"><?= e(setting('about_description', 'Sanskriti Academy is dedicated to delivering top-quality education in Commerce and Arts. We focus on result-oriented teaching with expert faculty.')) ?></p>
                <p class="text-muted small mb-3 mb-md-4" style="line-height:1.6;">
                    Our teaching methodology blends conceptual clarity, NCERT & reference mastery, weekly practice tests, and transparent parent-teacher communication so every learner performs at their best.
                </p>

                <div class="row g-2 g-md-3 mb-3 mb-md-4">
                    <div class="col-6">
                        <div class="card-muted p-3 h-100">
                            <div class="mb-1" style="color:var(--brand-primary);"><i class="fa-solid fa-chalkboard-user"></i></div>
                            <div class="small mb-1" style="color:var(--brand-secondary);">Experienced Faculty</div>
                            <div class="text-muted" style="font-size:0.74rem;line-height:1.35;">Dedicated mentors for Class 9–12, Commerce & Arts</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card-muted p-3 h-100">
                            <div class="mb-1" style="color:var(--brand-primary);"><i class="fa-solid fa-chart-line"></i></div>
                            <div class="small mb-1" style="color:var(--brand-secondary);">Regular Mock Tests</div>
                            <div class="text-muted" style="font-size:0.74rem;line-height:1.35;">Weekly chapter tests & full-syllabus board practice</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card-muted p-3 h-100">
                            <div class="mb-1" style="color:var(--brand-primary);"><i class="fa-solid fa-book-open"></i></div>
                            <div class="small mb-1" style="color:var(--brand-secondary);">Structured Notes</div>
                            <div class="text-muted" style="font-size:0.74rem;line-height:1.35;">Easy-to-revise chapter notes & online assignments</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card-muted p-3 h-100">
                            <div class="mb-1" style="color:var(--brand-primary);"><i class="fa-solid fa-user-shield"></i></div>
                            <div class="small mb-1" style="color:var(--brand-secondary);">Parent Tracking</div>
                            <div class="text-muted" style="font-size:0.74rem;line-height:1.35;">Live attendance, test scores & fee updates online</div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-sm-flex">
                    <a href="?url=signup" class="btn btn-primary">Apply for Admission <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="?url=courses" class="btn btn-soft">Explore Courses</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="landing-about-wrap h-100">
                    <img src="assets/images/Students/51df12ccb1bb085b1da5a0a3fc1f2889.jpg" alt="Students" class="img-fluid landing-about-img landing-img-lg">
                </div>
            </div>
        </div>
    </div>
</section>
