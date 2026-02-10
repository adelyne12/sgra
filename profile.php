<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sgr";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$userId = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $conn->real_escape_string(trim($_POST['fullname']));
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $address = $conn->real_escape_string(trim($_POST['address']));

    if (empty($fullname) || empty($username) || empty($email)) {
        $message = "Full Name, Username, and Email are required.";
    } else {
        $check_sql = "SELECT id FROM users WHERE (username='$username' OR email='$email') AND id != $userId";
        $result = $conn->query($check_sql);
        if ($result->num_rows > 0) {
            $message = "Username or Email already taken by another user.";
        } else {
            $sql = "UPDATE users SET fullname='$fullname', username='$username', email='$email', address='$address' WHERE id=$userId";

            if ($conn->query($sql) === TRUE) {
                $_SESSION['fullname'] = $fullname;
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                $message = "Profile updated successfully.";
            } else {
                $message = "Error updating profile: " . $conn->error;
            }
        }
    }
}

$sql = "SELECT * FROM users WHERE id=$userId LIMIT 1";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("User not found.");
}
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        .container {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 { text-align: center; }
        form { display: flex; flex-direction: column; }
        label { margin-top: 10px; }
        input[type=text], input[type=email], textarea {
            padding: 8px;
            font-size: 14px;
            margin-top: 4px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            margin-top: 20px;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        .message {
            margin: 10px 0;
            padding: 10px;
            background: #f0f0f0;
            border-left: 5px solid #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Profile</h2>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="fullname">Full Name *</label>
        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>

        <label for="username">Username *</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

        <label for="email">Email *</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($user['address']); ?></textarea>

        <button type="submit">Update Profile</button>
    </form>
</div>

</body>
</html>
