<?php
session_start();
require '../conn.php';


// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Initialize error message variable
$error = '';

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $address = trim($_POST['address'] ?? '');

    if (empty($fullname) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields except address and photo are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if username or email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Username or email already exists.";
        } else {
            // Insert new user with hashed password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (fullname, username, email, password, address) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $fullname, $username, $email, $hashed_password, $address);
            $stmt->execute();
            header("Location: manage_users.php");
            exit;
        }
    }
}

// Handle Update User
if (isset($_POST['update'])) {
    $id = $_POST['user_id'];
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($fullname) || empty($username) || empty($email)) {
        $error = "Fullname, username, and email are required.";
    } else {
        // Check if username or email is taken by another user
        $stmt = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $stmt->bind_param("ssi", $username, $email, $id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Username or email already taken by another user.";
        } else {
            // Update user info (password update not included here)
            $stmt = $conn->prepare("UPDATE users SET fullname = ?, username = ?, email = ?, address = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $fullname, $username, $email, $address, $id);
            $stmt->execute();
            header("Location: manage_users.php");
            exit;
        }
    }
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_users.php");
    exit;
}

// Fetch all users
$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

// Edit user prefill
$edit_id = $_GET['edit_id'] ?? '';
$edit_user = null;
if ($edit_id) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_user = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Manage Users</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f7f7f7; }
    h2 { margin-bottom: 10px; }
    .form-container {
        background: #fff; padding: 20px; max-width: 600px; border-radius: 6px; margin-bottom: 30px; box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    input, button, textarea {
        width: 100%; padding: 10px; margin: 8px 0; border-radius: 4px; border: 1px solid #ccc; box-sizing: border-box; font-size: 16px;
    }
    table {
        width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 12px; border: 1px solid #ddd; text-align: center;
    }
    .btn {
        padding: 8px 14px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 14px;
    }
    .btn-edit { background: #ffc107; color: #000; }
    .btn-delete { background: #dc3545; color: #fff; }
    .btn-add { background: #28a745; color: #fff; }
    .error { color: red; }
</style>
</head>
<body>

<h2>Manage Users</h2>

<div class="form-container">
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="user_id" value="<?= htmlspecialchars($edit_user['id'] ?? '') ?>" />

        <input type="text" name="fullname" placeholder="Full Name" required autofocus value="<?= htmlspecialchars($edit_user['fullname'] ?? '') ?>" />
        <input type="text" name="username" placeholder="Username" required value="<?= htmlspecialchars($edit_user['username'] ?? '') ?>" />
        <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($edit_user['email'] ?? '') ?>" />
        <textarea name="address" placeholder="Address"><?= htmlspecialchars($edit_user['address'] ?? '') ?></textarea>

        <?php if ($edit_user): ?>
            <!-- Password is not updated here for simplicity -->
            <button type="submit" name="update" class="btn btn-edit">Update User</button>
            <a href="admin_manage_users.php" style="display:inline-block; margin-top:10px; text-decoration:none;">Cancel Edit</a>
        <?php else: ?>
            <input type="password" name="password" placeholder="Password" required />
            <input type="password" name="confirm_password" placeholder="Confirm Password" required />
            <button type="submit" class="btn btn-add">Add User</button>
        <?php endif; ?>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Address</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($user = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['fullname']) ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['address']) ?></td>
            <td><?= $user['created_at'] ?></td>
            <td>
                <a class="btn btn-edit" href="?edit_id=<?= $user['id'] ?>">Edit</a>
                <a class="btn btn-delete" href="?delete=<?= $user['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
