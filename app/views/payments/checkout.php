<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" /><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include __DIR__ . '/../partials/header-links.php'; ?>
    <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
    <title>Checkout — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page">
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    <section class="landing-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card p-4 p-md-5">
                        <h4 class="mb-1">Complete Course Purchase</h4>
                        <p class="text-muted small mb-4"><?= e($course['course_name']) ?></p>

                        <?php if (!empty($flash)): ?>
                            <div class="alert alert-<?= e($flash['type']) ?> mb-3"><?= e($flash['message']) ?></div>
                        <?php endif; ?>

                        <div class="card-muted p-3 mb-4 d-flex justify-content-between align-items-center">
                            <span class="small text-muted">Amount Payable</span>
                            <span style="font-size:1.35rem;color:var(--brand-primary);">₹<?= number_format((float)$course['price'], 2) ?></span>
                        </div>

                        <?php if (empty($gateways)): ?>
                            <div class="alert alert-warning small">No payment gateway is currently active. Please ask Admin to configure Razorpay, Cashfree, PhonePe, or Paytm in Institute Settings -> Payment Gateways.</div>
                        <?php else: ?>
                            <form action="?url=payment" method="POST">
                                <?= Security::csrfField() ?>
                                <input type="hidden" name="course_id" value="<?= (int)$course['id'] ?>">
                                <label class="form-label small mb-2">Choose Payment Gateway:</label>
                                <div class="d-flex flex-column gap-2 mb-4">
                                    <?php $first = true; foreach ($gateways as $key => $gw): ?>
                                    <label class="card-muted p-3 d-flex justify-content-between align-items-center" style="cursor:pointer;">
                                        <span class="d-flex align-items-center gap-2">
                                            <input type="radio" name="gateway" value="<?= e($key) ?>" <?= $first ? 'checked' : '' ?>>
                                            <span><?= e($gw['name']) ?> <small class="text-muted d-block"><?= e($gw['desc']) ?></small></span>
                                        </span>
                                        <i class="fa-solid <?= e($gw['icon']) ?>" style="color:var(--brand-primary);"></i>
                                    </label>
                                    <?php $first = false; endforeach; ?>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Proceed to Pay ₹<?= number_format((float)$course['price'], 0) ?></button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include __DIR__ . '/../partials/footer.php'; ?>
    <?php include __DIR__ . '/../partials/footer-links.php'; ?>
</body>
</html>
