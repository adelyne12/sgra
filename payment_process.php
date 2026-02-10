<?php
session_start();

// Check user login and booking info in session
if (
    !isset($_SESSION['username']) ||
    !isset($_SESSION['booking_id']) ||
    !isset($_SESSION['total_cost'])
) {
    header("Location: login.php");
    exit;
}

$booking_id = $_SESSION['booking_id'];
$total_cost = $_SESSION['total_cost'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_type = $_POST['payment_type'] ?? null;
    $payment_option = $_POST['payment_option'] ?? null;
    $amount = $_POST['amount'] ?? null;
    $payment_number = $_POST['payment_number'] ?? null;

    // Basic validation
    if (!$payment_type || !$payment_option) {
        die("❌ Please select both payment type and payment option.");
    }

    if (!$amount || !is_numeric($amount) || $amount <= 0) {
        die("❌ Please enter a valid amount greater than zero.");
    }

    if ($amount > $total_cost) {
        die("❌ Amount cannot exceed total cost of " . number_format($total_cost) . " TSH.");
    }

    if (!$payment_number || strlen(trim($payment_number)) < 5) {
        die("❌ Please enter a valid payment number (e.g. mobile number or bank account).");
    }

    // ✅ Optional: Save to database here if needed
    // Example: INSERT INTO payments ...

    // Show confirmation
    echo "<h2>✅ Payment Successful!</h2>";
    echo "<p>Payment Type: " . htmlspecialchars(ucwords(str_replace('_', ' ', $payment_type))) . "</p>";
    echo "<p>Payment Option: " . htmlspecialchars(ucwords($payment_option)) . "</p>";
    echo "<p>Payment Number: " . htmlspecialchars($payment_number) . "</p>";
    echo "<p>Amount Paid: " . number_format($amount) . " TSH</p>";
    echo "<p>Thank you for your booking.</p>";

    echo '<p><a href="ticket.php?booking_id=' . urlencode($booking_id) . '" target="_blank">View Your Ticket</a></p>';
    echo '<p><a href="dashboard.php">Go back to Dashboard</a></p>';

    // Clear session to avoid reuse
    unset($_SESSION['booking_id'], $_SESSION['total_cost']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Payment Method</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
        }
        h1 {
            margin-bottom: 10px;
        }
        .amount {
            font-size: 20px;
            margin-bottom: 20px;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        .payment-row {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
            margin-bottom: 6px;
            display: block;
        }
        select, input[type=number], input[type=text] {
            width: 100%;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        input[type=submit] {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 12px 20px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
            width: 100%;
        }
        input[type=submit]:hover {
            background-color: #45a049;
        }
        #amount_container,
        #payment_number_container {
            display: none;
        }
    </style>
</head>
<body>

<h1>Select Payment Method</h1>
<div class="amount">Amount to pay: <strong><?php echo number_format($total_cost); ?> TSH</strong></div>

<form method="POST" action="">
    <div class="payment-row">
        <label for="payment_type">Payment Type</label>
        <select name="payment_type" id="payment_type" required onchange="updateOptions()">
            <option value="" disabled selected>Select payment type</option>
            <option value="mobile_network">Mobile Network</option>
            <option value="bank">Bank</option>
        </select>
    </div>

    <div class="payment-row">
        <label for="payment_option">Payment Option</label>
        <select name="payment_option" id="payment_option" required onchange="showAmountInput()">
            <option value="" disabled selected>Select payment option</option>
        </select>
    </div>

    <div class="payment-row" id="amount_container">
        <label for="amount">Enter Amount to Pay (TSH)</label>
        <input type="number" name="amount" id="amount" min="1" step="1" max="<?php echo (int)$total_cost; ?>" required />
        <small>Maximum amount: <?php echo number_format($total_cost); ?> TSH</small>
    </div>

    <div class="payment-row" id="payment_number_container">
        <label for="payment_number">Payment Number</label>
        <input type="text" name="payment_number" id="payment_number" placeholder="e.g. 0755123456 or 12345678900" required />
        <small>Enter mobile number or bank account number</small>
    </div>

    <input type="submit" value="Pay Now" />
</form>

<script>
    const options = {
        mobile_network: ['Vodacom', 'Airtel', 'Halotel', 'Tigo'],
        bank: ['NMB', 'CRDB', 'NBC']
    };

    function updateOptions() {
        const paymentType = document.getElementById('payment_type').value;
        const paymentOption = document.getElementById('payment_option');
        const amountContainer = document.getElementById('amount_container');
        const numberContainer = document.getElementById('payment_number_container');

        // Reset fields
        paymentOption.innerHTML = '<option value="" disabled selected>Select payment option</option>';
        amountContainer.style.display = 'none';
        numberContainer.style.display = 'none';
        document.getElementById('amount').value = '';
        document.getElementById('payment_number').value = '';

        if (paymentType && options[paymentType]) {
            options[paymentType].forEach(function(opt) {
                const optionElem = document.createElement('option');
                optionElem.value = opt.toLowerCase();
                optionElem.textContent = opt;
                paymentOption.appendChild(optionElem);
            });
        }
    }

    function showAmountInput() {
        const paymentOption = document.getElementById('payment_option').value;
        const amountContainer = document.getElementById('amount_container');
        const numberContainer = document.getElementById('payment_number_container');

        if (paymentOption) {
            amountContainer.style.display = 'block';
            numberContainer.style.display = 'block';
        } else {
            amountContainer.style.display = 'none';
            numberContainer.style.display = 'none';
        }
    }
</script>

</body>
</html>
