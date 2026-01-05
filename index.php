<?php 
session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];

session_unset();

function showError($error) {
    return !empty($error) ? "<p class='err'>$error</p>" : "";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <form method="POST" action="signup_login.php" id="sign-form">
        <div class="container">
            <h2>Signup</h2>
            <?= showError($errors['register']) ?>
            <p id="error"></p>
            <div>
                <i class="fa-regular fa-user"></i>
                <input type="text" name='name' id="user" placeholder="username">
            </div>
            <div>
                <i class="fa-solid fa-at"></i>
                <input type="text" name='email' id="email" placeholder="email">
            </div>
            <div>
                <i class="fa-solid fa-lock"></i>
                <input type="password" name='password' id="pass" placeholder="password">
                <i class="fa-solid fa-eye" id="signup-eye"></i>
            </div>
            <div>
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="pass-repeate" placeholder="retype password">
            </div>
            <button type="submit" name="register">Submit</button>
            <p class="msg">Already have an account? <a href="#" id="login">Login</a></p>
        </div>
    </form>

    <form method="POST" action="signup_login.php" id="log-form">
        <div class="container">
            <h2>Login</h2>
            <?= showError($errors['login']) ?>
            <p id="error-msg">
            </p>
            <div>
                <i class="fa-regular fa-user"></i>
                <input type="text" id="login-email" name="email" placeholder="email">
            </div>
            <div>
                <i class="fa-solid fa-lock"></i>
                <input type="text" id="login-pass" name="password" placeholder="password">
                <i class="fa-solid fa-eye" id="login-eye"></i>
            </div>
            <button type="submit" name="login">Submit</button>
            <p class="msg">New user? <a href="#" id="signup">Sign Up</a></p>
        </div>
    </form>
    <script src="main.js">
    </script>
</body>

</html>