<?php
 
session_start();

 
if (!isset($_SESSION["Username"])) {
     
    header("Location: login.php");
    exit();
}

 
$username = $_SESSION["Username"];
$meter_no = $_SESSION["meter_no"];

 
$servername = "localhost";
$db_username = "root";  
$db_password = ""; // Replace with your database password
$dbname = "electricity_portal"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch customer information based on meter number
$sql_cust_info = "SELECT meter_number, customer_name, address, city, email, phone_number, meter_location, meter_type, phase_code, bill_type 
                  FROM admin_cust_info 
                  WHERE meter_number = ?";
$stmt_cust_info = $conn->prepare($sql_cust_info);
$stmt_cust_info->bind_param("s", $meter_no);
$stmt_cust_info->execute();
$result_cust_info = $stmt_cust_info->get_result();
$customer_info = $result_cust_info->fetch_assoc();
$stmt_cust_info->close();

// Fetch bill details based on meter number
$sql_bill_details = "SELECT units_consumed, total_amount, month, Bill_Status 
                     FROM depositdetails 
                     WHERE meter_number = ?";
$stmt_bill_details = $conn->prepare($sql_bill_details);
$stmt_bill_details->bind_param("s", $meter_no);
$stmt_bill_details->execute();
$result_bill_details = $stmt_bill_details->get_result();
$bill_details = $result_bill_details->fetch_all(MYSQLI_ASSOC); // Fetch all rows as an associative array
$stmt_bill_details->close();

$conn->close();
?>









<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="styles.css">
    
	<link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <p>Your Meter Number: <?php echo htmlspecialchars($meter_no); ?></p>
        <a href="login.php"><button>Logout</button></a>
    </div>
    <br><br>
    <div class="navbar">
        <select onchange="showSection(this.value)">
            <option selected disabled>Information</option>
            <option value="Update_Info">Update Information</option>
            <option value="View_Info">View Information</option>
        </select>
        
	<select onchange="handleDropdownChange(this.value)">
    <option>User</option>
    <option value="Bill_Details">Bill Details</option>
    <option value="Message">Message</option>
</select>
		
		<select onchange="showSection(this.value)">
            <option >Report</option>
            <option value="Generate_Bill">Generate Bill</option>
        </select>
    </div><br>
    
<div id="Pay_Bill" class="content hidden">
    
</div>

	
<div id="Bill_Details" class="content hidden">
    <h2>Bill Details</h2>
    <?php if (!empty($bill_details)): ?>
        <table>
            <thead>
                <tr>
                    <th>Units Consumed</th>
                    <th>Total Amount</th>
                    <th>Month</th>
                    <th>Bill Status</th>
                    <th>Action</th> <!-- New column for the Pay Bill button -->
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bill_details as $bill): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($bill['units_consumed']); ?></td>
                        <td><?php echo htmlspecialchars($bill['total_amount']); ?></td>
                        <td><?php echo htmlspecialchars($bill['month']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($bill['Bill_Status']); ?>
                        </td>
                        <td>
                            <?php if ($bill['Bill_Status'] == 'Not Paid'): ?>
                                <!-- Pass details to BillPay.php using a link -->
                                <a href="BillPay.php?meter_no=<?php echo $meter_no; ?>&month=<?php echo urlencode($bill['month']); ?>&units=<?php echo $bill['units_consumed']; ?>&total=<?php echo $bill['total_amount']; ?>">
                                    <button>Pay Bill</button>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No bill details found for the provided meter number.</p>
    <?php endif; ?>
</div>
	
		<div id="Message" class="content hidden">
    <h2>Messages</h2>
    <div id="messageContent"></div> <!-- Messages will be displayed here -->
</div>

<script>
    function showSection(sectionId) {
        // Hide all sections including the Message div
        document.querySelectorAll('.content').forEach(div => {
            div.style.display = 'none'; // Hide all content divs
        });

        // Show the selected section
        if (sectionId) {
            document.getElementById(sectionId).style.display = 'block';
        }
    }

    function handleDropdownChange(value) {
        if (value === "Message") {
            // Show the Message div and fetch messages
            showSection('Message');
            fetchMessages('<?php echo $meter_no; ?>');
        } else {
            // Show the selected section and hide the Message div
            showSection(value);
        }
    }

    function fetchMessages(meterNumber) {
        // Create an AJAX request
        const xhr = new XMLHttpRequest();
        xhr.open("GET", `fetch_messages.php?meter_number=${meterNumber}`, true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // Update the messageContent div with the response
                document.getElementById('messageContent').innerHTML = xhr.responseText;
            } else if (xhr.readyState === 4) {
                // Display an error message if the request fails
                document.getElementById('messageContent').innerHTML = "<p>Error fetching messages. Please try again.</p>";
            }
        };
        xhr.send();
    }
