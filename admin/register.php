<?php
session_start();
require '../conn.php';  // Adjust path as needed to your conn.php

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$fullname || !$username || !$password || !$confirm_password) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username already taken.";
            $stmt->close();
        } else {
            $stmt->close();

            // Insert new admin with hashed password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admins (fullname, username, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $fullname, $username, $hashed_password);

            if ($stmt->execute()) {
                $_SESSION['admin_id'] = $conn->insert_id;  // get inserted id from connection
                $_SESSION['admin_username'] = $username;
                $stmt->close();
                $conn->close();

                header("Location: login.php");
                exit;
            } else {
                $error = "Error creating account. Please try again.";
                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Register</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  .container {
    max-width: 420px;
    width: 100%;
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }
  input, button {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    font-size: 16px;
  }
  button {
    background: #007bff;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
  }
  button:hover {
    background: #0056b3;
  }
  .error {
    color: red;
    font-weight: bold;
  }
  .link {
    text-align: center;
    margin-top: 10px;
  }
</style>
</head>
<body>
<div class="container">
  <h2>Admin Registration</h2>
  <?php if (!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <form method="POST" action="">
    <input type="text" name="fullname" placeholder="Full Name" required value="<?= htmlspecialchars($fullname ?? '') ?>" />
    <input type="text" name="username" placeholder="Username" required value="<?= htmlspecialchars($username ?? '') ?>" />
    <input type="password" name="password" placeholder="Password" required />
    <input type="password" name="confirm_password" placeholder="Confirm Password" required />
    <button type="submit">Register</button>
  </form>
  <div class="link">
    <p>Already have an account? <a href="login.php">Login here</a>.</p>
  </div>
</div>
</body>
</html>
