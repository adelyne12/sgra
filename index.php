<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Welcome - My System</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-image: url('images/sgr.jpg'); /* Make sure this path is correct */
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
            color: white;
        }

        .topnav {
            background-color: rgba(0, 0, 0, 0.7);
            overflow: hidden;
            padding: 0 20px;
        }

        .topnav a {
            float: right;
            display: block;
            color: #f2f2f2;
            padding: 16px 18px;
            text-decoration: none;
            font-size: 17px;
        }

        .topnav a.logo {
            float: left;
            font-size: 20px;
            font-weight: bold;
            color: #fff;
        }

        .topnav a:hover {
            background-color: #ddd;
            color: black;
        }

        .content {
            text-align: center;
            margin-top: 100px;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 30px;
            border-radius: 10px;
            width: 80%;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Optional: style the test image */
        .test-img {
            display: block;
            margin: 20px auto;
            max-width: 200px;
            border: 2px solid white;
        }
    </style>
</head>
<body>
    <div class="topnav">
        <a href="admin/index.php">Admin</a>
        <a href="user.php">User</a>
        <a href="#" class="logo">SGR SYSTEM</a>
    </div>

    <div class="content">
        <h1>WELCOME TO SGR ONLINE TICKETING</h1>
        <p>Please login to make booking.</p>

        <!-- Test image: remove this after confirming your image loads -->
        <img src="images/sgr.jpg" alt="Background Test Image" class="test-img" />

         <p>SERVICES <br> we offer transport and transport services every day on different regions on different routes on different classes <br>
        Dar es salaam to katavi<br>
    dar es salaam to dodoma<br> dodoma to das es salaam<br>
mwanza to dar es salaamM<br>
also we have offer free wifi, drinks and bites</p>
        <p>Please login to make booking <br> 
            <a href="user.php">apply now</a> </p>
    </div>
</body>
</html>
