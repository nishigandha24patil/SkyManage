<?php
require_once "dbconnection.php";
$has_searched = false;
$flights = [];
$error_msg = "";

// Fetch Airlines for dropdown
$airline_query = mysqli_query($con, "SELECT AIRLINE_ID, AIRLINE_NAME FROM airline");
$airlines = [];
while ($row = mysqli_fetch_assoc($airline_query)) {
    $airlines[] = $row;
}

if (isset($_POST['submit']) || isset($_POST['search'])) {
    if (!empty($_POST['source']) && !empty($_POST['destination']) && !empty($_POST['date'])) {
        $source = mysqli_real_escape_string($con, $_POST['source']);
        $destination = mysqli_real_escape_string($con, $_POST['destination']);
        $date = mysqli_real_escape_string($con, $_POST['date']);
        $airline_id = isset($_POST['airline_id']) ? mysqli_real_escape_string($con, $_POST['airline_id']) : "";

        $sql = "SELECT f.*, a.AIRLINE_NAME FROM flight f JOIN airline a ON f.AIRLINE_ID = a.AIRLINE_ID WHERE f.SOURCE LIKE '%$source%' AND f.DESTINATION LIKE '%$destination%' AND f.DATE = '$date'";

        if ($airline_id != "") {
            $sql .= " AND f.AIRLINE_ID = '$airline_id'";
        }

        $query = mysqli_query($con, $sql);
        $has_searched = true;
        if (mysqli_num_rows($query) == 0) {
            $error_msg = "No flights available matching your search criteria.";
        } else {
            while ($row = mysqli_fetch_array($query)) {
                $flights[] = $row;
            }
        }
    } else {
        echo "<script>alert('Please Enter the details correctly')</script>";
    }
} else {
    // Default state: Show all available flights
    $query = mysqli_query($con, "SELECT f.*, a.AIRLINE_NAME FROM flight f JOIN airline a ON f.AIRLINE_ID = a.AIRLINE_ID ORDER BY f.DATE ASC LIMIT 10");
    while ($row = mysqli_fetch_assoc($query)) {
        $available_flights[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Search Flights</title>
    <link rel="stylesheet" href="global.css">
    <style>
        .hero-banner {
            background: linear-gradient(135deg, #1565C0 0%, #00B0FF 100%);
            padding: 80px 0 150px 0;
            color: white;
            text-align: center;
        }

        .search-widget-container {
            max-width: 1100px;
            margin: -80px auto 40px auto;
            position: relative;
            z-index: 10;
        }

        .search-widget {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 30px;
            margin-bottom: 30px;
        }

        .search-row {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            background: white;
        }

        .search-field {
            flex: 1;
            padding: 0 15px;
            border-right: 1px solid #eee;
            position: relative;
        }

        .search-field:last-of-type {
            border-right: none;
        }

        .search-field label {
            display: block;
            margin-bottom: 2px;
            font-size: 13px;
            color: #777;
            font-weight: normal;
        }

        .search-field input,
        .search-field select {
            width: 100%;
            border: none;
            padding: 5px 0;
            font-size: 18px;
            font-weight: 600;
            color: #333;
            outline: none;
            background: transparent;
        }

        .search-btn-large {
            background: #ff6d00;
            color: white;
            border: none;
            padding: 0 40px;
            font-size: 20px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
            height: 100%;
            margin-left: 15px;
            box-shadow: 0 4px 15px rgba(255, 109, 0, 0.3);
        }

        .search-btn-large:hover {
            background: #e65c00;
            transform: translateY(-2px);
        }

        /* Results Styles */
        .result-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #eee;
        }

        .flight-time {
            font-size: 22px;
            font-weight: 700;
            color: #333;
        }

        .flight-city {
            font-size: 14px;
            color: #777;
        }

        .flight-duration {
            position: relative;
            text-align: center;
            flex: 1;
            margin: 0 40px;
        }

        .flight-duration::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: #eee;
            z-index: 1;
        }

        .flight-duration-text {
            background: white;
            padding: 0 10px;
            position: relative;
            z-index: 2;
            color: #2196F3;
            font-size: 13px;
            font-weight: 600;
        }

        .price-col {
            text-align: right;
            margin-right: 30px;
        }

        .price-label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
        }

        .price-amount {
            font-size: 20px;
            font-weight: 700;
            color: #f44336;
        }

        .section-title {
            font-size: 24px;
            margin: 40px 0 20px 0;
            color: #333;
            border-left: 5px solid #2196F3;
            padding-left: 15px;
        }
    </style>
</head>

<body style="background-color: #f7f9fa;">
    <nav style="background: #1565C0;">
        <div class="navbar container" style="background: transparent; padding-top: 10px; padding-bottom: 10px;">
            <a href="index.html" class="brand"
                style="color: white; display:flex; align-items:center; gap:10px; text-decoration:none; font-weight:bold; font-size:20px;">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="white">
                    <path
                        d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" />
                </svg>
                SkyManage
            </a>
            <ul style="list-style:none; display:flex; gap:20px; margin:0; padding:0;">
                <li><a href="passenger_dashboard.php"
                        style="color: white; text-decoration:none; opacity:0.9;">My Bookings</a></li>
                <li><a href="passengerchoice.html" style="color: white; text-decoration:none; opacity:0.9;">Portal</a></li>
            </ul>
        </div>
    </nav>

    <div class="hero-banner">
        <h1 style="font-size: 42px; margin-bottom:10px;">Book Your Flight</h1>
        <p style="font-size: 18px; opacity: 0.9;">Transparent pricing. Instant confirmation.</p>
    </div>

    <div class="search-widget-container px-2">
        <!-- Search Section -->
        <div class="search-widget">
            <form action="searchflight.php" method="post" style="display:flex; flex-direction:column; gap:20px;">
                <div class="search-row">
                    <div class="search-field">
                        <label>FROM</label>
                        <input type="text" name="source" placeholder="Source City"
                            value="<?php echo isset($source) ? $source : ''; ?>" required>
                    </div>

                    <div class="search-field">
                        <label>TO</label>
                        <input type="text" name="destination" placeholder="Destination City"
                            value="<?php echo isset($destination) ? $destination : ''; ?>" required>
                    </div>

                    <div class="search-field">
                        <label>DEPARTURE</label>
                        <input type="date" name="date" value="<?php echo isset($date) ? $date : ''; ?>" required>
                    </div>

                    <div class="search-field">
                        <label>AIRLINE (Optional)</label>
                        <select name="airline_id">
                            <option value="">Any Airline</option>
                            <?php foreach ($airlines as $airline): ?>
                                <option value="<?php echo $airline['AIRLINE_ID']; ?>" <?php echo (isset($airline_id) && $airline_id == $airline['AIRLINE_ID']) ? 'selected' : ''; ?>>
                                    <?php echo $airline['AIRLINE_NAME']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" name="submit" class="search-btn-large">Search</button>
                </div>
            </form>
        </div>

        <!-- Search Results or Available Flights -->
        <?php if ($has_searched): ?>
            <h2 class="section-title">Search Results</h2>
            <?php if ($error_msg): ?>
                <div
                    style="background:white; padding:40px; border-radius:12px; text-align:center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <p style="color:#777; font-size:18px;"><?php echo $error_msg; ?></p>
                </div>
            <?php else: ?>
                <?php foreach ($flights as $flight): ?>
                    <div class="result-card">
                        <div style="flex:1">
                            <div style="font-weight:bold; color:#1565C0; margin-bottom:5px;"><?php echo $flight['AIRLINE_NAME']; ?>
                            </div>
                            <div class="flight-time"><?php echo $flight['DEPARTURE']; ?> - <?php echo $flight['ARRIVAL']; ?></div>
                            <div class="flight-city"><?php echo $flight['SOURCE']; ?> to <?php echo $flight['DESTINATION']; ?></div>
                        </div>
                        <div class="flight-duration">
                            <span class="flight-duration-text"><?php echo $flight['DURATION']; ?> •
                                <?php echo $flight['FLIGHT_CODE']; ?></span>
                        </div>
                        <div class="price-col">
                            <div class="price-label">Starts from</div>
                            <div class="price-amount">$<?php echo $flight['PRICE_ECONOMY']; ?></div>
                        </div>
                        <div>
                            <a href="postflightcodeeconomy.php?id=<?php echo urlencode($flight['FLIGHT_CODE']); ?>"
                                class="btn btn-primary"
                                style="padding: 10px 25px; background:#ff6d00; color:white; text-decoration:none; border-radius:8px; font-weight:bold;">Book</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php else: ?>
            <!-- Available Flights Section -->
            <h2 class="section-title">Available Flights by Admins</h2>
            <?php if (isset($available_flights) && count($available_flights) > 0): ?>
                <?php foreach ($available_flights as $flight): ?>
                    <div class="result-card">
                        <div style="flex:1">
                            <div style="font-weight:bold; color:#1565C0; margin-bottom:5px;"><?php echo $flight['AIRLINE_NAME']; ?>
                            </div>
                            <div class="flight-time"><?php echo $flight['DEPARTURE']; ?> - <?php echo $flight['ARRIVAL']; ?></div>
                            <div class="flight-city"><?php echo $flight['SOURCE']; ?> to <?php echo $flight['DESTINATION']; ?></div>
                            <div style="font-size:12px; color:#888; margin-top:5px;">Date: <?php echo $flight['DATE']; ?></div>
                        </div>
                        <div class="flight-duration">
                            <span class="flight-duration-text"><?php echo $flight['DURATION']; ?> •
                                <?php echo $flight['FLIGHT_CODE']; ?></span>
                        </div>
                        <div class="price-col">
                            <div class="price-label">Economy</div>
                            <div class="price-amount">$<?php echo $flight['PRICE_ECONOMY']; ?></div>
                        </div>
                        <div>
                            <a href="postflightcodeeconomy.php?id=<?php echo urlencode($flight['FLIGHT_CODE']); ?>"
                                class="btn btn-primary"
                                style="padding: 10px 25px; background:#1565C0; color:white; text-decoration:none; border-radius:8px; font-weight:bold;">Select</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="background:white; padding:40px; border-radius:12px; text-align:center;">
                    <p style="color:#777;">No flights currently listed by admins.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>
</body>

</html>