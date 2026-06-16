<?php
    session_start();
	require_once "dbconnection.php";
    
    if(!isset($_GET['id'])) {
        echo "<script>alert('Invalid Ticket ID. Redirecting to home...'); window.location='index.html'</script>";
        exit;
    }

    $ticket_id = mysqli_real_escape_string($con, $_GET['id']);
    
    // Perform a singular, secure JOIN query to pull all relevant static data
    $sql = "SELECT t.*, f.ARRIVAL, f.DEPARTURE, f.DURATION, a.AIRLINE_NAME, p.FNAME, p.LNAME, p.AGE, p.SEX 
            FROM ticket t 
            JOIN flight f ON t.FLIGHT_CODE = f.FLIGHT_CODE 
            JOIN airline a ON f.AIRLINE_ID = a.AIRLINE_ID 
            JOIN passenger p ON t.PASSPORT_NO = p.PASSPORT_NO 
            WHERE t.TICKET_NO = '$ticket_id'";
            
    $query = mysqli_query($con, $sql);
    $rows = mysqli_fetch_array($query);

    if (!$rows) {
		echo "<script>alert('Ticket not found or your session threw an error. Redirecting to portal.'); window.location='passenger_dashboard.php';</script>";
		exit;
	}

    // Populate variables securely
	$ticketno=$rows['TICKET_NO'];
    $passportno=$rows['PASSPORT_NO'];
	$flight=$rows['FLIGHT_CODE'];
	$source=$rows['SOURCE'];
	$destination=$rows['DESTINATION'];
	$date=$rows['DATE_OF_TRAVEL'];
	$fname=$rows['FNAME'];
	$lname=$rows['LNAME'];
	$age=$rows['AGE'];
	$sex=$rows['SEX'];
	$arrival=$rows['ARRIVAL'];
	$departure=$rows['DEPARTURE'];
	$airlinename=$rows['AIRLINE_NAME'];
	$price=$rows['PRICE'];
	$type=$rows['TYPE'];

    // We no longer DELETE the records, because they belong in the database for the user's portal!
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - E-Ticket</title>
    <link rel="stylesheet" href="global.css">
    <style>
        .ticket-detail { display: flex; justify-content: space-between; border-bottom: 1px solid #f0f0f0; padding: 12px 0; }
        .ticket-detail:last-child { border-bottom: none; }
        .ticket-label { color: var(--text-muted); font-weight: 500; }
        .ticket-value { font-weight: 600; color: var(--text-main); }
        @media print {
            .navbar, .d-print-none { display: none !important; }
            body, .container { padding: 0 !important; margin: 0 !important; background: white !important; }
            .card { box-shadow: none !important; border: 1px solid #ddd; max-width: 100% !important; margin-top: 50px !important;}
        }
    </style>
</head>
<body>
    <nav class="navbar container d-print-none">
        <a href="index.html" class="brand">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="var(--primary)">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
            </svg>
            SkyManage Passenger Portal
        </a>
        <ul>
            <li><a href="passenger_dashboard.php">Dashboard</a></li>
        </ul>
    </nav>

    <div class="container mt-2" style="display:flex; justify-content:center; padding-bottom: 50px;">
        <div class="card" style="width: 100%; max-width: 600px;">
            <div style="background: var(--primary); padding: 20px; border-radius: var(--border-radius) var(--border-radius) 0 0; margin: -30px -30px 20px -30px; text-align: center; color: white;">
                <h2 style="font-size:24px; margin:0;">Official E-Ticket</h2>
                <p style="margin: 5px 0 0 0; opacity: 0.9;">Booking Reference: <?php echo $ticketno ?></p>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Passenger Info Column -->
                <div>
                    <h3 style="margin-bottom:15px; color:var(--primary); font-size:16px;">Passenger Info</h3>
                    <div class="ticket-detail">
                        <span class="ticket-label">Name</span>
                        <span class="ticket-value"><?php echo $fname . " " . $lname ?></span>
                    </div>
                    <div class="ticket-detail">
                        <span class="ticket-label">Passport</span>
                        <span class="ticket-value"><?php echo $passportno ?></span>
                    </div>
                    <div class="ticket-detail">
                        <span class="ticket-label">Age/Sex</span>
                        <span class="ticket-value"><?php echo $age . " / " . $sex ?></span>
                    </div>
                </div>

                <!-- Flight Info Column -->
                <div>
                    <h3 style="margin-bottom:15px; color:var(--primary); font-size:16px;">Flight Itinerary</h3>
                    <div class="ticket-detail">
                        <span class="ticket-label">Airline</span>
                        <span class="ticket-value"><?php echo $airlinename ?></span>
                    </div>
                    <div class="ticket-detail">
                        <span class="ticket-label">Flight</span>
                        <span class="ticket-value"><?php echo $flight ?></span>
                    </div>
                    <div class="ticket-detail">
                        <span class="ticket-label">Route</span>
                        <span class="ticket-value"><?php echo $source . " to " . $destination ?></span>
                    </div>
                    <div class="ticket-detail">
                        <span class="ticket-label">Date</span>
                        <span class="ticket-value"><?php echo date('M d, Y', strtotime($date)) ?></span>
                    </div>
                    <div class="ticket-detail">
                        <span class="ticket-label">Times</span>
                        <span class="ticket-value"><?php echo $departure . " - " . $arrival ?></span>
                    </div>
                </div>
            </div>

            <!-- Total Price Table -->
            <div style="margin-top: 30px; background: #f8f9fa; padding: 15px; border-radius: 8px;">
                <div class="ticket-detail" style="border: none; padding: 0;">
                    <span class="ticket-label">Class</span>
                    <span class="ticket-value"><?php echo $type ?></span>
                </div>
                <div class="ticket-detail" style="border: none; padding: 10px 0 0 0;">
                    <span class="ticket-label" style="font-size:18px;">Total Paid</span>
                    <span class="ticket-value" style="font-size:20px; color:var(--secondary);">$<?php echo $price ?></span>
                </div>
            </div>

            <div class="text-center d-print-none" style="margin-top: 30px;">
                <a href="passenger_dashboard.php" class="btn btn-primary">Return to Portal</a>
                <button onclick="window.print()" class="btn btn-outline" style="margin-left: 10px; background-color: white;">🖨️ Print E-Ticket</button>
            </div>
        </div>
    </div>
</body>
</html>