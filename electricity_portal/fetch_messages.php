<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION["Username"])) {
    die("Unauthorized access.");
}

// Get the meter number from the query parameter
if (!isset($_GET['meter_number'])) {
    die("Meter number not provided.");
}
$meter_number = $_GET['meter_number'];

// Database connection
$servername = "localhost";
$db_username = "root"; // Replace with your database username
$db_password = ""; // Replace with your database password
$dbname = "electricity_portal"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch messages for the meter number
$sql = "SELECT Meter_number, Msg_Box, Month FROM Bill_Msg WHERE Meter_number = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("s", $meter_number);
if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}
$result = $stmt->get_result();
if (!$result) {
    die("Error fetching result: " . $stmt->error);
}
$messages = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

// Display messages in a table
if (!empty($messages)) {
    echo "<table>
            <thead>
                <tr>
                    <th>Meter Number</th>
                    <th>Message</th>
                    <th>Month</th>
                </tr>
            </thead>
            <tbody>";
    foreach ($messages as $message) {
        echo "<tr>
                <td>" . htmlspecialchars($message['Meter_number']) . "</td>
                <td>" . htmlspecialchars($message['Msg_Box']) . "</td>
                <td>" . htmlspecialchars(isset($message['Month']) ? $message['Month'] : 'N/A') . "</td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p>No messages found for this meter number.</p>";
}
?>