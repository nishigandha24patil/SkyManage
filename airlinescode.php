<?php
require_once "dbconnection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Airlines Database</title>
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <nav class="navbar container">
        <a href="admindashboard.php" class="brand">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="var(--primary)">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
            </svg>
            SkyManage DB
        </a>
        <ul>
            <li><a href="airlinescode.php" class="active">Airlines Codes</a></li>
            <li><a href="admin_form.html">Add Flights</a></li>
            <li><a href="admindashboard.php">Dashboard</a></li>
        </ul>
    </nav>

    <div class="container mt-2">
        <div style="display:flex; justify-content:space-between; align-items:flex-end" class="mb-2">
            <div>
                <h1 style="font-size:32px">Registered Airlines</h1>
                <p style="color:var(--text-muted)">The airline registry operating within the system.</p>
            </div>
        </div>

        <div class="table-container" style="max-width: 600px;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Airline ID</th>
                        <th>Airlines Name</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $query=mysqli_query($con,"select * from airline");
                    while($rows=mysqli_fetch_array($query)) {
                ?>
                    <tr>
                        <td><strong><?php echo $rows['AIRLINE_ID'] ?></strong></td>
                        <td><?php echo $rows['AIRLINE_NAME'] ?></td>	
                    </tr>
                <?php	
                    }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>