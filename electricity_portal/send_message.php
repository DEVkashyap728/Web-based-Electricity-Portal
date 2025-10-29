<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "electricity_portal";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the meter number and month from the POST request
if (isset($_POST['meter_number']) && isset($_POST['month'])) {
    $meter_number = $_POST['meter_number'];
    $month = $_POST['month'];

    // Define the message
    $message = "Your electricity bill for $month is overdue. Please make the payment immediately to avoid service disruption.";

    // Insert into Bill_Msg table
    $sql = "INSERT INTO Bill_Msg (Meter_number, Month, Msg_Box) VALUES ('$meter_number', '$month', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "Message sent successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo "No meter number or month provided.";
}

$conn->close();
?>