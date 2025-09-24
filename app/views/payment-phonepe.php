<!DOCTYPE html>
<html>

<head>
    <title>Redirecting to PhonePe...</title>
    <script src="https://mercury.phonepe.com/web/bundle/checkout.js"></script>
</head>

<body>
    <h2>Processing Payment...</h2>

    <script>
        const tokenUrl = "<?= htmlspecialchars($redirectTokenurl ?? '', ENT_QUOTES) ?>";

        if (!tokenUrl || tokenUrl.length < 10) {
            alert("❌ Redirect URL not generated.");
        } else if (window.PhonePeCheckout && window.PhonePeCheckout.transact) {
            window.PhonePeCheckout.transact({
                tokenUrl: tokenUrl,
                callback: function(response) {
                    if (response === 'CONCLUDED') {
                        alert("✅ Payment Done");
                        window.location.href = "payment-success";
                    } else if (response === 'USER_CANCEL') {
                        alert("❌ Payment Cancelled");
                    }
                },
                type: "IFRAME"
            });
        } else {
            alert("❌ PhonePe SDK not available.");
        }
    </script>
</body>

</html>