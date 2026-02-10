<?php
session_start();

if (isset($_SESSION['admin_id'])) {
    // Admin already logged in, redirect to dashboard
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            min-height: 100vh;
        }
        /* Top Navigation Bar */
        .topnav {
            background-color: #333;
            padding: 12px 20px;
            display: flex;
            justify-content: flex-end;
        }
        .topnav a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
            padding: 8px 16px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }
        .topnav a:hover {
            background-color: #555;
        }

        /* Center container */
        .login-container {
            background: white;
            padding: 40px 60px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
            margin: 100px auto;
        }
        .login-container h1 {
            margin-bottom: 20px;
        }
        .login-container p a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        .login-container p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="topnav">
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
</div>

<div class="login-container">
    <h1>Admin Portal</h1>
    <p>Please use the links above to <strong>Register</strong> or <strong>Log In</strong>.</p>
</div>

</body>
</html>
