<!DOCTYPE html>
<html><head><title>Razorpay Checkout</title><script src="https://checkout.razorpay.com/v1/checkout.js"></script></head>
<body>
<form id="rzpForm" action="?url=callback&gateway=razorpay&order_id=<?= e($orderId) ?>" method="POST">
    <input type="hidden" name="razorpay_payment_id" id="rzp_pid">
    <input type="hidden" name="razorpay_order_id" id="rzp_oid">
    <input type="hidden" name="razorpay_signature" id="rzp_sig">
</form>
<script>
var rzp = new Razorpay({
    key: "<?= e($keyId) ?>",
    amount: <?= (int)round($amount * 100) ?>,
    currency: "INR",
    name: "<?= e(setting('institute_name', 'Sanskriti Academy')) ?>",
    description: "<?= e($course['course_name']) ?>",
    order_id: "<?= e($rzpOrderId) ?>",
    handler: function (response) {
        document.getElementById('rzp_pid').value = response.razorpay_payment_id;
        document.getElementById('rzp_oid').value = response.razorpay_order_id;
        document.getElementById('rzp_sig').value = response.razorpay_signature;
        document.getElementById('rzpForm').submit();
    },
    modal: { ondismiss: function() { window.location.href = "?url=payment-fail"; } }
});
rzp.open();
</script>
</body></html>
