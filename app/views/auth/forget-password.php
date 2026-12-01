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
  <link rel="stylesheet" href="css/design-system.css?v=<?= @filemtime(__DIR__ . '/../../../public/css/design-system.css') ?: 1 ?>" type="text/css" media="all" />
  <link rel="stylesheet" href="css/landing.css?v=<?= @filemtime(__DIR__ . '/../../../public/css/landing.css') ?: 1 ?>" type="text/css" media="all" />
  <title>Reset Password — <?= e(setting('institute_name', 'Sanskriti Academy')) ?></title>
</head>
<body class="ui-modern landing-page" style="background: var(--surface-bg);">
  <?php include __DIR__ . '/../landing/sections/navbar.php'; ?>

  <div class="container py-4 py-md-5">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="card p-3 p-md-5">
          <div class="text-center mb-4">
            <h4 class="mb-1">Reset Password</h4>
            <p class="text-muted small mb-0">Enter your phone number or email to receive an OTP</p>
          </div>

          <form id="forgetPassword" method="POST" action="?url=forget-password">
            <div class="mb-3">
              <label class="form-label small" for="identifier">Phone Number or Email</label>
              <div class="d-flex gap-2">
                <input type="text" id="identifier" name="email" class="form-control" placeholder="10-digit Phone or Email" required>
                <button type="button" id="sendOtpBtn" class="btn btn-primary flex-shrink-0" onclick="sendResetOTP()">Send OTP</button>
              </div>
            </div>

            <div id="otpWrap" class="mb-3" style="display:none;">
              <label class="form-label small" for="otp">Enter OTP</label>
              <div class="d-flex gap-2">
                <input type="text" id="otp" name="otp" class="form-control" maxlength="6" placeholder="6-digit OTP"
                  oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                <button type="button" id="verifyOtpBtn" class="btn btn-soft flex-shrink-0" onclick="verifyResetOTP()">Verify OTP</button>
              </div>
            </div>

            <div id="passwordWrap" style="display:none;">
              <div class="mb-3">
                <label class="form-label small" for="newPassword">New Password</label>
                <input type="password" id="newPassword" name="password" class="form-control" placeholder="Minimum 6 characters">
              </div>
              <div class="mb-3">
                <label class="form-label small" for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirm_password" class="form-control" placeholder="Re-enter New Password">
              </div>
              <button id="submitBtn" type="submit" class="btn btn-primary w-100">Reset Password</button>
            </div>

            <div id="statusMsg" class="small mt-2 mb-0"></div>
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
    let otpTimerInterval = null;
    let otpVerified = false;

    function setStatus(msg, isSuccess = false) {
      const el = document.getElementById('statusMsg');
      el.className = 'small mt-2 mb-0 ' + (isSuccess ? 'text-success' : 'text-danger');
      el.innerText = msg;
    }

    function startCooldown(seconds) {
      const btn = document.getElementById('sendOtpBtn');
      if (otpTimerInterval) clearInterval(otpTimerInterval);
      let remaining = seconds;
      btn.disabled = true;
      btn.innerText = `Resend (${remaining}s)`;

      otpTimerInterval = setInterval(() => {
        remaining--;
        if (remaining <= 0) {
          clearInterval(otpTimerInterval);
          otpTimerInterval = null;
          if (!otpVerified) {
            btn.disabled = false;
            btn.innerText = 'Resend OTP';
          }
        } else {
          btn.innerText = `Resend (${remaining}s)`;
        }
      }, 1000);
    }

    function sendResetOTP() {
      if (otpVerified) return;
      const identifier = document.getElementById('identifier').value.trim();
      if (!identifier) {
        setStatus('Please enter your 10-digit phone number or email.');
        return;
      }

      const btn = document.getElementById('sendOtpBtn');
      btn.disabled = true;
      btn.innerText = 'Sending...';
      setStatus('');

      fetch('?url=sendOtp', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'purpose=reset&identifier=' + encodeURIComponent(identifier)
      })
      .then(r => r.json())
      .then(res => {
        if (res.ok) {
          document.getElementById('otpWrap').style.display = 'block';
          document.getElementById('otp').focus();
          setStatus(res.message, true);
          startCooldown(res.cooldown || 60);
        } else {
          setStatus(res.message || 'Failed to send OTP.');
          if (res.wait && res.wait > 0) {
            startCooldown(res.wait);
          } else {
            btn.disabled = false;
            btn.innerText = 'Send OTP';
          }
        }
      })
      .catch(() => {
        btn.disabled = false;
        btn.innerText = 'Send OTP';
        setStatus('Network error while sending OTP.');
      });
    }

    function verifyResetOTP() {
      const otp = document.getElementById('otp').value.trim();
      if (otp.length < 4) {
        setStatus('Please enter the 6-digit OTP.');
        return;
      }

      const verifyBtn = document.getElementById('verifyOtpBtn');
      verifyBtn.disabled = true;
      verifyBtn.innerText = 'Verifying...';

      fetch('?url=verifyResetOtp', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'otp=' + encodeURIComponent(otp)
      })
      .then(r => r.json())
      .then(res => {
        if (res.ok) {
          otpVerified = true;
          if (otpTimerInterval) clearInterval(otpTimerInterval);

          document.getElementById('identifier').disabled = true;
          document.getElementById('sendOtpBtn').disabled = true;
          document.getElementById('sendOtpBtn').innerText = 'Verified';
          document.getElementById('otp').disabled = true;
          verifyBtn.disabled = true;
          verifyBtn.innerText = 'Verified';

          document.getElementById('passwordWrap').style.display = 'block';
          document.getElementById('newPassword').required = true;
          document.getElementById('confirmPassword').required = true;
          document.getElementById('newPassword').focus();
          setStatus(res.message, true);
        } else {
          verifyBtn.disabled = false;
          verifyBtn.innerText = 'Verify OTP';
          setStatus(res.message || 'Invalid OTP.');
        }
      })
      .catch(() => {
        verifyBtn.disabled = false;
        verifyBtn.innerText = 'Verify OTP';
        setStatus('Network error while verifying OTP.');
      });
    }

    document.getElementById('forgetPassword').addEventListener('submit', function(e) {
      e.preventDefault();
      if (!otpVerified) {
        setStatus('Please verify OTP first.');
        return;
      }

      const submitBtn = document.getElementById('submitBtn');
      submitBtn.disabled = true;
      submitBtn.innerText = 'Updating...';

      fetch('?url=forget-password', { method: 'POST', body: new FormData(e.target) })
        .then(r => r.text())
        .then(data => {
          if (data.trim() === 'success') {
            setStatus('Password updated! Redirecting to login...', true);
            setTimeout(() => { window.location.href = '?url=login'; }, 900);
          } else {
            submitBtn.disabled = false;
            submitBtn.innerText = 'Reset Password';
            setStatus(data);
          }
        })
        .catch(() => {
          submitBtn.disabled = false;
          submitBtn.innerText = 'Reset Password';
          setStatus('Network error while updating password.');
        });
    });
  </script>
</body>
</html>
