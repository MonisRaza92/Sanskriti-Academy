<?php
if (isset($_SESSION['user_id'])) {
  header("Location: ?url=");
  exit;
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Sign In with Sanskrity Academy">
  <?php include __DIR__ . '/../partials/header-links.php'; ?>
  <title>Sign In with Sanskrity Academy</title>
</head>

<body>
  <?php include __DIR__ . '/../partials/navbar.php' ?>
  <div class="container-fluid mt-5">
    <div class="container">
      <div class="auth-container">
        <form id="forgetPassword" method="POST" action="?url=forget-password" class="auth-form">
          <h2>RESET PASSWORD</h2>
          <p>Connect with Sanskriti Academy</p>
          <input type="text" id="number" name="email" placeholder="Phone Number" required
            oninput="this.value = this.value.replace(/[^0-9]/g, ''); checkAndSendOTP(this.value);">
          <input type="text" id="otp" name="otp" placeholder="Enter OTP Sent To Your Number" style="display:none;" required
            oninput="this.value = this.value.replace(/[^0-9]/g, '');">
          <input type="password" name="password" placeholder="Password" required>
          <input type="password" name="confirm_password" placeholder="Confirm Your Password" required>
          <div id="errorMsg" class="py-2"></div>
          <button id="submitBtn" type="submit">Reset Password</button>
        </form>
      </div>
    </div>
  </div>
  <script>
    document.getElementById('forgetPassword').addEventListener('submit', function(e) {
      e.preventDefault();

      const form = e.target;
      const formData = new FormData(form);

      fetch('?url=forget-password', {
          method: 'POST',
          body: formData
        })
        .then(response => response.text())
        .then(data => {
          if (data.trim() === "admin") {
            window.location.href = "?url=admin";
          } else if (data.trim() === "success") {
            window.location.href = "?url=";
          } else {
            document.getElementById('errorMsg').innerHTML = data;
          }
        })
        .catch(error => {
          document.getElementById('errorMsg').innerHTML = 'Error: ' + error;
        });
    });

    function checkAndSendOTP(value) {
      if (value.length === 10) {
        sendOTP();
      }
    }

    function sendOTP() {
      var number = document.getElementById('number').value;

      if (number.length !== 10) {
        alert('Please enter a valid 10-digit phone number.');
        return;
      }

      // Prevent multiple OTP sends on same number
      if (window.otpSent) return; // global flag to prevent repeated sending
      window.otpSent = true;

      var xhr = new XMLHttpRequest();
      xhr.open("POST", "?url=sendOtp", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
      xhr.onload = function() {
        if (xhr.status === 200) {
          alert('OTP sent successfully!');
          document.getElementById('otp').style.display = 'block';
          document.getElementById('submitBtn').disabled = false;
        } else {
          alert('Failed to send OTP.');
        }
      };
      xhr.send("number=" + number);
    }
  </script>


  <?php include __DIR__ . '/../partials/footer-links.php'; ?>
</body>

</html>