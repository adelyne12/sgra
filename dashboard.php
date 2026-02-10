<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$page = $_GET['page'] ?? 'home';
$allowed_pages = ['home', 'profile', 'booking', 'logs'];
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            display: flex;
        }

        .nav {
            width: 200px;
            background: #222;
            color: white;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            position: fixed;
        }

        .nav a, .nav form button {
            display: block;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            width: 100%;
            text-align: center;
            box-sizing: border-box;
            background: none;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }

        .nav a:hover, .nav a.active, .nav form button:hover {
            background: #444;
        }

        .main {
            margin-left: 200px;
            padding: 40px;
            width: 100%;
        }

        .main h2 {
            margin-top: 0;
        }

        .action-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #00aaff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .action-btn:hover {
            background-color: #0088cc;
        }
    </style>
</head>
<body>

<div class="nav">
    <!-- Profile photo removed -->

    <a href="?page=profile" class="<?php echo $page === 'profile' ? 'active' : ''; ?>">Profile</a>
    <a href="?page=booking" class="<?php echo $page === 'booking' ? 'active' : ''; ?>">Booking</a>
    <a href="?page=logs" class="<?php echo $page === 'logs' ? 'active' : ''; ?>">Logs</a>

    <form action="delete_account.php" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?');">
        <button type="submit">Delete Account</button>
    </form>

    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h2>

    <?php
    switch ($page) {
        case 'profile':
            echo "<h3>Your Profile</h3>";
            echo "<p><strong>Username:</strong> " . htmlspecialchars($_SESSION['username']) . "</p>";
            echo "<p><strong>Email:</strong> " . htmlspecialchars($_SESSION['email']) . "</p>";
            echo '<a class="action-btn" href="profile.php">Edit Profile</a>';
            break;

        case 'booking':
            echo "<h3>Booking Page</h3>";
            echo "<p>Make your reservation here.</p>";
            echo '<a class="action-btn" href="booking.php">Book Now</a>';
            break;

        case 'logs':
            echo "<h3>Login History</h3>";
            echo "<p>Check your login activity.</p>";
            echo '<a class="action-btn" href="login_history.php">View Logs</a>';
            break;

        default:
            echo "<h3>Dashboard Home</h3>";
            echo "<p>Select an option from the menu.</p>";
            break;
    }
    ?>
</div>

</body>
</html>