</script>
	
	
	
	
	
	<div id="Update_Info" class="content">
    <h2>Update Information</h2>

    <?php
    // Database connection
    $con = new mysqli("localhost", "root", "", "electricity_portal");
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // Fetch customer information if meter_number is provided
    if (isset($_GET["meter_number"])) {
        $meter_number = $_GET["meter_number"];

        // Fetch customer details from the database
        $qry = "SELECT * FROM admin_cust_info WHERE meter_number = ?";
        $stmt = $con->prepare($qry);
        $stmt->bind_param("s", $meter_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $customer_info = $result->fetch_assoc();
            $username = $customer_info['customer_name'];
            $meter_no = $customer_info['meter_number'];
        } else {
            echo "<p>No customer found.</p>";
        }
        $stmt->close();
    }

    // Handle form submission
    if (isset($_POST["submit"])) {
        // Retrieve form data
        $meter_number = $_POST["meter_number"];
        $username = $_POST["username"];
        $address = $_POST["address"];
        $city = $_POST["city"];
        $email = $_POST["email"];
        $phone_number = $_POST["phone_number"];
        $meter_location = $_POST["meter_location"];
        $meter_type = $_POST["meter_type"];
        $phase_code = $_POST["phase_code"];
        $bill_type = $_POST["bill_type"];

        // Update query using prepared statements
        $qry = "UPDATE admin_cust_info 
                SET customer_name = ?, address = ?, city = ?, email = ?, phone_number = ?, 
                    meter_location = ?, meter_type = ?, phase_code = ?, bill_type = ? 
                WHERE meter_number = ?";
        $stmt = $con->prepare($qry);
        $stmt->bind_param("ssssssssss", 
            $username, $address, $city, $email, $phone_number, 
            $meter_location, $meter_type, $phase_code, $bill_type, $meter_number);

        if ($stmt->execute()) {
            echo "<p>Information updated successfully!</p>";
        } else {
            echo "<p>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
    ?>

    <form method="POST">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" readonly>

        <label for="meter_number">Meter Number:</label>
        <input type="text" id="meter_number" name="meter_number" value="<?php echo htmlspecialchars($meter_no); ?>" readonly>

        <label for="address">Address:</label>
        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($customer_info['address']); ?>">

        <label for="city">City:</label>
        <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($customer_info['city']); ?>">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer_info['email']); ?>">

        <label for="phone_number">Phone Number:</label>
        <input type="text" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($customer_info['phone_number']); ?>">

        <label for="meter_location">Meter Location:</label>
        <select id="meter_location" name="meter_location">
            <option value="Outside" <?php echo ($customer_info['meter_location'] == 'Outside') ? 'selected' : ''; ?>>Outside</option>
            <option value="Inside" <?php echo ($customer_info['meter_location'] == 'Inside') ? 'selected' : ''; ?>>Inside</option>
        </select>

        <label for="meter_type">Meter Type:</label>
        <select id="meter_type" name="meter_type">
            <option value="Electric Meter" <?php echo ($customer_info['meter_type'] == 'Electric Meter') ? 'selected' : ''; ?>>Electric Meter</option>
            <option value="Solar Meter" <?php echo ($customer_info['meter_type'] == 'Solar Meter') ? 'selected' : ''; ?>>Solar Meter</option>
            <option value="Smart Meter" <?php echo ($customer_info['meter_type'] == 'Smart Meter') ? 'selected' : ''; ?>>Smart Meter</option>
        </select>

        <label for="phase_code">Phase Code:</label>
        <select id="phase_code" name="phase_code">
            <option value="Single-Phase" <?php echo ($customer_info['phase_code'] == 'Single-Phase') ? 'selected' : ''; ?>>Single-Phase</option>
            <option value="Three-Phase" <?php echo ($customer_info['phase_code'] == 'Three-Phase') ? 'selected' : ''; ?>>Three-Phase</option>
        </select>

        <label for="bill_type">Bill Type:</label>
        <select id="bill_type" name="bill_type">
            <option value="Normal" <?php echo ($customer_info['bill_type'] == 'Normal') ? 'selected' : ''; ?>>Normal</option>
            <option value="Industrial" <?php echo ($customer_info['bill_type'] == 'Industrial') ? 'selected' : ''; ?>>Industrial</option>
        </select>

        <input type="submit" value="Submit" name="submit">
    </form>
</div>



	
	<div id="View_Info" class="content hidden">
	
	
        <h2>View Information</h2>
        <?php if ($customer_info): ?>
            <table>
                <thead>
                    <tr>
                        <th>Meter Number</th>
                        <th>Customer Name</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Meter Location</th>
                        <th>Meter Type</th>
                        <th>Phase Code</th>
                        <th>Bill Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo htmlspecialchars($customer_info['meter_number']); ?></td>
                        <td><?php echo htmlspecialchars($customer_info['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($customer_info['address']); ?></td>
                        <td><?php echo htmlspecialchars($customer_info['city']); ?></td>
                        <td><?php echo htmlspecialchars($customer_info['email']); ?></td>
                        <td><?php echo htmlspecialchars($customer_info['phone_number']); ?></td>
                        <td><?php echo htmlspecialchars($customer_info['meter_location']); ?></td>
                        <td><?php echo htmlspecialchars($customer_info['meter_type']); ?></td>
                        <td><?php echo htmlspecialchars($customer_info['phase_code']); ?></td>
                        <td><?php echo htmlspecialchars($customer_info['bill_type']); ?></td>
                    </tr>
                </tbody>
            </table>
        <?php else: ?>
            <p>No information found for the provided meter number.</p>
        <?php endif; ?>
    </div>
   



  <div id="Generate_Bill" class="content hidden">
    <h2>Generate Bill</h2>
    <?php
    // Database connection
    $conn = new mysqli("localhost", "root", "", "electricity_portal");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch paid bills from the database
    $sql_paid_bills = "SELECT * FROM depositdetails WHERE meter_number = ? AND Bill_Status = 'Paid'";
    $stmt_paid_bills = $conn->prepare($sql_paid_bills);
    $stmt_paid_bills->bind_param("s", $meter_no);
    $stmt_paid_bills->execute();
    $result_paid_bills = $stmt_paid_bills->get_result();
    $paid_bills = $result_paid_bills->fetch_all(MYSQLI_ASSOC);
    $stmt_paid_bills->close();
    $conn->close();
    ?>

    <?php if (!empty($paid_bills)): ?>
        <table>
            <thead>
                <tr>
                    <th>Meter Number</th>
                    <th>Month</th>
                    <th>Units Consumed</th>
                    <th>Total Amount</th>
                    <th>Bill Status</th>
                    <th>Action</th> <!-- Print button column -->
                </tr>
            </thead>
            <tbody>
                <?php foreach ($paid_bills as $bill): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($bill['meter_number']); ?></td>
                        <td><?php echo htmlspecialchars($bill['month']); ?></td>
                        <td><?php echo htmlspecialchars($bill['units_consumed']); ?></td>
                        <td><?php echo htmlspecialchars($bill['total_amount']); ?></td>
                        <td><?php echo htmlspecialchars($bill['Bill_Status']); ?></td>
                        <td>
                            <!-- Print button -->
                         <a href="print_bill.php?meter_no=<?php echo $bill['meter_number']; ?>&month=<?php echo urlencode($bill['month']); ?>&units=<?php echo $bill['units_consumed']; ?>&total=<?php echo $bill['total_amount']; ?>">
    <button>Print Bill</button>
</a>
						
						</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No paid bills found for the provided meter number.</p>
    <?php endif; ?>
</div>

<script>
    function showSection(sectionId) {
        // Hide all sections
        document.querySelectorAll('.content').forEach(div => div.classList.add('hidden'));
        // Show the selected section
        if (sectionId) {
            document.getElementById(sectionId).classList.remove('hidden');
        }
    }
</script>

    
	
	
	<script>
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.content').forEach(div => div.classList.add('hidden'));
            // Show the selected section
            if (sectionId) {
                document.getElementById(sectionId).classList.remove('hidden');
            }
        }
    </script>



</body>
</html>