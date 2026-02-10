<?php
session_start();
require('../conn.php');

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';

// Fetch routes only (classes removed)
$routes = $conn->query("SELECT * FROM routes");

// Handle Add Train
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['update'])) {
    $train_name = trim($_POST['train_name'] ?? '');
    $train_number = trim($_POST['train_number'] ?? '');
    $first_class_capacity = (int) ($_POST['first_class_capacity'] ?? 0);
    $second_class_capacity = (int) ($_POST['second_class_capacity'] ?? 0);
    $route_id = (int) ($_POST['route_id'] ?? 0);

    if (!$train_name || !$train_number || $first_class_capacity <= 0 || $second_class_capacity <= 0 || !$route_id) {
        $error = "All fields are required and must be valid.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM trains WHERE train_number = ?");
        $stmt->bind_param("s", $train_number);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Train number already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO trains (train_name, train_number, first_class_capacity, second_class_capacity, route_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiii", $train_name, $train_number, $first_class_capacity, $second_class_capacity, $route_id);
            $stmt->execute();
            header("Location: manage_trains.php");
            exit;
        }
    }
}

// Handle Update Train
if (isset($_POST['update'])) {
    $id = (int)$_POST['train_id'];
    $train_name = trim($_POST['train_name'] ?? '');
    $train_number = trim($_POST['train_number'] ?? '');
    $first_class_capacity = (int) ($_POST['first_class_capacity'] ?? 0);
    $second_class_capacity = (int) ($_POST['second_class_capacity'] ?? 0);
    $route_id = (int) ($_POST['route_id'] ?? 0);

    if (!$train_name || !$train_number || $first_class_capacity <= 0 || $second_class_capacity <= 0 || !$route_id) {
        $error = "All fields are required and must be valid.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM trains WHERE train_number = ? AND id != ?");
        $stmt->bind_param("si", $train_number, $id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Train number already used by another train.";
        } else {
            $stmt = $conn->prepare("UPDATE trains SET train_name = ?, train_number = ?, first_class_capacity = ?, second_class_capacity = ?, route_id = ? WHERE id = ?");
            $stmt->bind_param("ssiiii", $train_name, $train_number, $first_class_capacity, $second_class_capacity, $route_id, $id);
            $stmt->execute();
            header("Location: manage_trains.php");
            exit;
        }
    }
}

// Handle Delete Train
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM trains WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_trains.php");
    exit;
}

// Fetch trains (without class info)
$query = "
    SELECT t.*, 
           CONCAT(r.start_station, ' → ', r.end_station) AS route_display
    FROM trains t 
    LEFT JOIN routes r ON t.route_id = r.id 
    ORDER BY t.created_at DESC
";

$result = $conn->query($query);
if (!$result) {
    die("Failed to fetch trains: " . $conn->error);
}

// Edit train
$edit_id = $_GET['edit_id'] ?? '';
$edit_train = null;
if ($edit_id) {
    $stmt = $conn->prepare("SELECT * FROM trains WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_train = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Trains</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .form-container, table { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 10px; }
        input, select, button {
            width: 100%; padding: 10px; margin: 8px 0;
            border: 1px solid #ccc; border-radius: 4px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        .btn { padding: 8px 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .btn-edit { background: #ffc107; }
        .btn-delete { background: #dc3545; color: #fff; }
        .btn-add { background: #28a745; color: #fff; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>

<h2>Manage Trains</h2>

<div class="form-container">
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="train_id" value="<?= htmlspecialchars($edit_train['id'] ?? '') ?>" />

        <input type="text" name="train_name" placeholder="Train Name" required value="<?= htmlspecialchars($edit_train['train_name'] ?? '') ?>" />
        <input type="text" name="train_number" placeholder="Train Number" required value="<?= htmlspecialchars($edit_train['train_number'] ?? '') ?>" />
        <input type="number" name="first_class_capacity" placeholder="First Class Capacity" required min="1" value="<?= htmlspecialchars($edit_train['first_class_capacity'] ?? '') ?>" />
        <input type="number" name="second_class_capacity" placeholder="Second Class Capacity" required min="1" value="<?= htmlspecialchars($edit_train['second_class_capacity'] ?? '') ?>" />

        <select name="route_id" required>
            <option value="">Select Route</option>
            <?php foreach ($routes as $r): ?>
                <option value="<?= $r['id'] ?>" <?= ($edit_train['route_id'] ?? '') == $r['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['start_station'] . ' → ' . $r['end_station']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php if ($edit_train): ?>
            <button type="submit" name="update" class="btn btn-edit">Update Train</button>
            <a href="manage_trains.php">Cancel</a>
        <?php else: ?>
            <button type="submit" class="btn btn-add">Add Train</button>
        <?php endif; ?>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Train Name</th>
            <th>Train Number</th>
            <th>First Class</th>
            <th>Second Class</th>
            <th>Route</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($train = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $train['id'] ?></td>
                <td><?= htmlspecialchars($train['train_name']) ?></td>
                <td><?= htmlspecialchars($train['train_number']) ?></td>
                <td><?= $train['first_class_capacity'] ?></td>
                <td><?= $train['second_class_capacity'] ?></td>
                <td><?= htmlspecialchars($train['route_display']) ?></td>
                <td><?= $train['created_at'] ?></td>
                <td>
                    <a class="btn btn-edit" href="?edit_id=<?= $train['id'] ?>">Edit</a>
                    <a class="btn btn-delete" href="?delete=<?= $train['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
