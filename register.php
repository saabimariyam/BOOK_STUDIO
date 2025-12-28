<?php
include("connect.php");

$alertMessage = "";
$redirect = "";

if (isset($_POST['register'])) {

    $username  = trim($_POST['username']);
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($username == "" || $email == "" || $password == "" || $confirm_password == "") {
        $alertMessage = "All fields are required";
    } elseif (strlen($password) < 6) {
        $alertMessage = "Password must be at least 6 characters";
    } elseif ($password !== $confirm_password) {
        $alertMessage = "Passwords do not match";
    } else {

        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {
            $alertMessage = "This email is already registered";
        } else {

            $insert = mysqli_query(
                $conn,
                "INSERT INTO users(username,email,password)
                VALUES('$username','$email','$password')"
            );

            if ($insert) {
                $alertMessage = "Registration successful";
                $redirect = "index.php";
            } else {
                $alertMessage = "Something went wrong";
            }
        }
    }

    echo "<script>
            alert('$alertMessage');
            " . ($redirect ? "window.location.href='$redirect';" : "") . "
            </script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="stylesheet" href="register.css">

    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <div class="auth-wrapper">

        <!-- left side -->
        <div class="auth-left">
            <h2>SIGN UP</h2>

            <form method="POST">

                <div class="input-box">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" placeholder="Username" name="username" required>
                </div>

                <div class="input-box">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" placeholder="Email address" name="email" required>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" placeholder="Password" name="password" required>
                    <i class="fa-regular fa-eye toggle" data-target="password"></i>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="confirmPassword" placeholder="Confirm Password" name="confirm_password" required>
                    <i class="fa-regular fa-eye toggle" data-target="confirmPassword"></i>
                </div>


                <button class="btn" type="submit" name="register">REGISTER</button>

                <div class="or">OR</div>

                <button class="google-btn">
                    <img src="https://img.icons8.com/color/20/google-logo.png">
                    Login with Google
                </button>

                <p class="switch">
                    Already have an account?
                    <a href="index.php">Sign In</a>
                </p>

            </form>
        </div>

        <!-- right side -->
        <div class="auth-right">
            <img src="images/registerIMG.png" alt="Register">
        </div>

    </div>

    <script>
        document.querySelectorAll(".toggle").forEach(icon => {
            icon.addEventListener("click", () => {
                const input = document.getElementById(icon.dataset.target);

                if (input.type === "password") {
                    input.type = "text";
                    icon.classList.replace("fa-eye", "fa-eye-slash");
                } else {
                    input.type = "password";
                    icon.classList.replace("fa-eye-slash", "fa-eye");
                }
            });
        });
    </script>

</body>

</html>