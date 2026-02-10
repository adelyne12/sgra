<?php
session_start();
require '../conn.php';


// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Handle Add Route
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_station = $_POST['start_station'] ?? '';
    $end_station = $_POST['end_station'] ?? '';
    $departure_time = $_POST['departure_time'] ?? '';
    $arrival_time = $_POST['arrival_time'] ?? '';

    if (isset($_POST['add'])) {
        $stmt = $conn->prepare("INSERT INTO routes (start_station, end_station, departure_time, arrival_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $start_station, $end_station, $departure_time, $arrival_time);
        $stmt->execute();
    }

    // Handle Update Route
    if (isset($_POST['update'])) {
        $id = $_POST['route_id'];
        $stmt = $conn->prepare("UPDATE routes SET start_station=?, end_station=?, departure_time=?, arrival_time=? WHERE id=?");
        $stmt->bind_param("ssssi", $start_station, $end_station, $departure_time, $arrival_time, $id);
        $stmt->execute();
    }
}

// Handle Delete Route
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM routes WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Fetch all routes
$result = $conn->query("SELECT * FROM routes ORDER BY departure_time ASC");

// Pre-fill form data if editing
$edit_id = $_GET['edit_id'] ?? '';
$edit_route = null;
if ($edit_id) {
    $stmt = $conn->prepare("SELECT * FROM routes WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_route = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Manage Routes</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f7f7f7; }
        h2 { margin-bottom: 10px; }
        .form-container {
            background: #fff;
            padding: 20px;
            max-width: 600px;
            border-radius: 6px;
            margin-bottom: 30px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-delete { background: #dc3545; color: #fff; }
        .btn-add { background: #28a745; color: #fff; }
    </style>
</head>
<body>

<h2>Manage Routes</h2>

<div class="form-container">
    <form method="POST">
        <input type="hidden" name="route_id" value="<?= htmlspecialchars($edit_route['id'] ?? '') ?>" />
        
        <input type="text" name="start_station" placeholder="Start Station" required value="<?= htmlspecialchars($edit_route['start_station'] ?? '') ?>" />
        <input type="text" name="end_station" placeholder="End Station" required value="<?= htmlspecialchars($edit_route['end_station'] ?? '') ?>" />
        
        <label for="departure_time">Departure Time</label>
        <input type="datetime-local" id="departure_time" name="departure_time" required 
               value="<?= isset($edit_route['departure_time']) ? date('Y-m-d\TH:i', strtotime($edit_route['departure_time'])) : '' ?>" />
        
        <label for="arrival_time">Arrival Time</label>
        <input type="datetime-local" id="arrival_time" name="arrival_time" required 
               value="<?= isset($edit_route['arrival_time']) ? date('Y-m-d\TH:i', strtotime($edit_route['arrival_time'])) : '' ?>" />

        <?php if ($edit_route): ?>
            <button type="submit" name="update" class="btn btn-edit">Update Route</button>
            <a href="admin_manage_routes.php" style="display:inline-block; margin-top:10px; text-decoration:none;">Cancel Edit</a>
        <?php else: ?>
            <button type="submit" name="add" class="btn btn-add">Add Route</button>
        <?php endif; ?>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Start Station</th>
            <th>End Station</th>
            <th>Departure Time</th>
            <th>Arrival Time</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['start_station']) ?></td>
                <td><?= htmlspecialchars($row['end_station']) ?></td>
                <td><?= date('Y-m-d H:i', strtotime($row['departure_time'])) ?></td>
                <td><?= date('Y-m-d H:i', strtotime($row['arrival_time'])) ?></td>
                <td>
                    <a class="btn btn-edit" 
                       href="?edit_id=<?= $row['id'] ?>">Edit</a>
                    <a class="btn btn-delete" href="?delete=<?= $row['id'] ?>" 
                       onclick="return confirm('Are you sure you want to delete this route?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
