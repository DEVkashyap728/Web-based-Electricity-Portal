<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION["Username"])) {
    // Redirect to the login page if the user is not logged in
    header("Location: login.php");
    exit();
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link rel="stylesheet" href="home.css"> <!-- Link to your CSS file -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212; /* Dark background */
            color: #e0e0e0; /* Light text */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background-color: #1e1e1e; /* Dark container */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 800px;
            animation: fadeIn 1s ease-in-out;
        }
        h1 {
            color: #ffffff; /* White heading */
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            animation: slideIn 0.5s ease-in-out;
        }
        table, th, td {
            border: 1px solid #444; /* Dark border */
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #3498db; /* Blue header */
            color: white;
        }
        tr:nth-child(even) {
            background-color: #3a3a3a; /* Dark gray for even rows */
        }
        tr:hover {
            background-color: #4a4a4a; /* Lighter gray on hover */
            transition: background-color 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Messages for Meter Number: <?php echo htmlspecialchars($meter_number); ?></h1>
        <?php if (!empty($messages)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Meter Number</th>
                        <th>Message</th>
                        <th>Month</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($message['Meter_number']); ?></td>
                            <td><?php echo htmlspecialchars($message['Msg_Box']); ?></td>
                            <td><?php echo htmlspecialchars($message['Month'] ?? 'N/A'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No messages found for this meter number.</p>
        <?php endif; ?>
    </div>
</body>
</html>