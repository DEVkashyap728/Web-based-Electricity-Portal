<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["Username"])) {
    header("Location: login.php");
    exit();
}

// Retrieve details from the URL parameters
$meter_no = $_GET['meter_no'];
$month = urldecode($_GET['month']);
$units_consumed = $_GET['units'];
$total_amount = $_GET['total'];

// Display the bill details
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pay Bill</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
        h2 { text-align: center; }
        .details { margin-bottom: 20px; }
        .details p { margin: 10px 0; }
        .button { text-align: center; }
        .button button { padding: 10px 20px; font-size: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Pay Bill</h2>
        <div class="details">
            <p><strong>Meter Number:</strong> <?php echo htmlspecialchars($meter_no); ?></p>
            <p><strong>Month:</strong> <?php echo htmlspecialchars($month); ?></p>
            <p><strong>Units Consumed:</strong> <?php echo htmlspecialchars($units_consumed); ?></p>
            <p><strong>Total Amount:</strong> <?php echo htmlspecialchars($total_amount); ?></p>
        </div>
        <div class="button">
            <button onclick="confirmPayment()">Confirm Payment</button>
        </div>
    </div>

    <script>
        function confirmPayment() {
            if (confirm("Are you sure you want to proceed with the payment?")) {
                // Redirect to a payment processing page or update the database
                window.location.href = "process_payment.php?meter_no=<?php echo $meter_no; ?>&month=<?php echo urlencode($month); ?>";
            }
        }
    </script>
</body>
</html>