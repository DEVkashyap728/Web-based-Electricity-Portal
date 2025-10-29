<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION["Username"])) {
    // Redirect to the login page if the user is not logged in
    header("Location: login.php");
    exit();
}

// Get the meter number and month from the query parameters
$meter_no = isset($_GET['meter_no']) ? $_GET['meter_no'] : '';
$month = isset($_GET['month']) ? $_GET['month'] : '';

// Database connection
$servername = "localhost";
$db_username = "root"; // Replace with your database username
$db_password = ""; // Replace with your database password
$dbname = "electricity_portal"; // Replace with your database name

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch customer information based on meter number
$sql_cust_info = "SELECT customer_name, address, city, email, phone_number 
                  FROM admin_cust_info 
                  WHERE meter_number = ?";
$stmt_cust_info = $conn->prepare($sql_cust_info);
$stmt_cust_info->bind_param("s", $meter_no);
$stmt_cust_info->execute();
$result_cust_info = $stmt_cust_info->get_result();

if ($result_cust_info->num_rows > 0) {
    $customer_info = $result_cust_info->fetch_assoc();
    $customer_name = $customer_info['customer_name'];
} else {
    $customer_name = 'Unknown';
}

// Fetch bill details from depositdetails table
$sql_bill_details = "SELECT units_consumed, total_amount 
                     FROM depositdetails 
                     WHERE meter_number = ? AND month = ?";
$stmt_bill_details = $conn->prepare($sql_bill_details);
$stmt_bill_details->bind_param("ss", $meter_no, $month);
$stmt_bill_details->execute();
$result_bill_details = $stmt_bill_details->get_result();

if ($result_bill_details->num_rows > 0) {
    $bill_details = $result_bill_details->fetch_assoc();
    $units_consumed = $bill_details['units_consumed'];
    $total_amount = $bill_details['total_amount'];
} else {
    $units_consumed = 0;
    $total_amount = 0;
}

$stmt_cust_info->close();
$stmt_bill_details->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Bill</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .bill-container { width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #000; }
        .bill-container h2 { text-align: center; }
        .bill-details { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        .print-button { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="bill-container">
        <h2>Electricity Bill</h2>
        <div class="bill-details">
            <table>
                <tr>
                    <th>Customer Name</th>
                    <td><?php echo htmlspecialchars($customer_name); ?></td>
                </tr>
                <tr>
                    <th>Meter Number</th>
                    <td><?php echo htmlspecialchars($meter_no); ?></td>
                </tr>
                <tr>
                    <th>Month</th>
                    <td><?php echo htmlspecialchars($month); ?></td>
                </tr>
                <tr>
                    <th>Units Consumed</th>
                    <td><?php echo htmlspecialchars($units_consumed); ?></td>
                </tr>
                <tr>
                    <th>Total Amount</th>
                    <td>₹<?php echo htmlspecialchars($total_amount); ?></td>
                </tr>
                <?php if (!empty($customer_info)): ?>
                    <tr>
                        <th>Address</th>
                        <td><?php echo htmlspecialchars($customer_info['address']); ?></td>
                    </tr>
                    <tr>
                        <th>City</th>
                        <td><?php echo htmlspecialchars($customer_info['city']); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($customer_info['email']); ?></td>
                    </tr>
                    <tr>
                        <th>Phone Number</th>
                        <td><?php echo htmlspecialchars($customer_info['phone_number']); ?></td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
        <div class="print-button">
            <button onclick="window.print()">Print Bill</button>
        </div>
    </div>
</body>
</html>