<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #007bff;
            padding: 20px;
            color: white;
            text-align: center;
        }
        .container {
            padding: 40px;
        }
        .card {
            background: white;
            padding: 30px;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 400px;
            text-align: center;
        }
        .card a {
            display: block;
            padding: 12px;
            background: #007bff;
            color: white;
            text-decoration: none;
            margin-top: 15px;
            border-radius: 6px;
        }
        .card a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?> | <a href="logout.php" style="color: #ffc107;">Logout</a></p>
</div>

<div class="container">

    <div class="card">
        <h2>Manage Users</h2>
        <a href="manage_users.php">View / Add / Edit / Delete Users</a>
    </div>

    <div class="card">
        <h2>Manage Routes</h2>
        <a href="manage_routes.php">View / Add / Edit / Delete Routes</a>
    </div>

    <div class="card">
        <h2>Manage Trains</h2>
        <a href="manage_trains.php">View / Add / Edit / Delete Trains</a>
    </div>

</div>

</body>
</html>
