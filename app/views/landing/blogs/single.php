<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
    <title><?= e($blog['meta_title'] ?: $blog['title']) ?> — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page">
    <?php include __DIR__ . '/../../partials/navbar.php'; ?>

    <section class="landing-section">
        <div class="container">
            <div class="mb-3">
                <a href="?url=blogs" class="btn btn-soft btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to Blogs</a>
            </div>
            <article class="card p-4 p-md-5">
                <span class="badge badge-soft-info mb-2" style="width:fit-content;"><?= e($blog['category']) ?></span>
                <h1 class="section-heading mb-2"><?= e($blog['title']) ?></h1>
                <div class="small text-muted mb-4">Published on <?= date('d M Y', strtotime($blog['created_at'])) ?></div>

                <?php if (!empty($blog['featured_image'])): ?>
                    <img src="<?= e($blog['featured_image']) ?>" alt="<?= e($blog['title']) ?>" class="img-fluid mb-4" style="border-radius:var(--radius-xl);max-height:420px;width:100%;object-fit:cover;">
                <?php endif; ?>

                <div class="text-muted" style="line-height:1.75;font-size:0.98rem;">
                    <?= nl2br(e($blog['content'])) ?>
                </div>
            </article>
        </div>
    </section>

    <?php include __DIR__ . '/../../partials/footer.php'; ?>
    <?php include __DIR__ . '/../../partials/footer-links.php'; ?>
</body>
</html>
