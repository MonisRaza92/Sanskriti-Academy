<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
    <title>Privacy Policy — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page">
    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <section class="landing-section">
        <div class="container">
            <div class="card p-4 p-md-5">
                <span class="badge badge-soft-muted mb-2" style="width:fit-content;">Legal</span>
                <h1 class="section-heading mb-3">Privacy Policy</h1>
                <p class="section-sub mb-4">Last updated: <?= date('F Y') ?> — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></p>
                <div class="ui-divider"></div>

                <div class="d-flex flex-column gap-3 text-muted small" style="line-height:1.7;">
                    <div>
                        <h6 style="color:var(--text-primary);">1. Information We Collect</h6>
                        <p class="mb-0">We collect student and parent details (name, phone number, email address, class, subject, and batch preferences) solely for admission counselling, classroom management, attendance tracking, and fee billing.</p>
                    </div>
                    <div>
                        <h6 style="color:var(--text-primary);">2. How We Use Your Information</h6>
                        <p class="mb-0">Your information is used to provide access to the Student and Parent Portals, share study notes and online tests, send attendance updates, and issue fee receipts or payment reminders via email/WhatsApp.</p>
                    </div>
                    <div>
                        <h6 style="color:var(--text-primary);">3. Data Security</h6>
                        <p class="mb-0">All passwords are encrypted using industry-standard hashing. We never sell or share student or parent personal data with third-party marketers.</p>
                    </div>
                    <div>
                        <h6 style="color:var(--text-primary);">4. Contact Us</h6>
                        <p class="mb-0">For privacy questions, contact us at <?= e(setting('contact_email', 'support@sanskritiacademy.org')) ?> or <?= e(setting('phone_1', '+91 7503287067')) ?>.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
    <?php include __DIR__ . '/../partials/footer-links.php'; ?>
</body>
</html>
