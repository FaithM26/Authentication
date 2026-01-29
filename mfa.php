<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MFA Verification</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>

<div class="container">
  <div class="auth-card">

    <h3 class="text-center mb-3">Verify Identity</h3>

    <p class="text-muted text-center">
      Enter the 6-digit verification code sent to your device.
    </p>

    <form id="otpForm" aria-label="MFA Verification Form">

      <div class="mb-3">
        <label for="otp" class="form-label">Verification Code</label>
        <input type="text"
               id="otp"
               class="form-control"
               maxlength="6"
               inputmode="numeric"
               autocomplete="one-time-code"
               required>
      </div>

      <p id="otpError" class="error-text" role="alert"></p>

      <button class="btn btn-primary w-100">Verify</button>

    </form>

  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<?php include "firebase.js"; ?>
<script src="auth.js"></script>

</body>
</html>
