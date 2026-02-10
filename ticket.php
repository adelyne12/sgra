<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Validate booking_id parameter
if (!isset($_GET['booking_id'])) {
    die("Booking ID missing.");
}

$booking_id = (int) $_GET['booking_id'];

// DB connection
$conn = new mysqli("localhost", "root", "", "sgr");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch booking with user, route info
$stmt = $conn->prepare("
    SELECT u.username, b.class, b.seats, b.total_cost,
           r.start_station, r.end_station, r.departure_time, r.arrival_time
    FROM bookings b
    JOIN routes r ON b.route_id = r.id
    JOIN users u ON b.user_id = u.id
    WHERE b.id = ?
");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    die("No booking found with ID $booking_id");
}

// Ensure only the owner can view
if ($booking['username'] !== $_SESSION['username']) {
    die("Access denied.");
}

// Fetch seat numbers or assign them if not exist
$seatNumbers = [];
$stmtCheck = $conn->prepare("SELECT seat_number FROM seats WHERE booking_id = ? ORDER BY seat_number ASC");
$stmtCheck->bind_param("i", $booking_id);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();

if ($resultCheck->num_rows > 0) {
    while ($row = $resultCheck->fetch_assoc()) {
        $seatNumbers[] = $row['seat_number'];
    }
} else {
    // Determine class prefix
    $prefix = 'A'; // default
    $class = strtolower($booking['class']);
    if ($class === 'economy') {
        $prefix = 'E';
    } elseif ($class === 'business') {
        $prefix = 'B';
    } elseif ($class === 'vip') {
        $prefix = 'V';
    }

    // Get max seat number for this prefix
    $stmtMax = $conn->query("
        SELECT MAX(CAST(SUBSTRING(seat_number, 2) AS UNSIGNED)) AS max_seat
        FROM seats
        WHERE seat_number LIKE '{$prefix}%'
    ");

    $max_seat = 0;
    if ($stmtMax) {
        $row = $stmtMax->fetch_assoc();
        if ($row && isset($row['max_seat'])) {
            $max_seat = (int)$row['max_seat'];
        }
    }

    // Assign new seat numbers
    for ($i = 1; $i <= $booking['seats']; $i++) {
        $seat_number = $prefix . ($max_seat + $i);
        $stmtInsert = $conn->prepare("INSERT INTO seats (booking_id, seat_number) VALUES (?, ?)");
        $stmtInsert->bind_param("is", $booking_id, $seat_number);
        $stmtInsert->execute();
        $seatNumbers[] = $seat_number;
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Your Train Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            background: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
        }
        h1 {
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }
        .ticket-info {
            background: white;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
            line-height: 1.6;
        }
        .ticket-info p {
            font-size: 18px;
            margin: 10px 0;
        }
        .ticket-info strong {
            color: #222;
        }
        .seat-list {
            font-weight: bold;
            color: #0056b3;
        }
        .buttons {
            margin-top: 25px;
            text-align: center;
        }
        button, a.button-link {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }
        button:hover, a.button-link:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<h1>Your Train Ticket</h1>

<div class="ticket-info" id="ticket-info">
    <p><strong>Booking ID:</strong> <?php echo htmlspecialchars($booking_id); ?></p>
    <p><strong>Route:</strong> <?php echo htmlspecialchars($booking['start_station'] . " → " . $booking['end_station']); ?></p>
    <p><strong>Departure Time:</strong> <?php echo date("d M Y, H:i", strtotime($booking['departure_time'])); ?></p>
    <p><strong>Arrival Time:</strong> <?php echo date("d M Y, H:i", strtotime($booking['arrival_time'])); ?></p>
    <p><strong>Class:</strong> <?php echo htmlspecialchars(ucfirst($booking['class'])); ?></p>
    <p><strong>Seats Booked:</strong> <?php echo (int)$booking['seats']; ?></p>
    <p class="seat-list"><strong>Seat Numbers:</strong> <?php echo implode(", ", $seatNumbers); ?></p>
    <p><strong>Total Cost:</strong> <?php echo number_format($booking['total_cost'], 2); ?> TSH</p>
</div>

<div class="buttons">
    <button onclick="window.print()">🖨️ Print Ticket</button>
    <button onclick="downloadPDF()">📥 Download Ticket (PDF)</button>
    <a href="dashboard.php" class="button-link">Back to Dashboard</a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
<script>
function downloadPDF() {
    const ticket = document.getElementById('ticket-info');
    const opt = {
        margin: 0.5,
        filename: `Train_Ticket_<?php echo $booking_id; ?>.pdf`,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(ticket).save();
}
</script>

</body>
</html>
