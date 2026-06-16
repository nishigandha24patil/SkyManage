<?php
require_once "dbconnection.php";
if(isset($_POST['submit']))
{
	$count=0;
	$flag=0;
	$passportno=$_POST['passportno'];
	$ticketno=$_POST['ticketnumber'];
	$sql="select * from passenger where PASSPORT_NO='$passportno'";
	$res=mysqli_query($con,$sql);
	if(mysqli_num_rows($res)>0)
	{
		while($row=mysqli_fetch_assoc($res))
		{
			if($passportno==$row['PASSPORT_NO'])
			{
				$fname=$row['FNAME'];
				$mname=$row['MNAME'];
				$lname=$row['LNAME'];
				$age=$row['AGE'];
				$sex=$row['SEX'];
				$phone=$row['PHONE'];
				$address=$row['ADDRESS'];
				$count+=1;
			}
			else
			{
				$count=0;
			}
		}
	}
	$sql="select * from ticket where TICKET_NO='$ticketno'";
	$res=mysqli_query($con,$sql);
	if(mysqli_num_rows($res)>0)
	{
		while($row=mysqli_fetch_assoc($res))
		{
			if($ticketno==$row['TICKET_NO'])
			{
				if($passportno=$row['PASSPORT_NO']){
					$flag+=1;
				}
			}
			else
			{
				$flag=0;
			}
		}
	}
	if($count==0)
	{
		echo "<script>alert('No such Tickets found !')</script>";
		echo "<script>window.location='modifypassengerdetails.html'</script>";
	}
	if($flag==0)
	{
		echo "<script>alert('No such Tickets found !')</script>";
		echo "<script>window.location='modifypassengerdetails.html'</script>";
	}
	if(($count!=0)&&($flag!=0)){
	$sql="insert into pass(PASSPORT_NO) values('$passportno')";
	$res=mysqli_query($con,$sql);
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyManage - Update Passenger Detail</title>
    <link rel="stylesheet" href="global.css">
</head>
<body>
    <nav class="navbar container">
        <a href="index.html" class="brand">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="var(--primary)">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
            </svg>
            SkyManage Hub
        </a>
        <ul>
            <li><a href="passengerchoice.html">Portal</a></li>
            <li><a href="index.html">Home</a></li>
        </ul>
    </nav>

    <div class="container mt-2" style="display:flex; justify-content:center; padding-bottom: 50px;">
        <div class="card" style="width: 100%; max-width: 600px;">
            <h2 class="mb-2 text-center" style="font-size:24px;">Update Profile Details</h2>
            <p class="text-center" style="color:var(--text-muted); margin-bottom:30px;">Make corrections to your booked passenger information.</p>
            
            <form action="modifypassengerdetails.php" method="post">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="firstname" class="form-control" placeholder="<?php echo $fname ?>">
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" class="form-control" placeholder="<?php echo $lname ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Middle Name</label>
                    <input type="text" name="middlename" class="form-control" placeholder="<?php if($mname!=NULL){echo $mname;}else{echo 'Middle Name';} ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="age" class="form-control" placeholder="<?php echo $age ?>">
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <input type="text" name="Sex" class="form-control" placeholder="<?php echo $sex ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phonenumber" class="form-control" placeholder="<?php echo $phone ?>">
                </div>

                <div class="form-group">
                    <label>Current Address</label>
                    <input type="text" name="address" class="form-control" placeholder="<?php echo $address ?>">
                </div>
                
                <div class="text-center mt-2">
                    <button type="submit" name="submit" class="btn btn-primary" style="width: 100%;">Save Modifications</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>