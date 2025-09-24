<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/partials/header-links.php'; ?>
    <title>SANSKRITI ACADEMY - Blog</title>
</head>

<body>
    <?php include __DIR__ . '/partials/navbar.php'; ?>


    <div class="container py-5 mt-5">
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php if (!empty($notes)): ?>
                <?php foreach ($notes as $note): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <?php if ($note['thumbnail']): ?>
                                <img src="<?= $note['thumbnail'] ?>" class="card-img-top" alt="Thumbnail">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Thumbnail">
                            <?php endif; ?>

                            <div class="card-body">
                                <div class="group mb-2" style="display: flex; flex-direction: row; gap: 4;">
                                    <div class="group flex-row bg-body-secondary text-body small rounded-1 w-auto px-2 py-1">Class <?= htmlspecialchars($note['class']) ?></div>
                                    <div class="group flex-row bg-body-secondary text-body small rounded-1 w-auto ms-2 px-2 py-1"><?= htmlspecialchars($note['subject']) ?></div>
                                </div>
                                <h5 class="card-title text-uppercase"><?= htmlspecialchars($note['title']) ?></h5>
                                <p class="card-text"><?= nl2br(htmlspecialchars($note['description'])) ?></p>
                            </div>

                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <?= date("d M Y", strtotime($note['uploaded_at'])) ?>
                                </small>
                                <?php if ($note['file']): ?>
                                    <a href="<?= $note['file'] ?>" target="_blank" class="btn btn-sm btn-primary">
                                        View File
                                    </a>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col">
                    <div class="alert alert-info text-center">No notes available yet.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>
    <?php include __DIR__ . '/partials/footer-links.php'; ?>

</body>

</html>