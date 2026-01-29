<!DOCTYPE html>
<html lang="en">
<head>
  

  <title>Forgot Password</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

 <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="style.css" rel="stylesheet">

  <script type="module">
  import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

  const auth = getAuth();
  window.auth = auth;

  $("#loginForm").on("submit", async function(e) {
      e.preventDefault();
      const email = $("#email").val().trim();
      const password = $("#password").val().trim();

      if (!email || !password) {
          $("#loginError").text("Please enter both email and password.");
          return;
      }

      try {
          await signInWithEmailAndPassword(auth, email, password);
          window.location.href = "dashboard.php";
      } catch (err) {
          let message = "Login failed. Please try again.";
          if (err.code === "auth/user-not-found") message = "User not found.";
          if (err.code === "auth/wrong-password") message = "Incorrect password.";
          if (err.code === "auth/invalid-email") message = "Invalid email address.";
          $("#loginError").text(message);
      }
  });
</script>


</head>
<body>

<div class="container">
  <div class="auth-card">

    <h4 class="text-center mb-3">Reset Your Password</h4>

    <p class="info-text text-center">
      Enter your email address and we’ll send you instructions to reset your password.
    </p>

    <form id="forgotForm" aria-label="Password Reset Form">

      <!-- Email -->
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input 
          type="email"
          class="form-control"
          id="email"
          required
          aria-required="true"
        >
      </div>

      <!-- Message -->
      <p id="responseMsg" role="alert"></p>

      <!-- Submit -->
      <button type="submit" class="btn btn-primary w-100">
        Send Reset Link
      </button>

      <div class="text-center mt-3">
        <a href="login.php">Back to login</a>
      </div>

    </form>

  </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Firebase -->
<?php include "firebase.js"; ?>

<!-- Auth Logic -->
<script src="auth.js"></script>

</body>
</html>
