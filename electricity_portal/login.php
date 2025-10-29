<?php
session_start();  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uname = trim($_POST["Uname"]);  
    $phn = trim($_POST["phn"]);
    $pwd = trim($_POST["pwd"]);

    $con = new mysqli("localhost", "root", "", "electricity_portal");

    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

     
    $qry = $con->prepare("SELECT * FROM login WHERE username = ? AND phone = ? AND password = ?");
    $qry->bind_param("sss", $uname, $phn, $pwd);
    $qry->execute();
    $result = $qry->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
 
        $_SESSION["Username"] = $row["username"];
        $_SESSION["phone"] = $row["phone"];
        $_SESSION["meter_no"] = $row["meter_no"];
        $_SESSION["role"] = $row["role"];

         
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
<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
    <style>
        /* General Styles */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e); /* Dark gradient background */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
            color: #fff;
        }

        /* Form Container */
        .form-container {
            background: rgba(0, 0, 0, 0.7); /* Semi-transparent black background */
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px); /* Blur effect */
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 350px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        /* Form Heading */
        .form-container h2 {
            color: #fff;
            font-size: 28px;
            margin-bottom: 20px;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.8), 0 0 20px rgba(255, 255, 255, 0.6);
            animation: glow 2s infinite alternate;
        }

        /* Input Fields */
        .form-container input[type="text"],
        .form-container input[type="number"],
        .form-container input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            font-size: 16px;
            color: #fff;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-container input::placeholder {
            color: #bbb;
        }

        .form-container input:focus {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5), 0 0 20px rgba(255, 255, 255, 0.3);
        }

        /* Submit Buttons */
        .form-container input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #6a11cb, #2575fc); /* Gradient button */
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: glow 2s infinite alternate;
        }

        .form-container input[type="submit"]:hover {
            background: linear-gradient(135deg, #2575fc, #6a11cb); /* Reverse gradient on hover */
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        /* Cancel Button */
        .form-container input[type="submit"][name="cancel"] {
            background: linear-gradient(135deg, #ff416c, #ff4b2b); /* Red gradient for cancel button */
        }

        .form-container input[type="submit"][name="cancel"]:hover {
            background: linear-gradient(135deg, #ff4b2b, #ff416c); /* Reverse gradient on hover */
        }

        /* Registration Link */
        .form-container a {
            text-decoration: none;
        }

        .form-container a input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #00b09b, #96c93d); /* Green gradient for registration button */
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-container a input[type="submit"]:hover {
            background: linear-gradient(135deg, #96c93d, #00b09b); /* Reverse gradient on hover */
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        /* Error Message */
        .form-container span {
            color: #ff416c; /* Red color for error messages */
            font-size: 14px;
            margin-top: 10px;
            display: block;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 10px rgba(255, 255, 255, 0.8), 0 0 20px rgba(255, 255, 255, 0.6);
            }
            to {
                text-shadow: 0 0 20px rgba(255, 255, 255, 1), 0 0 40px rgba(255, 255, 255, 0.8);
            }
        }

        /* Background Animation */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            animation: rotate 10s linear infinite;
            z-index: -1;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .form-container {
                width: 90%;
                padding: 20px;
            }

            .form-container h2 {
                font-size: 24px;
            }

            .form-container input {
                font-size: 14px;
            }

            .form-container input[type="submit"] {
                font-size: 14px;
            }

            .form-container a input[type="submit"] {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <form action="" method="post">
            <h2>Login</h2>
            <input type="text" name="Uname" placeholder="Username" required><br>
            <input type="number" name="phn" placeholder="Phone Number" required><br>
            <input type="password" name="pwd" placeholder="Password" required><br>
            <input type="submit" name="submit" value="Login">
            <input type="submit" name="cancel" value="Cancel">
        </form>
        <a href="Registration.php"><input type="submit" name="Registration" value="Registration"></a><br><br>

        <?php
        if (isset($error_message)) {
            echo '<span style="color:red;">' . $error_message . '</span>';
        }
        ?>
    </div>
</body>
</html>