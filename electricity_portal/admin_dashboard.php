<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
   <link rel="stylesheet" href="admin_dashboard.css">
   
    <script>
        function showDiv(selectedValue) {
            // Hide all content divs including Meter Information
            document.querySelectorAll('.content, .Meter_Information').forEach(div => {
                div.style.display = 'none';
            });

            // Show the selected div only if a valid option is chosen
            if (selectedValue) {
                document.getElementById(selectedValue).style.display = 'block';
            }
        }	

        function generateMeterNumber() {
            let digits = Math.floor(10000 + Math.random() * 90000); // Generates a 5-digit number
            let letters = String.fromCharCode(
                65 + Math.floor(Math.random() * 26), // Random uppercase letter A-Z
                65 + Math.floor(Math.random() * 26), 
                65 + Math.floor(Math.random() * 26)
            ); 
            return digits + letters; // Combine 5 digits with 3 random letters
        }

        function setMeterNumber() {
            document.getElementById("meterNumber").value = generateMeterNumber();
        }

        window.onload = setMeterNumber;

        function handleSubmit(event) {
            event.preventDefault(); // Prevent form submission

            // Get values from the first form
            const customerName = document.querySelector("#A input[name='customerName']").value;
            const address = document.querySelector("#A input[name='address']").value;
            const city = document.querySelector("#A input[name='city']").value;
            const email = document.querySelector("#A input[name='email']").value;
            const phoneNumber = document.querySelector("#A input[name='phoneNumber']").value;
            const meterNumber = document.getElementById("meterNumber").value;

            // Set values in the hidden fields of the second form
            document.getElementById("customerNameAA").value = customerName;
            document.getElementById("addressAA").value = address;
            document.getElementById("cityAA").value = city;
            document.getElementById("emailAA").value = email;
            document.getElementById("phoneNumberAA").value = phoneNumber;
            document.getElementById("meterNumberAA").value = meterNumber;

            // Hide div A and show div AA
            document.getElementById("A").style.display = "none";
            document.getElementById("AA").style.display = "block";
        }
    </script>
</head>
<body>
    <div class="navbar">
        <select onchange="showDiv(this.value)">
            <option selected disabled>Master</option>
            <option value="A">New Customer</option>
            <option value="B">Customer Details</option>
            <option value="C">Deposit Details</option>
            <option value="D">Calculate Bill</option>
        </select>
		
		
		
        
       

        <div class="logout">
            <a href="login.php">Logout</a>
        </div>
    </div>

    <h1>Admin Dashboard</h1>

    <!-- First Form in div A -->
    <div id="A" class="content" style="display: block;">
        <form method="POST" onsubmit="handleSubmit(event)">
            Customer Name: <input type="text" name="customerName" required><br>
            Meter Number: <input type="text" id="meterNumber" name="meterNumber" readonly><br>
            Address: <input type="text" name="address" required><br>
            City: <input type="text" name="city" required><br>
            Email: <input type="email" name="email" required><br>
            Phone Number: <input type="text" name="phoneNumber" required><br>
            <input type="submit" value="Submit" name="Submit"><br>
        </form>
    </div>

    <!-- Second Form in div AA -->
    <div id="AA" class="Meter_Information" style="display: none;">
        <h3>Meter Information</h3>
        <form method="POST">
            <!-- Hidden fields to pass data from the first form -->
            <input type="hidden" name="customerName" id="customerNameAA">
            <input type="hidden" name="address" id="addressAA">
            <input type="hidden" name="city" id="cityAA">
            <input type="hidden" name="email" id="emailAA">
            <input type="hidden" name="phoneNumber" id="phoneNumberAA">

            Meter Number: <input type="text" id="meterNumberAA" name="meterNumber" readonly><br>
            Meter Location: <select name="ML"><option>Outside</option><option>Inside</option></select><br>
            Meter Type: <select name="MT"><option>Electric Meter</option><option>Solar Meter</option><option>Smart Meter</option></select><br>
            Phase Code: <select name="PC"><option>Single-Phase</option><option>Three-Phase</option></select><br>
            Bill Type: <select name="BT"><option>Normal</option><option>Industrial</option></select><br>
            Days: 30 days<br>
            Note: By Default Bill is calculated for 30 days only<br>
            <input type="submit" value="Submit Final Data" name="Submit_Final"><br>
        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["Submit_Final"])) {
            // Handle second form submission
            $Meter_Number = trim($_POST["meterNumber"]);
            $Meter_Location = trim($_POST["ML"]);
            $Meter_Type = trim($_POST["MT"]);
            $Phase_Code = trim($_POST["PC"]);
            $Bill_Type = trim($_POST["BT"]);

            // Retrieve data from hidden fields
            $Customer_Name = trim($_POST["customerName"]);
            $Address = trim($_POST["address"]);
            $City = trim($_POST["city"]);
            $Email = trim($_POST["email"]);
            $Phone = trim($_POST["phoneNumber"]);

            $con = new mysqli("localhost", "root", "", "electricity_portal");
            if ($con->connect_error) {
                die("Connection failed: " . $con->connect_error);
            }

            $qry = $con->prepare("INSERT INTO Admin_Cust_info (meter_number, customer_name, address, city, email, phone_number, meter_location, meter_type, phase_code, bill_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $qry->bind_param("ssssssssss", $Meter_Number, $Customer_Name, $Address, $City, $Email, $Phone, $Meter_Location, $Meter_Type, $Phase_Code, $Bill_Type);

            if ($qry->execute()) {
                echo "<script>alert('New customer added successfully!')</script>";
            } else {
                echo "<script>alert('Error: Customer not added.');</script>";
            }

            $qry->close();
            $con->close();
        }
    }
    ?>











    <div id="B" class="content" style=" border:2px #121212 ; background-color: #121212;">
        <h2>Customer Details</h2>
        <?php
        // Fetch data from the database
        $con = new mysqli("localhost", "root", "", "electricity_portal");
        if ($con->connect_error) {
            die("Connection failed: " . $con->connect_error);
        }

        $sql = "SELECT * FROM Admin_Cust_info";
        $result = $con->query($sql);

        if ($result->num_rows > 0) {
            echo "<table style='margin-left:-190px;'> 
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
                    </tr>";
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["meter_number"] . "</td>
                        <td>" . $row["customer_name"] . "</td>
                        <td>" . $row["address"] . "</td>
                        <td>" . $row["city"] . "</td>
                        <td>" . $row["email"] . "</td>
                        <td>" . $row["phone_number"] . "</td>
                        <td>" . $row["meter_location"] . "</td>
                        <td>" . $row["meter_type"] . "</td>
                        <td>" . $row["phase_code"] . "</td>
                        <td>" . $row["bill_type"] . "</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No customer details found.</p>";
        }
        $con->close();
        ?>
    </div>







     <div id="C" class="content">
        <h2>Deposit Details</h2>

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

        // Fetch and sort meter numbers from admin_cust_info table
        $sql = "SELECT meter_number FROM admin_cust_info ORDER BY meter_number ASC";
        $result = $conn->query($sql);

        $meter_numbers = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $meter_numbers[] = $row['meter_number'];
            }
        }

        $conn->close();
        ?>

        <form method="GET" action="details.php">
            <label for="meter_number">Select Meter Number:</label>
            <select name="meter_number" id="meter_number" required>
                <option value="">--Select--</option>
                <?php
                foreach ($meter_numbers as $meter_number) {
                    echo "<option value='$meter_number'>$meter_number</option>";
                }
                ?>
            </select>
            <button type="submit">Sort</button>
        </form>
    </div>
	
	

