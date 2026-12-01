<!DOCTYPE html>
<html><head><title>Paytm Checkout</title></head>
<body>
<p style="font-family:sans-serif;text-align:center;margin-top:60px;">Redirecting to Paytm...</p>
<form id="paytmForm" method="POST" action="<?= e($cfg['url']) ?>">
    <?php foreach ($cfg['params'] as $k => $v): ?>
        <input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>">
    <?php endforeach; ?>
</form>
<script>document.getElementById('paytmForm').submit();</script>
</body></html>
