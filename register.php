<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="style.css" rel="stylesheet">

</head>
<body>

<div class="container">
  <div class="auth-card">

    <h3 class="text-center mb-4">Create Account</h3>

    <form id="registerForm" aria-label="Registration Form">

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

      <!-- Password -->
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input 
          type="password"
          class="form-control"
          id="password"
          required
          aria-required="true"
        >
        <div class="form-text">
          Must be 8+ characters, include number & symbol
        </div>
      </div>

      <!-- Role -->
      <div class="mb-3">
        <label for="role" class="form-label">Select Role</label>
        <select id="role" class="form-select" required aria-required="true">
          <option value="">Choose role</option>
          <option value="student">Student</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <!-- Error -->
      <p class="error-text" id="errorMsg" role="alert"></p>

      <!-- Submit -->
      <button type="submit" class="btn btn-primary w-100">
        Register
      </button>

      <div class="text-center mt-3">
        <a href="login.php">Already have an account?</a>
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


