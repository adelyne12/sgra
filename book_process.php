<?php
session_start();
if (!isset($_SESSION['username'], $_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "sgr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$route_id = $_POST['route_id'] ?? '';
$class = $_POST['class'] ?? '';
$seats = intval($_POST['seats'] ?? 0);

if (empty($route_id) || empty($class) || $seats <= 0) {
    die("Invalid input. Please go back and try again.");
}

$class_prices = [
    'economy' => 10000,
    'business' => 20000,
    'first' => 30000
];

if (!array_key_exists($class, $class_prices)) {
    die("Invalid class selected.");
}

$total_cost = $seats * $class_prices[$class];

// 1. Insert into bookings
$sql = "INSERT INTO bookings (user_id, class, seats, total_cost, route_id) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("isidi", $user_id, $class, $seats, $total_cost, $route_id);
if (!$stmt->execute()) {
    die("Booking failed: " . $stmt->error);
}
$booking_id = $conn->insert_id;
$stmt->close();

// 2. Insert into seats table (optional seat numbers for future use)
$seat_stmt = $conn->prepare("INSERT INTO seats (booking_id, seat_number) VALUES (?, ?)");
for ($i = 1; $i <= $seats; $i++) {
    $seat_number = "S" . str_pad($i, 3, '0', STR_PAD_LEFT);  // S001, S002, ...
    $seat_stmt->bind_param("is", $booking_id, $seat_number);
    $seat_stmt->execute();
}
$seat_stmt->close();

// 3. Store in session
$_SESSION['total_cost'] = $total_cost;
$_SESSION['booking_id'] = $booking_id;

header("Location: payment.php");
exit;
?>
