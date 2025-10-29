<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deposit Details</title>
    <style>
        .content {
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .send-message-btn {
            background-color: #ff4444;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 3px;
        }
        .send-message-btn:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>

    <div id="C" class="content">
        <h2>Deposit Details</h2>

        <?php
        if (isset($_GET['meter_number']) && !empty($_GET['meter_number'])) {
            $selected_meter_number = $_GET['meter_number'];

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

            // Fetch details for the selected meter number from depositdetails table
            $sql = "SELECT * FROM depositdetails WHERE meter_number = '$selected_meter_number'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table>
                        <tr>
                            <th>Meter Number</th>
                            <th>Customer Name</th>
                            <th>Address</th>
                            <th>Units Consumed</th>
                            <th>Total Amount</th>
                            <th>Month</th>
                            <th>Bill Status</th>
                            <th>Action</th>
                        </tr>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row['meter_number']."</td>
                            <td>".$row['customer_name']."</td>
                            <td>".$row['address']."</td>
                            <td>".$row['units_consumed']."</td>
                            <td>".$row['total_amount']."</td>
                            <td>".$row['month']."</td>
                            <td>".$row['Bill_Status']."</td>";

                    // Add "Send Message" button if Bill Status is "Not Paid"
                    if ($row['Bill_Status'] == "Not Paid") {
                        echo "<td><button class='send-message-btn' onclick='sendMessage(\"".$row['meter_number']."\", \"".$row['month']."\")'>Send Message</button></td>";
                    } else {
                        echo "<td></td>"; // Empty cell if Bill Status is not "Not Paid"
                    }

                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No records found for the selected meter number.</p>";
            }

            $conn->close();
        } else {
            echo "<p>No meter number selected. Please go back and select a meter number.</p>";
        }
        ?>

        <script>
            function sendMessage(meterNumber, month) {
                // Create an AJAX request
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "send_message.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                // Define the data to send
                const data = `meter_number=${meterNumber}&month=${month}`;

                // Handle the response
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        alert(xhr.responseText); // Show the response from the server
                    }
                };

                // Send the request
                xhr.send(data);
            }
        </script>
    </div>
</body>
</html>