<?php
session_start();
require_once "dbconnection.php";

$error = "";
if(isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($con, "SELECT * FROM user_accounts WHERE email='$email'");
    if($row = mysqli_fetch_assoc($result)) {
        if(password_verify($password, $row['password'])) {
            $_SESSION['user_passport'] = $row['passport_no'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['first_name'] = $row['first_name'];
            header("Location: passenger_dashboard.php");
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Passenger Login</title>
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <nav class="navbar container">
        <a href="index.html" class="brand">SkyManage Portal</a>
        <ul>
            <li><a href="passenger_signup.php">Sign Up</a></li>
            <li><a href="index.html">Home</a></li>
        </ul>
    </nav>
    <div class="container mt-2" style="display:flex; justify-content:center; padding-bottom: 50px;">
        <div class="card" style="width: 100%; max-width: 400px;">
            <h2 class="mb-2 text-center" style="font-size:24px;">Passenger Login</h2>
            <?php if($error) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
            <form action="passenger_login.php" method="post">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary" style="width: 100%;">Log In</button>
            </form>
            <p class="text-center mt-2" style="font-size: 13px;">Don't have an account? <a href="passenger_signup.php">Sign up here</a></p>
        </div>
    </div>
</body>
</html>
