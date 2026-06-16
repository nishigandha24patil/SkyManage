<?php 
require_once "dbconnection.php";
if(isset($_POST['submit']))
{
	$count=0;
	$catch=$_POST['flightcode'];
	$sql="select * from flight where FLIGHT_CODE='$catch'";
	$res=mysqli_query($con,$sql);
	if(mysqli_num_rows($res)>0)
	{
		while($row=mysqli_fetch_assoc($res))
		{
			if($catch==$row['FLIGHT_CODE'])
			{
				$duration=$row['DURATION'];
				$arrival=$row['ARRIVAL'];
				$departure=$row['DEPARTURE'];
				$economyclass=$row['PRICE_ECONOMY'];
				$businessclass=$row['PRICE_BUSINESS'];
				$students=$row['PRICE_STUDENTS'];
				$diff=$row['PRICE_DIFFERENTLYABLED'];
				$count+=1;
			}
			else
			{
				$count=0;
			}
		}
	}
	if($count==0)
	{
		echo "<script>alert('Flight Code not in database')</script>";
		echo "<script>window.location='modifyadmindetails.html'</script>";
		exit;
	}
	$sql="insert into selected(FLIGHT_CODE) values('$catch')";
	$res=mysqli_query($con,$sql);
} else {
	header("Location: modifyadmindetails.html");
	exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Edit Flight Details</title>
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <nav class="navbar container">
        <a href="admindashboard.php" class="brand">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="var(--primary)">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
            </svg>
            SkyManage Operations
        </a>
        <ul>
            <li><a href="admindashboard.php">Dashboard</a></li>
            <li><a href="index.html">Home</a></li>
        </ul>
    </nav>

    <div class="container mt-2" style="display:flex; justify-content:center; padding-bottom: 50px;">
        <div class="card" style="width: 100%; max-width: 600px;">
            <h2 class="mb-2 text-center" style="font-size:24px;">Update Flight Itinerary</h2>
            <p class="text-center" style="color:var(--text-muted); margin-bottom:30px;">Modify the details for Flight Code <strong style="color:var(--text-main)"><?php echo $catch; ?></strong>.</p>
            
            <form action="modifyflightdetails.php" method="post">
                <h3 style="margin-bottom:15px; color:var(--primary); font-size:16px;">Schedule Updates</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Departure Time</label>
                        <input type="text" name="departure" class="form-control" placeholder="<?php echo $departure ?>">
                    </div>
                    <div class="form-group">
                        <label>Arrival Time</label>
                        <input type="text" name="arrival" class="form-control" placeholder="<?php echo $arrival ?>">
                    </div>
                </div>

                <div class="form-group mb-2">
                    <label>Flight Duration</label>
                    <input type="text" name="duration" class="form-control" placeholder="<?php echo $duration ?>">
                </div>

                <h3 style="margin-bottom:15px; color:var(--primary); font-size:16px;">Price Updates</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Business Class ($)</label>
                        <input type="number" name="businessclass" class="form-control" placeholder="<?php echo $businessclass ?>">
                    </div>
                    <div class="form-group">
                        <label>Economy Class ($)</label>
                        <input type="number" name="economyclass" class="form-control" placeholder="<?php echo $economyclass ?>">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Student Rate ($)</label>
                        <input type="number" name="students" class="form-control" placeholder="<?php echo $students ?>">
                    </div>
                    <div class="form-group">
                        <label>Accessibility Rate ($)</label>
                        <input type="number" name="diff" class="form-control" placeholder="<?php echo $diff ?>">
                    </div>
                </div>
                
                <div class="text-center mt-2">
                    <button type="submit" name="submit" class="btn btn-primary" style="width: 100%;">Commit Adjustments</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>