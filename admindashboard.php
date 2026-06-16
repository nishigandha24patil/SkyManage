<?php
require_once "dbconnection.php";
$flight_count = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM flight"))[0] ?? 0;
$airline_count = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM airline"))[0] ?? 0;
$passenger_count = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM passenger"))[0] ?? 0;
$revenue_total = mysqli_fetch_row(mysqli_query($con, "SELECT SUM(PRICE) FROM ticket"))[0] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Admin Dashboard</title>
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <nav class="navbar container">
        <a href="admindashboard.php" class="brand">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="var(--primary)">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
            </svg>
            SkyManage Setup
        </a>
        <ul>
            <li><a href="admindashboard.php" class="active">Dashboard</a></li>
            <li><a href="index.html">Logout</a></li>
        </ul>
    </nav>

    <div class="container mt-2">
        <div style="display:flex; justify-content:space-between; align-items:center" class="mb-2">
            <div>
                <h1 style="font-size:32px">Admin Dashboard</h1>
                <p style="color:var(--text-muted)">Welcome back, manage your aviation network below.</p>
            </div>
            <a href="admin_form.html" class="btn btn-primary">+ Add New Flight</a>
        </div>

        <div class="dashboard-grid">
            <div class="stat-card">
                <h3><?php echo $flight_count; ?></h3>
                <p>Active Flights</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $airline_count; ?></h3>
                <p>Partner Airlines</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $passenger_count; ?></h3>
                <p>Registered Passengers</p>
            </div>
            <div class="stat-card">
                <h3 style="color:var(--secondary)">$<?php echo number_format((float)$revenue_total); ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>

        <h2 class="mb-2">Flight Operations</h2>
        <div class="dashboard-grid">
            <div class="card text-center" style="cursor:pointer;" onclick="window.location='viewflights.php'">
                <p>📊 View All Flights</p>
                <div class="mt-2"><span class="btn btn-outline" style="padding: 8px 15px; font-size: 13px;">Browse Schedule</span></div>
            </div>
            <div class="card text-center" style="cursor:pointer;" onclick="window.location='modifyadmindetails.html'">
                <p>✏️ Modify Timings & Fares</p>
                <div class="mt-2"><span class="btn btn-outline" style="padding: 8px 15px; font-size: 13px;">Update Details</span></div>
            </div>
            <div class="card text-center" style="cursor:pointer;" onclick="window.location='deletedetails.html'">
                <p>🗑️ Cancel Flights</p>
                <div class="mt-2"><span class="btn btn-outline" style="padding: 8px 15px; font-size: 13px; border-color:#d32f2f; color:#d32f2f;">Remove Operation</span></div>
            </div>
        </div>
    </div>
</body>
</html>
