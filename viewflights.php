<?php
require_once "dbconnection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - All Flights</title>
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <nav class="navbar container">
        <a href="admindashboard.php" class="brand">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="var(--primary)">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
            </svg>
            SkyManage Admin
        </a>
        <ul>
            <li><a href="viewflights.php" class="active">All Flights</a></li>
            <li><a href="admindashboard.php">Dashboard</a></li>
            <li><a href="index.html">Home</a></li>
        </ul>
    </nav>

    <div class="container mt-2">
        <div style="display:flex; justify-content:space-between; align-items:flex-end" class="mb-2">
            <div>
                <h1 style="font-size:32px">All Flights Directory</h1>
                <p style="color:var(--text-muted)">A complete list of registered flight schedules and pricing.</p>
            </div>
            <a href="admin_form.html" class="btn btn-outline">+ Add Flight</a>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Source</th>
                        <th>Destination</th>
                        <th>Date</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Airline ID</th>
                        <th>Econ ($)</th>
                        <th>Bus ($)</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $query=mysqli_query($con,"select * from flight ORDER BY DATE DESC");
                    while($rows=mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><strong><?php echo $rows['FLIGHT_CODE']?></strong></td>
                        <td><?php echo $rows['SOURCE'] ?></td>
                        <td><?php echo $rows['DESTINATION'] ?></td>
                        <td><?php echo date('M d, Y', strtotime($rows['DATE'])); ?></td>
                        <td><?php echo $rows['DEPARTURE'] ?></td>
                        <td><?php echo $rows['ARRIVAL'] ?></td>
                        <td><?php echo $rows['DURATION'] ?></td>
                        <?php
                            $flight_date_time = strtotime($rows['DATE'] . ' ' . $rows['DEPARTURE']);
                            if ($flight_date_time < time()) {
                                echo "<td><span style='color: #d32f2f; font-size: 0.9em; padding: 2px 6px; background: #ffebee; border-radius: 4px; font-weight: bold;'>Departed</span></td>";
                            } else {
                                echo "<td><span style='color: #388e3c; font-size: 0.9em; padding: 2px 6px; background: #e8f5e9; border-radius: 4px; font-weight: bold;'>Upcoming</span></td>";
                            }
                        ?>
                        <td><?php echo $rows['AIRLINE_ID']?></td>
                        <td><?php echo $rows['PRICE_ECONOMY']?></td>
                        <td><?php echo $rows['PRICE_BUSINESS']?></td>
                    </tr>
                <?php	
                    }
                ?>
                </tbody>
            </table>
            <?php
            if(mysqli_num_rows($query) == 0) {
                echo "<p class='text-center mt-2' style='color:var(--text-muted); padding: 20px;'>No flights currently in the system.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>