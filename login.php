<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <!-- jQuery Library -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Optional basic styling -->
  <style>
    body { font-family: Arial, sans-serif; background: #f2f2f2; display: flex; justify-content: center; align-items: center; height: 100vh; }
    #loginForm { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
    input { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
    button { width: 100%; padding: 10px; background: #007BFF; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #0056b3; }
    #loginError { color: red; margin-top: 10px; font-size: 0.9em; }
  </style>
</head>
<body>

  <!-- Login Form -->
  <form id="loginForm">
    <h2>Login</h2>
    <input type="email" id="email" placeholder="Email" required>
    <input type="password" id="password" placeholder="Password" required>
    <button type="submit">Login</button>
    <div id="loginError"></div>
  </form>

  <!-- Firebase Login Script -->
  <script type="module">
    // Import Firebase Auth functions
    import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

    // Initialize Firebase Auth
    const auth = getAuth();
    window.auth = auth;

    // Handle login form submission
    $("#loginForm").on("submit", async function(e) {
        e.preventDefault();

        const email = $("#email").val().trim();
        const password = $("#password").val().trim();

        // Validate inputs
        if (!email || !password) {
            $("#loginError").text("Please enter both email and password.");
            return;
        }

        try {
            // Attempt Firebase login
            await signInWithEmailAndPassword(auth, email, password);
            // Redirect to dashboard on success
            window.location.href = "dashboard.php";
        } catch (err) {
            // Show error messages
            let message = "Login failed. Please try again.";
            if (err.code === "auth/user-not-found") message = "User not found.";
            if (err.code === "auth/wrong-password") message = "Incorrect password.";
            if (err.code === "auth/invalid-email") message = "Invalid email address.";
            $("#loginError").text(message);
        }
    });
  </script>

</body>
</html>
