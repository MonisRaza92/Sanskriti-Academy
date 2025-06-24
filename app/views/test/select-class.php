<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../partials/header-links.php'; ?>
    <title>SANSKRITI ACADEMY - Delhi's Best Coaching Academy</title>
</head>

<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    <div class="d-lg-none">
        <?php include __DIR__ . '/../admin/admin-partials/admin-sidebar.php'; ?>
    </div>
    <div class="container mt-5 py-5">
        <h3 class="fw-bold text-uppercase">Select Your Class</h3>
        <div class="row">
            <?php if (empty($classes)): ?>
                <div class="col-12">
                    <h3 class="mt-5 mb-4">There is no active test available.</h3>
                </div>
            <?php endif; ?>
            <?php foreach ($classes as $class): ?>
                <div class="col-md-4 mb-1 mt-4">
                    <a href="?url=testSelect&class=<?php echo $class['class']; ?>" style="text-decoration: none;">
                        <div class="card border-2 rounded-2 h-100">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <i class="fas fa-graduation-cap fa-3x mb-3" style="color:#920000;"></i>
                                <h5 class="card-title text-dark fw-bold">Class <?php echo htmlspecialchars($class['class']); ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <h3 class="fw-bold text-uppercase mt-5">Completed Tests</h3>
        <div class="row">
            <?php if (empty($completedTests)): ?>
                <div class="col-12">
                    <h3 class="mt-5 mb-4">You have not completed any tests yet.</h3>
                </div>
            <?php endif; ?>
            <?php foreach ($completedTests as $test): ?>
                <div class="col-md-4 mb-1 mt-4">
                    <a href="?url=showTestResult&test_id=<?php echo $test['id']; ?>" style="text-decoration: none;">
                        <div class="card border-2 rounded-2 h-100">
                            <div class="card-body d-flex flex-column justify-content-center">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-check-circle fs-3 me-2 text-success mt-2"></i>
                                    <span class="text-success fs-3 fw-bold text-uppercase">Completed</span>
                                </div>
                                <h5 class="card-title text-dark fw-bold my-3">
                                    <?php echo htmlspecialchars($testModel->getTestNameById($test['id'])); ?>
                                </h5>
                                <div class="text-left d-flex flex-wrap column-gap-3">
                                    <p class="card-text badge bg-success-subtle text-success"><i class="fas fa-graduation-cap"></i> Class: <?php echo htmlspecialchars($test['class']); ?></p>
                                    <p class="card-text badge bg-danger-subtle text-danger"><i class="fas fa-book"></i> Subject: <?php echo htmlspecialchars($test['subject']); ?></p>
                                    <p class="card-text badge bg-primary-subtle text-primary"><i class="fas fa-clipboard"></i> Chapter: <?php echo htmlspecialchars($test['chapter']); ?></p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>


    <?php include __DIR__ . '/../partials/footer.php'; ?>

    <?php include __DIR__ . '/../partials/footer-links.php'; ?>
</body>

</html>