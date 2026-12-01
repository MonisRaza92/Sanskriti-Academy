<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
    <title>Terms & Conditions — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page">
    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <section class="landing-section">
        <div class="container">
            <div class="card p-4 p-md-5">
                <span class="badge badge-soft-muted mb-2" style="width:fit-content;">Legal</span>
                <h1 class="section-heading mb-3">Terms & Conditions</h1>
                <p class="section-sub mb-4">Last updated: <?= date('F Y') ?> — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></p>
                <div class="ui-divider"></div>

                <div class="d-flex flex-column gap-3 text-muted small" style="line-height:1.7;">
                    <div>
                        <h6 style="color:var(--text-primary);">1. Admissions & Portal Accounts</h6>
                        <p class="mb-0">Student and Parent portal accounts are activated only after verification and approval by <?= e(setting('institute_name', 'Sanskriti Academy')) ?> administration. Login credentials must be kept confidential.</p>
                    </div>
                    <div>
                        <h6 style="color:var(--text-primary);">2. Batch Fees & Payments</h6>
                        <p class="mb-0">Monthly fees are calculated based on the enrolled subject batches. Fees are due by the 10th of each billing month. Unpaid balances carry forward to subsequent months.</p>
                    </div>
                    <div>
                        <h6 style="color:var(--text-primary);">3. Study Material & Intellectual Property</h6>
                        <p class="mb-0">All notes, video lectures, and online tests provided through the portal are for enrolled students' personal academic use only and may not be redistributed.</p>
                    </div>
                    <div>
                        <h6 style="color:var(--text-primary);">4. Contact</h6>
                        <p class="mb-0">Address: <?= e(setting('address', 'New Delhi')) ?> | Email: <?= e(setting('contact_email', 'support@sanskritiacademy.org')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
    <?php include __DIR__ . '/../partials/footer-links.php'; ?>
</body>
</html>