<div id="D" class="content">
    <h2>Calculate Electric Bill</h2>
    <form method="POST" action="">
        <!-- Meter Number Dropdown -->
        <label for="meterNumber">Meter Number:</label>
        <select name="meterNumber" id="meterNumber" required>
            <option value="">Select Meter Number</option>
            <?php
            // Database connection
            $con = new mysqli("localhost", "root", "", "electricity_portal");
            if ($con->connect_error) {
                die("Connection failed: " . $con->connect_error);
            }

            // Fetch meter numbers, names, and addresses
            $sql = "SELECT meter_number, customer_name, address FROM Admin_Cust_info";
            $result = $con->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row["meter_number"] . "' data-name='" . $row["customer_name"] . "' data-address='" . $row["address"] . "'>" . $row["meter_number"] . "</option>";
                }
            } else {
                echo "<option value=''>No meters found</option>";
            }
            $con->close();
            ?>
        </select>

        <!-- Name and Address Fields -->
        <label for="customerName">Name:</label>
        <input type="text" id="customerName" name="customerName" readonly>

        <label for="customerAddress">Address:</label>
        <input type="text" id="customerAddress" name="customerAddress" readonly>

        <!-- Units Consumed -->
        <label for="units">Units Consumed:</label>
        <input type="number" id="units" name="Units" required>

        <!-- Month Dropdown -->
        <label for="month">Month:</label>
        <select name="month" id="month" required>
            <option value="">Select Month</option>
            <option value="January">January</option>
            <option value="February">February</option>
            <option value="March">March</option>
            <option value="April">April</option>
            <option value="May">May</option>
            <option value="June">June</option>
            <option value="July">July</option>
            <option value="August">August</option>
            <option value="September">September</option>
            <option value="October">October</option>
            <option value="November">November</option>
            <option value="December">December</option>
        </select>

        <!-- Buttons -->
        <input type="submit" value="Submit" name="calculateBill">
        <input type="reset" value="Cancel">
    </form>

 <?php
if(isset($_REQUEST["calculateBill"])) {
   

    // Get form values
    $meterNumber = trim($_REQUEST["meterNumber"]);
    $customerName = trim($_REQUEST["customerName"]);
    $customerAddress = trim($_REQUEST["customerAddress"]);
    $units = trim($_REQUEST["Units"]);
    $month = trim($_REQUEST["month"]);

  

    // Calculate total amount (Units * 12)
    $totalAmount = $units * 12;

    // Insert data into DepositDetails table
    $qry = "INSERT INTO depositdetails (meter_number, customer_name, address, units_consumed, total_amount, month) 
            VALUES ('$meterNumber', '$customerName', '$customerAddress', $units, $totalAmount, '$month');";


	$con = new mysqli("localhost", "root", "", "electricity_portal");
	
	
 

    // Execute the query
    $result = $con->query($qry);

    if ($result > 0) {
        echo "<p style='color:white;'>Electric bill details saved successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $con->error . "</p>";
    }

    $con->close();
}
?>

</div>

<script>
    // JavaScript to populate Name and Address fields based on selected Meter Number
    document.querySelector('select[name="meterNumber"]').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('customerName').value = selectedOption.getAttribute('data-name');
        document.getElementById('customerAddress').value = selectedOption.getAttribute('data-address');
    });
</script>




    

</body>
</html>