<?php
session_start();

$host = "localhost";
$user = "root";  // your DB username
$pass = "";      // your DB password
$dbname = "sgr";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];

    // Find user by username
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify password (assuming password_hash used during registration)
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['photo'] = $user['photo'];

            // Insert login log
            $ip = $_SERVER['REMOTE_ADDR'];
            $log_sql = "INSERT INTO login_logs (user_id, ip_address) VALUES (?, ?)";
            $log_stmt = $conn->prepare($log_sql);
            $log_stmt->bind_param("is", $user['id'], $ip);
            $log_stmt->execute();

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
} else {
    $error = "Invalid request method.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Error</title>
</head>
<body>
    <h3><?php echo htmlspecialchars($error); ?></h3>
    <p><a href="login.php">Try Again</a></p>
</body>
</html>
