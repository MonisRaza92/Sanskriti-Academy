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
                    <li><a href="?url=courses">Courses</a></li>
                    <li><a href="?url=notes">Notes</a></li>
                    <li><a href="?url=blogs">Blogs</a></li>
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
        <div class="text-center small text-white-50">
            <?= e(setting('footer_copyright', '© ' . date('Y') . ' ' . setting('institute_name', 'Sanskriti Academy') . '. All Rights Reserved.')) ?>
        </div>
    </div>
</footer>

<?php if (setting('whatsapp_enabled', '1') === '1' && setting('whatsapp_number')): ?>
<a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', setting('whatsapp_number'))) ?>" target="_blank"
   title="Chat on WhatsApp"
   style="position:fixed;bottom:22px;right:22px;z-index:9999;background:#25D366;color:#fff;width:52px;height:52px;border-radius:9999px;display:flex;align-items:center;justify-content:center;font-size:26px;text-decoration:none;">
   <i class="fab fa-whatsapp"></i>
</a>
<?php endif; ?>
