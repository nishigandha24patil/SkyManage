<?php
session_start();
require_once "dbconnection.php";

if(!isset($_SESSION['user_passport'])) {
    header("Location: passenger_login.php");
    exit;
}

$passport = $_SESSION['user_passport'];
$email = $_SESSION['user_email'];

$user_name = "Traveler";
if(isset($_SESSION['first_name']) && !empty($_SESSION['first_name'])) {
    $user_name = $_SESSION['first_name'];
} else {
    // Fallback if not in session but in DB
    $name_query = mysqli_query($con, "SELECT first_name FROM user_accounts WHERE passport_no='$passport'");
    if($name_query && $row = mysqli_fetch_assoc($name_query)) {
        if(!empty($row['first_name'])) $user_name = $row['first_name'];
    }
}

$ticket_query = "SELECT t.*, f.DEPARTURE, f.ARRIVAL FROM ticket t JOIN flight f ON t.FLIGHT_CODE = f.FLIGHT_CODE WHERE t.PASSPORT_NO='$passport' ORDER BY t.DATE_OF_TRAVEL DESC";
$tickets = mysqli_query($con, $ticket_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Passenger Portal</title>
    <link rel="stylesheet" href="global.css">
    <style>
        .ticket-list { list-style: none; padding: 0; }
        .ticket-item { background: white; border: 1px solid #ddd; padding: 20px; margin-bottom: 15px; border-radius: var(--border-radius); display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.02);}
        .status-badge { display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; margin-bottom: 5px;}
        .status-upcoming { background: #E8F5E9; color: #2E7D32; }
        .status-departed { background: #FFEBEE; color: #C62828; }
        .cancel-btn { background: white; color: #C62828; border: 1px solid #C62828; padding: 6px 12px; font-size: 13px; border-radius: 4px; cursor: pointer; text-decoration: none;}
        .cancel-btn:hover { background: #C62828; color: white;}
    </style>
</head>
<body>
    <nav class="navbar container">
        <a href="passenger_dashboard.php" class="brand">SkyManage Portal</a>
        <ul>
            <li><a href="searchflight.php">Book Flight</a></li>
            <li><a href="passenger_logout.php">Logout</a></li>
        </ul>
    </nav>
    <div class="container mt-2">
        <div style="display:flex; justify-content:space-between; align-items:center" class="mb-2">
            <div>
                <h1 style="font-size:32px">Hey, <?php echo $user_name; ?>! 👋</h1>
                <p style="color:var(--text-muted)">Passport ID: <?php echo $passport; ?> | <?php echo $email; ?></p>
            </div>
            <a href="searchflight.php" class="btn btn-primary">+ New Booking</a>
        </div>

        <h2 class="mb-2" style="border-bottom: 2px solid #f0f0f0; padding-bottom:10px;">Your Itineraries</h2>
        <?php if(mysqli_num_rows($tickets) == 0): ?>
            <div class="card text-center" style="padding: 50px;">
                <h3 style="font-size:20px; margin-bottom: 10px;">Ready for an adventure?</h3>
                <p style="color:var(--text-muted)">You don't have any flight bookings yet.</p>
                <br>
                <a href="searchflight.html" class="btn btn-primary">Let's Go</a>
            </div>
        <?php else: ?>
            <ul class="ticket-list">
                <?php 
                $current_date = date("Y-m-d");
                while($t = mysqli_fetch_assoc($tickets)): 
                    $flight_date = $t['DATE_OF_TRAVEL'];
                    $is_upcoming = ($flight_date >= $current_date);
                    $status_class = $is_upcoming ? "status-upcoming" : "status-departed";
                    $status_text = $is_upcoming ? "UPCOMING" : "DEPARTED";
                ?>
                    <li class="ticket-item">
                        <div>
                            <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span><br>
                            <strong style="color:var(--primary); font-size:22px"><?php echo $t['SOURCE'] ?> ✈️ <?php echo $t['DESTINATION'] ?></strong><br>
                            <span style="color:var(--text-muted); font-size:15px">📅 <?php echo date('M d, Y', strtotime($t['DATE_OF_TRAVEL'])) ?> • 🕒 <?php echo $t['DEPARTURE'] ?></span>
                            <span style="display:inline-block; margin-left:15px; color:#555; font-size:13px;">Class: <b><?php echo $t['TYPE'] ?></b></span>
                        </div>
                        <div style="text-align: right;">
                            <span style="display:block; margin-bottom:10px; font-weight:700; font-size:18px; color:var(--secondary);">$<?php echo $t['PRICE'] ?></span>
                            <div style="display:flex; gap:10px; justify-content: flex-end;">
                                <?php if($is_upcoming): ?>
                                    <a href="cancel_booking.php?id=<?php echo $t['TICKET_NO']; ?>" class="cancel-btn" onclick="return confirm('Are you sure you want to cancel this booking? This action cannot be undone.')">Cancel</a>
                                <?php endif; ?>
                                <a href="reviewticket.php?id=<?php echo $t['TICKET_NO']; ?>" class="btn btn-primary" style="font-size: 13px; padding: 6px 12px">View E-Ticket</a>
                            </div>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>
    </div>
</body>
</html>
