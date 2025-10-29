<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
   
</head>
<body>
    <div class="form-container">
        <form action="" method="post">
            <h2>Login</h2>
            <input type="text" name="Uname" placeholder="Username" required><br>
            <input type="number" name="phn" placeholder="Phone Number" required><br>
            <input type="password" name="pwd" placeholder="Password" required><br>
            <input type="submit" name="submit" value="Login">
			
			<input type="submit" name="cancel" value="cancel">
			
        </form>
		<a href="Registration" ><input type="submit" name="Registration" value="Registration"></a><br><br>
					

        
       <?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uname = trim($_POST["Uname"]); // Get the username from the form
    $phn = trim($_POST["phn"]);
    $pwd = trim($_POST["pwd"]);

    $con = new mysqli("localhost", "root", "", "electricity_portal");

    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // Check username, phone, and password in the login table
    $qry = $con->prepare("SELECT * FROM login WHERE username = ? AND phone = ? AND password = ?");
    $qry->bind_param("sss", $uname, $phn, $pwd);
    $qry->execute();
    $result = $qry->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Set session variables
        $_SESSION["Username"] = $row["username"];
        $_SESSION["phone"] = $row["phone"];
        $_SESSION["meter_no"] = $row["meter_no"];
        $_SESSION["role"] = $row["role"];

        // Redirect based on role
        if ($_SESSION["role"] == "Customer") {
            header("Location: home.php");
        } else if ($_SESSION["role"] == "Admin") {
            header("Location: admin_dashboard.php");
        }
        exit();
    } else {
        echo '<span style="color:red;">Invalid Username, Phone Number, or Password</span>';
    }

    $qry->close();
    $con->close();
}
?>
    </div>
</body>
</html>
