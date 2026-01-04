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
    <form action="#" id="sign-form">
        <div class="container">
            <h2>Signup</h2>
            <p id="error"></p>
            <div>
                <i class="fa-regular fa-user"></i>
                <input type="text" id="user" placeholder="username">
            </div>
            <div>
                <i class="fa-solid fa-at"></i>
                <input type="text" id="email" placeholder="email">
            </div>
            <div>
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="pass" placeholder="password">
                <i class="fa-solid fa-eye" id="signup-eye"></i>
            </div>
            <div>
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="pass-repeate" placeholder="retype password">
            </div>
            <button type="submit">Submit</button>
            <p class="msg">Already have an account? <a href="#" id="login">Login</a></p>
        </div>
    </form>

    <!-- Log-in page -->
    <form action="#" id="log-form">
        <div class="container">
            <h2>Login</h2>
            <p id="error-msg"></p>
            <div>
                <i class="fa-regular fa-user"></i>
                <input type="text" id="login-email" placeholder="email">
            </div>
            <div>
                <i class="fa-solid fa-lock"></i>
                <input type="text" id="login-pass" placeholder="password">
                <i class="fa-solid fa-eye" id="login-eye"></i>
            </div>
            <button type="submit">Submit</button>
            <p class="msg">New user? <a href="#" id="signup">Sign Up</a></p>
        </div>
    </form>

    <script src="main.js"></script>
</body>

</html>