<?php
session_start();

if (!isset($_SESSION["Username"])) {
    header("Location: login.php");
    exit();
}

$meter_no = $_GET['meter_no'];
$month = urldecode($_GET['month']);

// Database connection
$conn = new mysqli("localhost", "root", "", "electricity_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update the bill status to "Paid"
$sql = "UPDATE depositdetails SET Bill_Status = 'Paid' WHERE meter_number = ? AND month = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $meter_no, $month);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "<p>Payment successful for $month!</p>";
} else {
    echo "<p>Error processing payment.</p>";
}

$stmt->close();
$conn->close();
?>