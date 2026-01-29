import {
  createUserWithEmailAndPassword,
  multiFactor,
  PhoneAuthProvider
} from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

$(document).ready(function () {

  $("#registerForm").on("submit", async function (e) {
    e.preventDefault();

    const email = $("#email").val();
    const password = $("#password").val();
    const role = $("#role").val();

    $("#errorMsg").text("");

    // Password strength validation
    const strongPassword =
      /^(?=.*[0-9])(?=.*[!@#$%^&*]).{8,}$/;

    if (!strongPassword.test(password)) {
      $("#errorMsg").text("Password must be at least 8 characters and include a number and symbol.");
      return;
    }

    try {
      const userCredential = await createUserWithEmailAndPassword(
        window.auth,
        email,
        password
      );

      const user = userCredential.user;

      console.log("User created:", user.uid);
      console.log("Role:", role);

      // MFA readiness (enrollment later)
      const enrolledFactors = multiFactor(user).enrolledFactors;

      if (enrolledFactors.length === 0) {
        console.log("User not enrolled in MFA yet.");
      }

      alert("Registration successful!");
      window.location.href = "login.php";

    } catch (error) {
      console.error(error);
      $("#errorMsg").text("Registration failed. Please try again.");
    }
  });

});
