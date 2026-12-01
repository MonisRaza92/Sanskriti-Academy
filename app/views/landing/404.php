<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <title>404 Not Found — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern d-flex align-items-center justify-content-center" style="min-height:100vh;background:var(--surface-bg);">
    <div class="card p-5 text-center" style="max-width:460px;">
        <h2 class="mb-2">404</h2>
        <p class="text-muted mb-4">The page you are looking for could not be found.</p>
        <a href="?url=" class="btn btn-primary">Go Home</a>
    </div>
</body>
</html>
