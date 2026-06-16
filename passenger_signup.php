<?php
session_start();
require_once "dbconnection.php";

$error = "";
if(isset($_POST['submit'])) {
    $firstname = mysqli_real_escape_string($con, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($con, $_POST['lastname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $passport = mysqli_real_escape_string($con, $_POST['passportno']);

    if(strlen($passport) != 8) {
        $error = "National ID / Passport must be exactly 8 characters.";
    } else {
        $check = mysqli_query($con, "SELECT * FROM user_accounts WHERE email='$email' OR passport_no='$passport'");
        if(mysqli_num_rows($check) > 0) {
            $error = "Email or ID Number is already registered. Please Login.";
        } else {
            $insert = mysqli_query($con, "INSERT INTO user_accounts (first_name, last_name, email, password, passport_no) VALUES ('$firstname', '$lastname', '$email', '$password', '$passport')");
            if($insert) {
                $_SESSION['user_passport'] = $passport;
                $_SESSION['user_email'] = $email;
                $_SESSION['first_name'] = $firstname;
                echo "<script>alert('Account created successfully!');</script>";
                echo "<script>window.location='passenger_dashboard.php';</script>";
                exit;
            } else {
                $error = "Failed to create account.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Passenger Sign Up</title>
    <link rel="stylesheet" href="global.css">
    <style>
        .name-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar container">
        <a href="index.html" class="brand">SkyManage Portal</a>
        <ul>
            <li><a href="passenger_login.php">Login</a></li>
            <li><a href="index.html">Home</a></li>
        </ul>
    </nav>
    <div class="container mt-2" style="display:flex; justify-content:center; padding-bottom: 50px;">
        <div class="card" style="width: 100%; max-width: 450px;">
            <h2 class="mb-2 text-center" style="font-size:24px;">Create Passenger Account</h2>
            <?php if($error) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
            <form action="passenger_signup.php" method="post">
                <div class="name-grid">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="firstname" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <!-- Clarified labeling to avoid user confusion -->
                <div class="form-group mb-2">
                    <label>National ID / Passport <small style="color:var(--text-muted)">(8 Characters)</small></label>
                    <input type="text" name="passportno" class="form-control" maxlength="8" minlength="8" placeholder="e.g. 14785236" required>
                </div>
                <div class="form-group mb-2">
                    <label>Account Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary" style="width: 100%; margin-top:10px;">Create Profile</button>
            </form>
            <p class="text-center mt-2" style="font-size: 13px;">Already have an account? <a href="passenger_login.php">Log in here</a></p>
        </div>
    </div>
</body>
</html>
