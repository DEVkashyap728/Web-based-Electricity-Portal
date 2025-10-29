<!DOCTYPE html>
<html lang="en">
<head>
    <title>SIGN UP</title>
  <link rel="stylesheet" href="Sign_page.css">
</head>
<body>
    <form action="" method="post">  
        <div class="form">
            <h2>Sign Here</h2>
            <input type="text" name="Name" placeholder="Enter Your Name Here" required>
            <input type="text" name="meter_no" placeholder="Enter Your Meter Number Here" required>
            <input type="email" name="Email" placeholder="Enter Email Here" required>
            <input type="number" name="Phone" placeholder="Enter Contact Number Here" required>
            <input type="date" name="DOB" required>
            <input type="password" name="Password" placeholder="Enter Password Here" required>
            <input type="password" name="ConfirmPassword" placeholder="Confirm Password Here" required>
            
            <input class="btnn" type="submit" name="sign_up" value="Sign Up">

            <p class="link">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["sign_up"])) {
    $name = trim($_POST["Name"]);
    $meter_no = trim($_POST["meter_no"]);
    $email = trim($_POST["Email"]);
    $phone = trim($_POST["Phone"]);
    $dob = trim($_POST["DOB"]);
    $password = trim($_POST["Password"]);
    $confirmPassword = trim($_POST["ConfirmPassword"]);

    // Check if passwords match
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match!');</script>";
        exit();
    }

    // Connect to the database
    $con = new mysqli("localhost", "root", "", "electricity_portal");

    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // Validate meter number, name, email, and phone number against admin_cust_info table
    $checkDetails = $con->prepare("SELECT customer_name, email, phone_number FROM admin_cust_info WHERE meter_number = ?");
    if (!$checkDetails) {
        die("Prepare failed: " . $con->error);
    }
    $checkDetails->bind_param("s", $meter_no);
    $checkDetails->execute();
    $checkDetails->store_result();
    $checkDetails->bind_result($db_name, $db_email, $db_phone);

    if ($checkDetails->num_rows == 0) {
        echo "<script>alert('Invalid Meter Number!');</script>";
        $checkDetails->close();
        $con->close();
        exit();
    }

    // Fetch the details from the database
    $checkDetails->fetch();

    // Validate name, email, and phone number
    if ($name !== $db_name) {
        echo "<script>alert('Name does not match the record for the provided Meter Number!');</script>";
        $checkDetails->close();
        $con->close();
        exit();
    }

    if ($email !== $db_email) {
        echo "<script>alert('Email does not match the record for the provided Meter Number!');</script>";
        $checkDetails->close();
        $con->close();
        exit();
    }

    if ($phone !== $db_phone) {
        echo "<script>alert('Phone Number does not match the record for the provided Meter Number!');</script>";
        $checkDetails->close();
        $con->close();
        exit();
    }

    $checkDetails->close();

    // Check if the user already exists in the login table
    $checkUser = $con->prepare("SELECT id FROM login WHERE meter_no = ?");
    if (!$checkUser) {
        die("Prepare failed: " . $con->error);
    }
    $checkUser->bind_param("s", $meter_no);
    $checkUser->execute();
    $checkUser->store_result();

    if ($checkUser->num_rows > 0) {
        echo "<script>alert('User with this Meter Number already exists!');</script>";
        $checkUser->close();
        $con->close();
        exit();
    }

    $checkUser->close();

    // If all validations pass, insert the new user into the login table
    $role = "Customer"; // Default role

    $qry = $con->prepare("INSERT INTO login (username, phone, password, role, meter_no, email, dob) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$qry) {
        die("Prepare failed: " . $con->error);
    }
    $qry->bind_param("sssssss", $name, $phone, $password, $role, $meter_no, $email, $dob);

    if ($qry->execute()) {
        echo "<script>alert('New customer added successfully!'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Error: Customer not added. " . $qry->error . "');</script>";
    }

    $qry->close();
    $con->close();
}
?>
</body>
</html>