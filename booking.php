<?php
session_start();
if (!isset($_SESSION['username'], $_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// DB connection
$conn = new mysqli("localhost", "root", "", "sgr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch routes
$routes = $conn->query("SELECT id, start_station, end_station, departure_time FROM routes ORDER BY departure_time ASC");
if (!$routes) {
    die("Failed to fetch routes: " . $conn->error);
}

// Class prices
$class_prices = [
    'economy' => 10000,
    'business' => 20000,
    'first'    => 30000
];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Train Booking</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f3; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 25px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        select, input[type="number"] { width: 100%; padding: 8px; margin-top: 5px; font-size: 16px; }
        .cost-display { margin-top: 20px; font-size: 18px; color: #333; font-weight: bold; }
        .submit-btn { margin-top: 25px; padding: 12px 25px; background-color: #007bff; border: none; color: white; font-size: 16px; border-radius: 5px; cursor: pointer; display: none; }
        .submit-btn:hover { background-color: #0056b3; }
    </style>
    <script>
        const classPrices = <?= json_encode($class_prices) ?>;

        function calculateCost() {
            const classId = document.getElementById("class").value;
            const numSeats = parseInt(document.getElementById("seats").value);
            const costField = document.getElementById("cost");
            const submitBtn = document.getElementById("submitBtn");

            if (!classId || isNaN(numSeats) || numSeats <= 0) {
                costField.innerText = "";
                submitBtn.style.display = "none";
                return;
            }

            const price = classPrices[classId] || 0;
            const total = price * numSeats;

            costField.innerText = `Total Cost: ${total.toLocaleString()} TSH`;
            submitBtn.style.display = total > 0 ? "block" : "none";
        }
    </script>
</head>
<body>
<div class="container">
    <h2>Train Seat Booking</h2>
    <form action="book_process.php" method="POST">
        <label for="route">Select Route:</label>
        <select name="route_id" id="route" onchange="calculateCost()" required>
            <option value="">-- Choose Route --</option>
            <?php while ($row = $routes->fetch_assoc()): ?>
                <?php
                    $desc = htmlspecialchars($row['start_station'] . " → " . $row['end_station'] . " (" . date("d M Y H:i", strtotime($row['departure_time'])) . ")");
                ?>
                <option value="<?= $row['id'] ?>"><?= $desc ?></option>
            <?php endwhile; ?>
        </select>

        <label for="class">Select Class:</label>
        <select name="class" id="class" onchange="calculateCost()" required>
            <option value="">-- Choose Class --</option>
            <?php foreach ($class_prices as $class => $price): ?>
                <option value="<?= $class ?>"><?= ucfirst($class) ?> (<?= number_format($price) ?> TSH per seat)</option>
            <?php endforeach; ?>
        </select>

        <label for="seats">Number of Seats:</label>
        <input type="number" name="seats" id="seats" min="1" max="100" oninput="calculateCost()" required>

        <div class="cost-display" id="cost"></div>

        <input type="submit" class="submit-btn" id="submitBtn" value="Book Now">
    </form>
</div>
</body>
</html>
