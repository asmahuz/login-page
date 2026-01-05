<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>

<body>
    <h1>Hello There!</h1>
    <p>There is a lot of fun going!</p>
    <button onclick="window.location.href='logout.php'">Get out 😢</button>
    <style>
    body {
        font-family: 'Arial';
        height: 100vh;
        display: flex;
        flex-direction: column;
        text-align: center;
        justify-content: center;
        align-items: center;
        background-color: rgb(22, 22, 22);
    }

    h1 {
        color: rgba(223, 223, 223, 1);
        font-size: 60px;
        position: relative;
        top: 30px;
    }

    p {
        color: rgba(169, 167, 167, 1);
    }

    button {
        background-color: #2459e0ff;
        color: #fff;
        border: none;
        font-size: 18px;
        width: 300px;
        cursor: pointer;
        padding: 15px 0;
        border-radius: 13px;
        margin: 10px 0;
    }
    </style>
</body>

</html>