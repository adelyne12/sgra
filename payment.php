<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['booking_id']) || !isset($_SESSION['total_cost'])) {
    header("Location: login.php");
    exit;
}

$total_cost = $_SESSION['total_cost'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Select Payment Method</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f0f0f0; }
    .container { max-width: 400px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
    label { display: block; margin-top: 10px; font-weight: bold; }
    select, button, input[type="number"], input[type="text"] {
      width: 100%; padding: 10px; margin-top: 10px; font-size: 16px;
      box-sizing: border-box;
    }
    #amount_container, #payment_number_container {
      display: none;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Payment Method</h2>
  <p>Total to Pay: <strong><?php echo number_format($total_cost); ?> TSH</strong></p>
  
  <form action="payment_process.php" method="POST">
    <label for="payment_type">Payment Type:</label>
    <select name="payment_type" id="payment_type" required onchange="updateOptions()">
      <option value="" disabled selected>Select Payment Type</option>
      <option value="mobile">Mobile Network</option>
      <option value="bank">Bank</option>
    </select>

    <label for="payment_option" id="payment_option_label" style="display:none;">Select Option:</label>
    <select name="payment_option" id="payment_option" required style="display:none;" onchange="showAdditionalInputs()">
      <!-- Options added by JS -->
    </select>

    <div id="payment_number_container">
      <label for="payment_number" id="payment_number_label">Enter Payment Number:</label>
      <input type="text" id="payment_number" name="payment_number" placeholder="" required />
    </div>

    <div id="amount_container">
      <label for="amount">Enter Amount to Pay (TSH):</label>
      <input type="number" id="amount" name="amount" min="1" max="<?php echo (int)$total_cost; ?>" step="1" required />
      <small>Maximum amount: <?php echo number_format($total_cost); ?> TSH</small>
    </div>

    <button type="submit" style="margin-top: 20px;">Pay Now</button>
  </form>
</div>

<script>
const mobileOptions = ['Vodacom', 'Airtel', 'Halotel', 'Tigo'];
const bankOptions = ['NMB', 'CRDB', 'NBC'];

function updateOptions() {
  const type = document.getElementById('payment_type').value;
  const optionsSelect = document.getElementById('payment_option');
  const label = document.getElementById('payment_option_label');
  const amountContainer = document.getElementById('amount_container');
  const amountInput = document.getElementById('amount');
  const paymentNumberContainer = document.getElementById('payment_number_container');
  const paymentNumberInput = document.getElementById('payment_number');
  const paymentNumberLabel = document.getElementById('payment_number_label');

  // Reset all dependent fields
  optionsSelect.innerHTML = '';
  label.style.display = 'none';
  optionsSelect.style.display = 'none';
  amountContainer.style.display = 'none';
  paymentNumberContainer.style.display = 'none';
  paymentNumberInput.value = '';
  paymentNumberInput.placeholder = '';

  if (type === 'mobile') {
    label.style.display = 'block';
    optionsSelect.style.display = 'block';
    mobileOptions.forEach(opt => {
      const option = document.createElement('option');
      option.value = opt.toLowerCase();
      option.textContent = opt;
      optionsSelect.appendChild(option);
    });
  } else if (type === 'bank') {
    label.style.display = 'block';
    optionsSelect.style.display = 'block';
    bankOptions.forEach(opt => {
      const option = document.createElement('option');
      option.value = opt.toLowerCase();
      option.textContent = opt;
      optionsSelect.appendChild(option);
    });
  }
}

function showAdditionalInputs() {
  const paymentOption = document.getElementById('payment_option').value;
  const amountContainer = document.getElementById('amount_container');
  const paymentNumberContainer = document.getElementById('payment_number_container');
  const paymentNumberInput = document.getElementById('payment_number');
  const paymentType = document.getElementById('payment_type').value;
  const paymentNumberLabel = document.getElementById('payment_number_label');

  if (paymentOption) {
    amountContainer.style.display = 'block';
    paymentNumberContainer.style.display = 'block';

    if (paymentType === 'mobile') {
      paymentNumberLabel.textContent = 'Enter Mobile Number:';
      paymentNumberInput.placeholder = 'e.g., 07XXXXXXXX';
      paymentNumberInput.pattern = "\\d{10,12}"; // example pattern for mobile number
      paymentNumberInput.title = 'Enter a valid mobile number, digits only';
    } else if (paymentType === 'bank') {
      paymentNumberLabel.textContent = 'Enter Bank Account Number:';
      paymentNumberInput.placeholder = 'e.g., 1234567890';
      paymentNumberInput.pattern = "[A-Za-z0-9]{5,20}"; // example pattern for bank account number
      paymentNumberInput.title = 'Enter your bank account number';
    } else {
      paymentNumberLabel.textContent = 'Enter Payment Number:';
      paymentNumberInput.placeholder = '';
      paymentNumberInput.pattern = "";
      paymentNumberInput.title = '';
    }
  } else {
    amountContainer.style.display = 'none';
    paymentNumberContainer.style.display = 'none';
    paymentNumberInput.value = '';
  }
}
</script>

</body>
</html>
