<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
    <title>Blogs — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page">
    <?php include __DIR__ . '/../../partials/navbar.php'; ?>

    <section class="landing-section">
        <div class="container">
            <div class="mb-4">
                <span class="badge badge-soft-info mb-2">Articles & Guides</span>
                <h2 class="section-heading">Latest Blogs & Exam Tips</h2>
                <p class="section-sub mb-0">Insights, study strategies, and updates from <?= e(setting('institute_name', 'Sanskriti Academy')) ?>.</p>
            </div>

            <div class="row g-3">
                <?php if (empty($blogs)): ?>
                    <div class="col-12"><div class="card p-5 text-center text-muted">No published blog posts yet.</div></div>
                <?php endif; ?>
                <?php foreach (($blogs ?? []) as $b): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <?php if (!empty($b['featured_image'])): ?>
                                <img src="<?= e($b['featured_image']) ?>" alt="<?= e($b['title']) ?>" class="img-fluid mb-3" style="border-radius:12px;height:180px;width:100%;object-fit:cover;">
                            <?php endif; ?>
                            <span class="badge badge-soft-muted mb-2"><?= e($b['category']) ?></span>
                            <h5 class="mb-2" style="font-size:1.05rem;"><?= e($b['title']) ?></h5>
                            <p class="small text-muted mb-3"><?= e(mb_strimwidth(strip_tags($b['content'] ?? ''), 0, 110, '...')) ?></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3" style="border-top:1px solid var(--divider-color);">
                            <small class="text-muted"><?= date('d M Y', strtotime($b['created_at'])) ?></small>
                            <a href="?url=blog&slug=<?= e($b['slug']) ?>" class="btn btn-soft btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../../partials/footer.php'; ?>
    <?php include __DIR__ . '/../../partials/footer-links.php'; ?>
</body>
</html>
