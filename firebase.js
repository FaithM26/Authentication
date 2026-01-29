// Import the auth function from Firebase
import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

// Initialize Firebase Auth
window.auth = getAuth();

// Now your auth object is ready for use
$("#loginForm").on("submit", async function(e) {
    e.preventDefault();

    const email = $("#email").val();
    const password = $("#password").val();

    try {
        await signInWithEmailAndPassword(window.auth, email, password);
        window.location.href = "dashboard.php";
    } catch (err) {
        let message = "Login failed. Please try again.";
        if (err.code === "auth/user-not-found") message = "User not found.";
        if (err.code === "auth/wrong-password") message = "Incorrect password.";
        $("#loginError").text(message);
    }
});



