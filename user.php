<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Page</title>
    <style>
        body {
            margin: 0; 
            font-family: Arial, sans-serif; 
            background-image: url('images/TRC.jpg'); /* Correct path to your image */
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
            color: white; /* Optional for better contrast */
        }
        .topnav {
            background-color: rgba(68, 68, 68, 0.8); /* Semi-transparent */
            overflow: hidden;
            padding: 0 20px;
        }
        .topnav a {
            float: right;
            display: block;
            color: #fff;
            text-align: center;
            padding: 16px 18px;
            text-decoration: none;
            font-size: 17px;
        }
        .topnav a:hover {
            background-color: #ddd;
            color: black;
        }
        .topnav a.logo {
            float: left;
            font-size: 20px;
            font-weight: bold;
        }
        .content {
            text-align: center;
            margin-top: 80px;
        }
    </style>
</head>
<body>

<div class="topnav">
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
    <a href="#" class="logo">User Portal</a>
</div>

<div class="content">
    <h2>Welcome to the User Portal</h2>
    <p>Please Login or Register to make booking</p>
</div>

</body>
</html>
