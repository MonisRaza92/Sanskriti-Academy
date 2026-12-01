<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" /><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
    <title>Payment Failed — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="card p-5 text-center" style="max-width:480px;">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width:64px;height:64px;background:var(--status-danger-bg);color:var(--status-danger-text);font-size:28px;">
            <i class="fa-solid fa-xmark"></i>
        </div>
        <h4 class="mb-2">Payment Failed</h4>
        <p class="text-muted small mb-4">Your transaction could not be completed. If any amount was deducted, it will be refunded automatically.</p>
        <a href="?url=courses" class="btn btn-primary">Back to Courses</a>
    </div>
</body>
</html>
