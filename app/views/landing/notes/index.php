<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
    <title>Study Notes — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page">
    <?php include __DIR__ . '/../../partials/navbar.php'; ?>

    <section class="landing-section">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <span class="badge badge-soft-info mb-2">Study Material</span>
                    <h2 class="section-heading">Downloadable Notes & PDFs</h2>
                    <p class="section-sub mb-0">Chapter-wise structured notes prepared by our faculty.</p>
                </div>
                <a href="?url=signup" class="btn btn-primary btn-sm">Join Classes</a>
            </div>

            <div class="row g-3">
                <?php if (empty($notes)): ?>
                    <div class="col-12"><div class="card p-5 text-center text-muted">No study notes uploaded yet.</div></div>
                <?php endif; ?>
                <?php foreach (($notes ?? []) as $note): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <?php if (!empty($note['thumbnail'])): ?>
                                <img src="<?= e($note['thumbnail']) ?>" alt="<?= e($note['title']) ?>" class="img-fluid mb-3" style="border-radius:12px;height:160px;width:100%;object-fit:cover;">
                            <?php endif; ?>
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge badge-soft-info"><?= e($note['class'] ?: 'All') ?></span>
                                <span class="badge badge-soft-muted"><?= e($note['subject'] ?: 'General') ?></span>
                            </div>
                            <h5 class="mb-1" style="font-size:1.05rem;"><?= e($note['title']) ?></h5>
                            <p class="small text-muted mb-3"><?= e($note['description'] ?? '') ?></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3" style="border-top:1px solid var(--divider-color);">
                            <small class="text-muted"><?= date('d M Y', strtotime($note['uploaded_at'])) ?></small>
                            <a href="<?= e($note['file']) ?>" target="_blank" class="btn btn-primary btn-sm"><i class="fa-solid fa-download me-1"></i>Download</a>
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
