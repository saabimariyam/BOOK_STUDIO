<?php
session_start();
include("connect.php");

if (isset($_SESSION['user_id'])) {
    header("location: homepage.php");
    exit();
}

$loginMessage = "";
$redirect = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email == "" || $password == "") {
        $loginMessage = "All fields are required";
    } else {

        $query = mysqli_query(
            $conn,
            "SELECT * FROM users WHERE email='$email' LIMIT 1"
        );

        if (mysqli_num_rows($query) == 0) {
            $loginMessage = "User not found";
        } else {
            $row = mysqli_fetch_assoc($query);

            if ($row['password'] !== $password) {
                $loginMessage = "Incorrect password";
            } else {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['email'] = $row['email'];

                $loginMessage = "Login successful";
                $redirect = "homepage.php";
            }
        }
    }

    echo "<script>
            alert('$loginMessage');
            " . ($redirect ? "window.location.href='$redirect';" : "") . "
            </script>";
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="index.css">
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <div class="login-wrapper">

        <!-- left side -->
        <div class="login-left">
            <h2>SIGN IN</h2>

            <form method="POST">
                <div class="input-box">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" placeholder="Email address" name="email" required>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" placeholder="Password" name="password" required>
                    <i class="fa-regular fa-eye" id="togglePassword"></i>
                </div>


                <a href="#" class="forgot">Forgot your password?</a>

                <button class="btn" type="submit" name="login">LOG IN</button>

                <div class="or">OR</div>

                <button class="google-btn">
                    <img src="https://img.icons8.com/color/20/google-logo.png">
                    Log in with Google
                </button>

                <p class="signup">
                    Don’t have an account? <a href="register.php">Sign Up</a>
                </p>
            </form>
        </div>

        <!-- right side -->
        <div class="login-right">
            <img src="images/loginIMG.png" alt="Login">
        </div>

    </div>

    <script>
        const toggle = document.getElementById("togglePassword");
        const password = document.getElementById("password");

        toggle.addEventListener("click", () => {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);

            toggle.classList.toggle("fa-eye");
            toggle.classList.toggle("fa-eye-slash");
        });
    </script>

</body>

</html>