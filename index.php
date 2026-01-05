<?php
session_start();

// If user is already logged in, redirect to dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: public/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student E-Portfolio</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            text-align: center;
            padding: 50px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        a {
            display: inline-block;
            margin: 15px;
            padding: 12px 25px;
            text-decoration: none;
            color: white;
            background: #007bff;
            border-radius: 8px;
        }
        a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Welcome to the Student E-Portfolio</h1>
    <p>Create your personal portfolio, showcase your skills, certificates, and social links.</p>

    <a href="public/register.php">Register</a>
    <a href="public/login.php">Login</a>
</div>

</body>
</html>
