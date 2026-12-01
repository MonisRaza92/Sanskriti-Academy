<?php
$pageTitle = 'Institute Settings';
$pageSubtitle = 'Customize institute name, logos, theme colors, contacts, social media, and homepage content.';
include __DIR__ . '/../layout/header.php';
?>

<div class="card p-4">
    <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-general" type="button">Branding & Logo</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-contact" type="button">Contacts & WhatsApp</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-social" type="button">Social Media</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-homepage" type="button">Hero & About</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-theme" type="button">Theme & SEO</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-payments" type="button">Payment Gateways & Webhooks</button></li>
    </ul>

    <div class="tab-content">
        <!-- General & Branding -->
        <div class="tab-pane fade show active" id="tab-general">
            <form action="?url=adminSaveSettings" method="POST" enctype="multipart/form-data">
                <?= Security::csrfField() ?>
                <input type="hidden" name="setting_group" value="general">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Institute Name</label>
                        <input type="text" name="settings[institute_name]" class="form-control" value="<?= e($settings['institute_name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tagline</label>
                        <input type="text" name="settings[institute_tagline]" class="form-control" value="<?= e($settings['institute_tagline'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Header Logo</label>
                        <input type="file" name="header_logo" class="form-control" accept="image/*">
                        <?php if (!empty($settings['header_logo'])): ?>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <img src="<?= e($settings['header_logo']) ?>" class="rounded p-1" style="max-height:42px; background:var(--surface-muted);">
                                <label class="small text-danger mb-0"><input type="checkbox" name="remove_header_logo" value="1"> Remove</label>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Footer Logo</label>
                        <input type="file" name="footer_logo" class="form-control" accept="image/*">
                        <?php if (!empty($settings['footer_logo'])): ?>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <img src="<?= e($settings['footer_logo']) ?>" class="rounded p-1" style="max-height:42px; background:var(--surface-muted);">
                                <label class="small text-danger mb-0"><input type="checkbox" name="remove_footer_logo" value="1"> Remove</label>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Favicon</label>
                        <input type="file" name="favicon" class="form-control" accept="image/*,.ico">
                        <?php if (!empty($settings['favicon'])): ?>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <img src="<?= e($settings['favicon']) ?>" class="rounded p-1" style="max-height:32px; background:var(--surface-muted);">
                                <label class="small text-danger mb-0"><input type="checkbox" name="remove_favicon" value="1"> Remove</label>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Footer Copyright Text</label>
                        <input type="text" name="settings[footer_copyright]" class="form-control" value="<?= e($settings['footer_copyright'] ?? '') ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4"><i class="fa-solid fa-save me-1"></i> Save Branding</button>
            </form>
        </div>

        <!-- Contact & WhatsApp -->
        <div class="tab-pane fade" id="tab-contact">
            <form action="?url=adminSaveSettings" method="POST">
                <?= Security::csrfField() ?>
                <input type="hidden" name="setting_group" value="contact">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Primary Phone</label><input type="text" name="settings[phone_1]" class="form-control" value="<?= e($settings['phone_1'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Secondary Phone</label><input type="text" name="settings[phone_2]" class="form-control" value="<?= e($settings['phone_2'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">WhatsApp Number (e.g. 917503287067)</label><input type="text" name="settings[whatsapp_number]" class="form-control" value="<?= e($settings['whatsapp_number'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Support Email</label><input type="email" name="settings[contact_email]" class="form-control" value="<?= e($settings['contact_email'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Office Hours</label><input type="text" name="settings[office_hours]" class="form-control" value="<?= e($settings['office_hours'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Google Maps Link</label><input type="url" name="settings[maps_url]" class="form-control" value="<?= e($settings['maps_url'] ?? '') ?>"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Institute Address</label><textarea name="settings[address]" class="form-control" rows="2"><?= e($settings['address'] ?? '') ?></textarea></div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="settings[whatsapp_enabled]" value="1" id="waSwitch" <?= ($settings['whatsapp_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" for="waSwitch">Show Floating WhatsApp Chat Button on Website</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4"><i class="fa-solid fa-save me-1"></i> Save Contacts</button>
            </form>
        </div>

        <!-- Social Media -->
        <div class="tab-pane fade" id="tab-social">
            <form action="?url=adminSaveSettings" method="POST">
                <?= Security::csrfField() ?>
                <input type="hidden" name="setting_group" value="social">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label small fw-semibold"><i class="fab fa-instagram me-1"></i> Instagram URL</label><input type="url" name="settings[instagram_url]" class="form-control" value="<?= e($settings['instagram_url'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold"><i class="fab fa-youtube me-1"></i> YouTube URL</label><input type="url" name="settings[youtube_url]" class="form-control" value="<?= e($settings['youtube_url'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold"><i class="fab fa-facebook me-1"></i> Facebook URL</label><input type="url" name="settings[facebook_url]" class="form-control" value="<?= e($settings['facebook_url'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold"><i class="fab fa-telegram me-1"></i> Telegram URL</label><input type="url" name="settings[telegram_url]" class="form-control" value="<?= e($settings['telegram_url'] ?? '') ?>"></div>
                </div>
                <button type="submit" class="btn btn-primary mt-4"><i class="fa-solid fa-save me-1"></i> Save Social Links</button>
            </form>
        </div>

        <!-- Homepage Hero & About -->
        <div class="tab-pane fade" id="tab-homepage">
            <form action="?url=adminSaveSettings" method="POST" enctype="multipart/form-data">
                <?= Security::csrfField() ?>
                <input type="hidden" name="setting_group" value="homepage">
                <div class="row g-3">
                    <div class="col-12"><label class="form-label small fw-semibold">Hero Headline</label><input type="text" name="settings[hero_title]" class="form-control" value="<?= e($settings['hero_title'] ?? '') ?>"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Hero Subtitle</label><textarea name="settings[hero_subtitle]" class="form-control" rows="2"><?= e($settings['hero_subtitle'] ?? '') ?></textarea></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Hero CTA Button Text</label><input type="text" name="settings[hero_cta_text]" class="form-control" value="<?= e($settings['hero_cta_text'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Hero CTA Button Link</label><input type="text" name="settings[hero_cta_link]" class="form-control" value="<?= e($settings['hero_cta_link'] ?? '') ?>"></div>
                    <div class="col-12"><div class="ui-divider"></div></div>
                    <div class="col-12"><label class="form-label small fw-semibold">About Section Title</label><input type="text" name="settings[about_title]" class="form-control" value="<?= e($settings['about_title'] ?? '') ?>"></div>
                    <div class="col-12"><label class="form-label small fw-semibold">About Description</label><textarea name="settings[about_description]" class="form-control" rows="3"><?= e($settings['about_description'] ?? '') ?></textarea></div>
                </div>
                <button type="submit" class="btn btn-primary mt-4"><i class="fa-solid fa-save me-1"></i> Save Homepage Content</button>
            </form>
        </div>

        <!-- Theme & SEO -->
        <div class="tab-pane fade" id="tab-theme">
            <form action="?url=adminSaveSettings" method="POST">
                <?= Security::csrfField() ?>
                <input type="hidden" name="setting_group" value="seo">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Primary Theme Color (Live CSS Variable)</label>
                        <input type="color" name="settings[primary_color]" class="form-control form-control-color" value="<?= e($settings['primary_color'] ?? '#e11d48') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Secondary Theme Color (Live CSS Variable)</label>
                        <input type="color" name="settings[secondary_color]" class="form-control form-control-color" value="<?= e($settings['secondary_color'] ?? '#0f172a') ?>">
                    </div>
                    <div class="col-12"><label class="form-label small fw-semibold">SEO Meta Description</label><textarea name="settings[meta_description]" class="form-control" rows="2"><?= e($settings['meta_description'] ?? '') ?></textarea></div>
                    <div class="col-12"><label class="form-label small fw-semibold">SEO Meta Keywords</label><input type="text" name="settings[meta_keywords]" class="form-control" value="<?= e($settings['meta_keywords'] ?? '') ?>"></div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="settings[maintenance_mode]" value="1" id="maintSwitch" <?= ($settings['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-semibold" style="color: var(--status-danger-text);" for="maintSwitch">Enable Maintenance Mode (Visitors see maintenance notice; Admins can still access)</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4"><i class="fa-solid fa-save me-1"></i> Save Theme & SEO</button>
            </form>
        </div>

        <!-- Payment Gateways & Webhook Setup Guide -->
        <div class="tab-pane fade" id="tab-payments">
            <?php
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $baseUrl = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'sanskriti.test') . rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
            ?>
            <form action="?url=adminSaveSettings" method="POST">
                <?= Security::csrfField() ?>
                <input type="hidden" name="setting_group" value="payment">

                <div class="row g-3">
                    <!-- Razorpay -->
                    <div class="col-lg-6">
                        <div class="card-muted p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">1. Razorpay</h6>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="settings[pg_razorpay_enabled]" value="1" <?= ($settings['pg_razorpay_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-4"><select name="settings[pg_razorpay_mode]" class="form-select form-select-sm"><option value="test" <?= ($settings['pg_razorpay_mode'] ?? '') === 'test' ? 'selected' : '' ?>>Test</option><option value="live" <?= ($settings['pg_razorpay_mode'] ?? '') === 'live' ? 'selected' : '' ?>>Live</option></select></div>
                                <div class="col-md-8"><input type="text" name="settings[pg_razorpay_key_id]" class="form-control form-control-sm" placeholder="Key ID (rzp_test_...)" value="<?= e($settings['pg_razorpay_key_id'] ?? '') ?>"></div>
                                <div class="col-md-6"><input type="password" name="settings[pg_razorpay_key_secret]" class="form-control form-control-sm" placeholder="Key Secret" value="<?= e($settings['pg_razorpay_key_secret'] ?? '') ?>"></div>
                                <div class="col-md-6"><input type="password" name="settings[pg_razorpay_webhook_secret]" class="form-control form-control-sm" placeholder="Webhook Secret" value="<?= e($settings['pg_razorpay_webhook_secret'] ?? '') ?>"></div>
                            </div>
                            <div class="mt-2 small text-muted">
                                <div>Webhook URL: <code><?= e($baseUrl) ?>/?url=paymentWebhook&gateway=razorpay</code></div>
                                <div>Guide: Razorpay Dashboard -> Account & Settings -> API Keys -> Generate Key; Webhooks -> Add URL -> Event: <code>payment.captured</code>.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Cashfree -->
                    <div class="col-lg-6">
                        <div class="card-muted p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">2. Cashfree</h6>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="settings[pg_cashfree_enabled]" value="1" <?= ($settings['pg_cashfree_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-4"><select name="settings[pg_cashfree_mode]" class="form-select form-select-sm"><option value="sandbox" <?= ($settings['pg_cashfree_mode'] ?? '') === 'sandbox' ? 'selected' : '' ?>>Sandbox</option><option value="production" <?= ($settings['pg_cashfree_mode'] ?? '') === 'production' ? 'selected' : '' ?>>Production</option></select></div>
                                <div class="col-md-8"><input type="text" name="settings[pg_cashfree_app_id]" class="form-control form-control-sm" placeholder="App ID" value="<?= e($settings['pg_cashfree_app_id'] ?? '') ?>"></div>
                                <div class="col-md-6"><input type="password" name="settings[pg_cashfree_secret_key]" class="form-control form-control-sm" placeholder="Secret Key" value="<?= e($settings['pg_cashfree_secret_key'] ?? '') ?>"></div>
                                <div class="col-md-6"><input type="password" name="settings[pg_cashfree_webhook_secret]" class="form-control form-control-sm" placeholder="Webhook Secret" value="<?= e($settings['pg_cashfree_webhook_secret'] ?? '') ?>"></div>
                            </div>
                            <div class="mt-2 small text-muted">
                                <div>Webhook URL: <code><?= e($baseUrl) ?>/?url=paymentWebhook&gateway=cashfree</code></div>
                                <div>Guide: Cashfree Dashboard -> Developers -> Payment Gateway -> API Keys & Webhooks -> Event: <code>PAYMENT_SUCCESS_WEBHOOK</code>.</div>
                            </div>
                        </div>
                    </div>

                    <!-- PhonePe -->
                    <div class="col-lg-6">
                        <div class="card-muted p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">3. PhonePe</h6>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="settings[pg_phonepe_enabled]" value="1" <?= ($settings['pg_phonepe_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-4"><select name="settings[pg_phonepe_mode]" class="form-select form-select-sm"><option value="sandbox" <?= ($settings['pg_phonepe_mode'] ?? '') === 'sandbox' ? 'selected' : '' ?>>Sandbox</option><option value="production" <?= ($settings['pg_phonepe_mode'] ?? '') === 'production' ? 'selected' : '' ?>>Production</option></select></div>
                                <div class="col-md-8"><input type="text" name="settings[pg_phonepe_merchant_id]" class="form-control form-control-sm" placeholder="Merchant ID" value="<?= e($settings['pg_phonepe_merchant_id'] ?? '') ?>"></div>
                                <div class="col-md-8"><input type="password" name="settings[pg_phonepe_salt_key]" class="form-control form-control-sm" placeholder="Salt Key" value="<?= e($settings['pg_phonepe_salt_key'] ?? '') ?>"></div>
                                <div class="col-md-4"><input type="text" name="settings[pg_phonepe_salt_index]" class="form-control form-control-sm" placeholder="Salt Index (1)" value="<?= e($settings['pg_phonepe_salt_index'] ?? '1') ?>"></div>
                            </div>
                            <div class="mt-2 small text-muted">
                                <div>Webhook URL: <code><?= e($baseUrl) ?>/?url=paymentWebhook&gateway=phonepe</code></div>
                                <div>Guide: PhonePe Business Dashboard -> Developer Settings -> Copy Merchant ID, Salt Key & Salt Index; add Callback/Webhook URL.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Paytm -->
                    <div class="col-lg-6">
                        <div class="card-muted p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">4. Paytm</h6>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="settings[pg_paytm_enabled]" value="1" <?= ($settings['pg_paytm_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-4"><select name="settings[pg_paytm_mode]" class="form-select form-select-sm"><option value="staging" <?= ($settings['pg_paytm_mode'] ?? '') === 'staging' ? 'selected' : '' ?>>Staging</option><option value="production" <?= ($settings['pg_paytm_mode'] ?? '') === 'production' ? 'selected' : '' ?>>Production</option></select></div>
                                <div class="col-md-8"><input type="text" name="settings[pg_paytm_mid]" class="form-control form-control-sm" placeholder="Merchant ID (MID)" value="<?= e($settings['pg_paytm_mid'] ?? '') ?>"></div>
                                <div class="col-md-6"><input type="password" name="settings[pg_paytm_merchant_key]" class="form-control form-control-sm" placeholder="Merchant Key" value="<?= e($settings['pg_paytm_merchant_key'] ?? '') ?>"></div>
                                <div class="col-md-6"><input type="text" name="settings[pg_paytm_website]" class="form-control form-control-sm" placeholder="Website (WEBSTAGING / DEFAULT)" value="<?= e($settings['pg_paytm_website'] ?? 'WEBSTAGING') ?>"></div>
                            </div>
                            <div class="mt-2 small text-muted">
                                <div>Webhook URL: <code><?= e($baseUrl) ?>/?url=paymentWebhook&gateway=paytm</code></div>
                                <div>Guide: Paytm Dashboard -> Developer Settings -> API Keys -> Copy MID & Merchant Key; Webhook -> Payment Notification URL.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-4"><i class="fa-solid fa-save me-1"></i> Save Payment Gateways</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
