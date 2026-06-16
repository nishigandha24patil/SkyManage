<?php
session_start();
require_once "dbconnection.php";

if(!isset($_SESSION['user_passport'])) {
    echo "<script>alert('Please log in first to book a flight.'); window.location='passenger_login.php';</script>";
    exit;
}

if(!isset($_SESSION['booking_flight'])) {
    echo "<script>alert('No flight selected. Please search again.'); window.location='searchflight.php';</script>";
    exit;
}

$user_passport = $_SESSION['user_passport'];
$user_first_name = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : "";

// Try to fetch more details from passenger table if they've booked before
$prev_details_query = mysqli_query($con, "SELECT * FROM passenger WHERE PASSPORT_NO = '$user_passport' LIMIT 1");
$prev = mysqli_fetch_assoc($prev_details_query);

$last_name = $prev ? $prev['LNAME'] : "";
$age = $prev ? $prev['AGE'] : "";
$sex = $prev ? $prev['SEX'] : "";
$phone = $prev ? $prev['PHONE'] : "";
$address = $prev ? $prev['ADDRESS'] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Passenger Details</title>
    <link rel="stylesheet" href="global.css">
</head>
<body style="background-color: #f7f9fa;">
    <nav style="background: #1565C0;">
        <div class="navbar container" style="background: transparent; padding-top: 10px; padding-bottom: 10px;">
            <a href="index.html" class="brand" style="color: white; display:flex; align-items:center; gap:10px; text-decoration:none; font-weight:bold; font-size:20px;">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="white">
                    <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                </svg>
                SkyManage Portal
            </a>
        </div>
    </nav>

    <div class="container mt-2" style="display:flex; justify-content:center; padding-bottom: 50px;">
        <div class="card" style="width: 100%; max-width: 600px; background:white; padding:30px; border-radius:12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
            <h2 class="mb-2 text-center" style="font-size:24px; color:#333;">Complete Your Booking</h2>
            <p class="text-center" style="color:#777; margin-bottom:30px;">Review your details and add contact information.</p>
            
            <form action="postpassengerdetails.php" method="post">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label style="font-size:12px; color:#888; text-transform:uppercase;">First Name</label>
                        <input type="text" name="firstname" class="form-control" value="<?php echo htmlspecialchars($user_first_name); ?>" required>
                    </div>
                    <div class="form-group">
                        <label style="font-size:12px; color:#888; text-transform:uppercase;">Last Name</label>
                        <input type="text" name="lastname" class="form-control" value="<?php echo htmlspecialchars($last_name); ?>" required placeholder="Last Name">
                    </div>
                </div>

                <div class="form-group">
                    <label style="font-size:12px; color:#888; text-transform:uppercase;">Middle Name (Optional)</label>
                    <input type="text" name="middlename" class="form-control">
                </div>

                <div class="form-group">
                    <label style="font-size:12px; color:#888; text-transform:uppercase;">Passport / ID Number</label>
                    <input type="text" name="passportnumber" class="form-control" value="<?php echo htmlspecialchars($user_passport); ?>" required readonly style="background:#f0f0f0;">
                    <small style="color:#999; font-size:11px;">Passport ID is linked to your account.</small>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label style="font-size:12px; color:#888; text-transform:uppercase;">Age</label>
                        <input type="number" name="age" class="form-control" min="1" value="<?php echo htmlspecialchars($age); ?>" required>
                    </div>
                    <div class="form-group">
                        <label style="font-size:12px; color:#888; text-transform:uppercase;">Gender (M/F/O)</label>
                        <input type="text" name="Sex" class="form-control" maxlength="1" value="<?php echo htmlspecialchars($sex); ?>" required placeholder="M">
                    </div>
                </div>

                <div class="form-group">
                    <label style="font-size:12px; color:#888; text-transform:uppercase;">Phone Number</label>
                    <input type="text" name="phonenumber" class="form-control" value="<?php echo htmlspecialchars($phone); ?>" required placeholder="+1 234 567 8900">
                </div>

                <div class="form-group">
                    <label style="font-size:12px; color:#888; text-transform:uppercase;">Address</label>
                    <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($address); ?>" required placeholder="Street, City, Zip">
                </div>
                
                <div class="text-center mt-2">
                    <button type="submit" name="submit" class="btn btn-primary" style="width: 100%; padding:15px; font-weight:bold; border-radius:8px; background:#1565C0; color:white; border:none; cursor:pointer;">Confirm & Book Ticket</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
