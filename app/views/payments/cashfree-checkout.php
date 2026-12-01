<!DOCTYPE html>
<html><head><title>Cashfree Checkout</title><script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script></head>
<body>
<p style="font-family:sans-serif;text-align:center;margin-top:60px;">Redirecting to Cashfree Checkout...</p>
<script>
const cashfree = Cashfree({ mode: "<?= ($cfMode ?? 'sandbox') === 'production' ? 'production' : 'sandbox' ?>" });
cashfree.checkout({ paymentSessionId: "<?= e($paymentSessionId) ?>", redirectTarget: "_self" });
</script>
</body></html>
