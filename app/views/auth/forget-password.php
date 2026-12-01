<?php
if (isset($_SESSION['user_id'])) {
  header("Location: ?url=");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php include __DIR__ . '/../partials/header-links.php'; ?>
  <link rel="stylesheet" href="css/design-system.css" type="text/css" media="all" />
  <link rel="stylesheet" href="css/landing.css" type="text/css" media="all" />
  <title>Reset Password — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern" style="background: var(--surface-bg);">
  <?php include __DIR__ . '/../landing/sections/navbar.php'; ?>

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="card p-4 p-md-5">
          <div class="text-center mb-4">
            <h4 class="mb-1">Reset Password</h4>
            <p class="text-muted small mb-0">Verify your phone number to set a new password</p>
          </div>
          <form id="forgetPassword" method="POST" action="?url=forget-password">
            <div class="mb-3">
              <label class="form-label small">Phone Number</label>
              <input type="text" id="number" name="email" class="form-control" placeholder="10-digit Phone Number" required
                oninput="this.value = this.value.replace(/[^0-9]/g, ''); checkAndSendOTP(this.value);">
            </div>
            <div class="mb-3" id="otpWrap" style="display:none;">
              <label class="form-label small">OTP</label>
              <input type="text" id="otp" name="otp" class="form-control" placeholder="Enter OTP"
                oninput="this.value = this.value.replace(/[^0-9]/g, '');">
            </div>
            <div class="mb-3">
              <label class="form-label small">New Password</label>
              <input type="password" name="password" class="form-control" placeholder="New Password" required>
            </div>
            <div class="mb-3">
              <label class="form-label small">Confirm Password</label>
              <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
            </div>
            <div id="errorMsg" class="text-danger small mb-3"></div>
            <button id="submitBtn" type="submit" class="btn btn-primary w-100">Reset Password</button>
          </form>
          <div class="text-center mt-3">
            <a href="?url=login" class="small text-decoration-none" style="color:var(--brand-primary);">Back to Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include __DIR__ . '/../partials/footer-links.php'; ?>
  <script>
    document.getElementById('forgetPassword').addEventListener('submit', function(e) {
      e.preventDefault();
      fetch('?url=forget-password', { method: 'POST', body: new FormData(e.target) })
        .then(r => r.text())
        .then(data => {
          if (data.trim() === 'success') window.location.href = '?url=login';
          else document.getElementById('errorMsg').innerText = data;
        });
    });
    function checkAndSendOTP(value) { if (value.length === 10) sendOTP(); }
    function sendOTP() {
      const number = document.getElementById('number').value;
      if (number.length !== 10 || window.otpSent) return;
      window.otpSent = true;
      fetch('?url=sendOtp', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'number=' + encodeURIComponent(number)
      }).then(r => r.text()).then(data => {
        if (data.trim() === 'otp_sent') {
          document.getElementById('otpWrap').style.display = 'block';
        } else {
          window.otpSent = false;
        }
      });
    }
  </script>
</body>
</html>
