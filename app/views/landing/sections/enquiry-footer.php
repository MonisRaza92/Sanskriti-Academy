<?php $enquiryFlash = Security::getFlash(); ?>
<section class="landing-section landing-white-band" id="enquiry">
    <div class="container">
        <div class="row align-items-center g-3 g-md-4">
                <div class="col-lg-5">
                    <span class="badge badge-soft-warning mb-2">Free Counselling</span>
                    <h2 class="section-heading">Request a Call Back</h2>
                    <p class="section-sub mb-3">Have questions about batches, timings, or fees? Leave your details or use the full Admission Enquiry form.</p>
                    <div class="d-flex flex-column gap-2 small text-muted mb-3">
                        <?php if (setting('office_hours')): ?><div><i class="fa-regular fa-clock me-2" style="color:var(--brand-primary);"></i><?= e(setting('office_hours')) ?></div><?php endif; ?>
                        <?php if (setting('phone_1')): ?><div><i class="fa-solid fa-phone me-2" style="color:var(--brand-primary);"></i><?= e(setting('phone_1')) ?> <?= setting('phone_2') ? ' / ' . e(setting('phone_2')) : '' ?></div><?php endif; ?>
                        <?php if (setting('contact_email')): ?><div><i class="fa-solid fa-envelope me-2" style="color:var(--brand-primary);"></i><?= e(setting('contact_email')) ?></div><?php endif; ?>
                        <?php if (setting('address')): ?><div><i class="fa-solid fa-location-dot me-2" style="color:var(--brand-primary);"></i><?= e(setting('address')) ?></div><?php endif; ?>
                    </div>
                    <a href="?url=signup" class="btn btn-soft btn-sm">Open Full Student / Parent Registration Form</a>
                </div>
                <div class="col-lg-7">
                    <div class="card-muted p-3 p-md-4">
                        <?php if (!empty($enquiryFlash)): ?>
                            <div class="alert alert-<?= e($enquiryFlash['type']) ?> mb-3"><?= e($enquiryFlash['message']) ?></div>
                        <?php endif; ?>
                        <form action="?url=submitEnquiry" method="POST" class="row g-2 g-md-3">
                            <?= Security::csrfField() ?>
                            <div class="col-md-6"><input type="text" name="name" class="form-control bg-white" placeholder="Student / Parent Name *" required></div>
                            <div class="col-md-6"><input type="tel" name="phone" class="form-control bg-white" placeholder="Phone / WhatsApp *" required></div>
                            <div class="col-md-6"><input type="email" name="email" class="form-control bg-white" placeholder="Email (Optional)"></div>
                            <div class="col-md-6"><input type="text" name="class_interested" class="form-control bg-white" placeholder="Class & Subject (e.g. Class 12 Economics)"></div>
                            <div class="col-12"><textarea name="message" class="form-control bg-white" rows="2" placeholder="Your query..."></textarea></div>
                            <div class="col-12"><button type="submit" class="btn btn-primary w-100">Submit Enquiry <i class="fa-solid fa-paper-plane ms-1"></i></button></div>
                        </form>
                    </div>
                </div>
            </div>
    </div>
</section>

<footer class="landing-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <?php if (setting('footer_logo', '') !== ''): ?>
                    <img src="<?= e(setting('footer_logo')) ?>" alt="<?= e(setting('institute_name', 'Sanskriti Academy')) ?>" class="mb-3" style="height:44px;border-radius:10px;">
                <?php else: ?>
                    <h5 class="text-white mb-3"><?= e(setting('institute_name', 'Sanskriti Academy')) ?></h5>
                <?php endif; ?>
                <p class="small text-white-50 mb-3"><?= e(setting('about_description', 'Dedicated to delivering top-quality education with experienced faculty.')) ?></p>
                <div class="d-flex gap-2">
                    <?php if (setting('instagram_url')): ?><a href="<?= e(setting('instagram_url')) ?>" target="_blank" class="social-pill"><i class="fab fa-instagram"></i></a><?php endif; ?>
                    <?php if (setting('youtube_url')): ?><a href="<?= e(setting('youtube_url')) ?>" target="_blank" class="social-pill"><i class="fab fa-youtube"></i></a><?php endif; ?>
                    <?php if (setting('facebook_url')): ?><a href="<?= e(setting('facebook_url')) ?>" target="_blank" class="social-pill"><i class="fab fa-facebook"></i></a><?php endif; ?>
                    <?php if (setting('telegram_url')): ?><a href="<?= e(setting('telegram_url')) ?>" target="_blank" class="social-pill"><i class="fab fa-telegram"></i></a><?php endif; ?>
                    <?php if (setting('whatsapp_number')): ?><a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', setting('whatsapp_number'))) ?>" target="_blank" class="social-pill"><i class="fab fa-whatsapp"></i></a><?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <h6 class="text-white mb-3">Quick Links</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="?url=">Home</a></li>
                    <li><a href="#classes">Classes & Batches</a></li>
                    <li><a href="?url=courses">Courses</a></li>
                    <li><a href="?url=notes">Notes</a></li>
                    <li><a href="?url=signup">Admission Enquiry</a></li>
                    <li><a href="?url=privacy-policy">Privacy Policy</a></li>
                    <li><a href="?url=terms-and-conditions">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="text-white mb-3">Contact Details</h6>
                <div class="small text-white-50 d-flex flex-column gap-2">
                    <?php if (setting('address')): ?><div>Address: <a href="<?= e(setting('maps_url', '#')) ?>" target="_blank"><?= e(setting('address')) ?></a></div><?php endif; ?>
                    <?php if (setting('phone_1')): ?><div>Phone: <a href="tel:<?= e(setting('phone_1')) ?>"><?= e(setting('phone_1')) ?></a></div><?php endif; ?>
                    <?php if (setting('contact_email')): ?><div>Email: <a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></div><?php endif; ?>
                    <?php if (setting('office_hours')): ?><div>Hours: <?= e(setting('office_hours')) ?></div><?php endif; ?>
                </div>
            </div>
        </div>
        <div class="my-4" style="height:1px;background:rgba(255,255,255,0.12);"></div>
        <?php
        $footerCopy = trim((string)setting('footer_copyright', ''));
        if ($footerCopy === '') {
            $footerCopy = '© ' . date('Y') . ' ' . setting('institute_name', 'Sanskriti Academy') . '. All Rights Reserved.';
        }
        ?>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start small text-white-50">
            <div><?= e($footerCopy) ?></div>
            <div>Designed &amp; Developed by <a href="https://arzaqinsights.com" target="_blank" rel="noopener noreferrer" style="color:#ffffff;">Arzaq Insights</a></div>
        </div>
    </div>
</footer>

<?php if (setting('whatsapp_enabled', '1') === '1' && setting('whatsapp_number')): ?>
<a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', setting('whatsapp_number'))) ?>" target="_blank"
   title="Chat on WhatsApp"
   class="landing-whatsapp-fab">
   <i class="fab fa-whatsapp"></i>
</a>
<?php endif; ?>
