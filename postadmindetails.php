<?php 
	$flag=0;
	require_once "dbconnection.php";
	if(isset($_POST['submit']))
	{
		$country = mysqli_real_escape_string($con, trim($_POST['country']));
		$state = mysqli_real_escape_string($con, trim($_POST['state']));
		$city = mysqli_real_escape_string($con, trim($_POST['source']));
		$airportname = mysqli_real_escape_string($con, trim($_POST['airportname']));
		$source = mysqli_real_escape_string($con, trim($_POST['source']));
		$destination = mysqli_real_escape_string($con, trim($_POST['destination']));
		$departure = mysqli_real_escape_string($con, trim($_POST['departure']));
		$arrival = mysqli_real_escape_string($con, trim($_POST['arrival']));
		$duration = mysqli_real_escape_string($con, trim($_POST['duration']));
		$airlinesid = mysqli_real_escape_string($con, trim($_POST['airlinesid']));
		$flightcode = mysqli_real_escape_string($con, trim($_POST['flightcode']));
		$date = mysqli_real_escape_string($con, trim($_POST['date']));
		$economyclass = mysqli_real_escape_string($con, trim($_POST['economyclass']));
		$businessclass = mysqli_real_escape_string($con, trim($_POST['businessclass']));
		$students = mysqli_real_escape_string($con, trim($_POST['students']));
		$diff = mysqli_real_escape_string($con, trim($_POST['diff']));

		$sql="select * from airline where AIRLINE_ID='$airlinesid'";
		$res=mysqli_query($con,$sql);
		if(mysqli_num_rows($res)>0){
			$sql="select * from flight where FLIGHT_CODE='$flightcode'";
			$res=mysqli_query($con,$sql);
			if(mysqli_num_rows($res)==0){
				if(strlen($flightcode)<=10){
				$sql1="insert ignore into city(C_NAME,STATE,COUNTRY) values ('$city','$state','$country')";
				if(mysqli_query($con,$sql1))
				{
				$flag=$flag+1;
				}
				$sql2="insert ignore into airport(A_NAME,STATE,COUNTRY,C_NAME) values ('$airportname','$state','$country','$city')";
				if(mysqli_query($con,$sql2))
				{
				$flag=$flag+1;
				}
				$sql4="insert ignore into contains(A_NAME,AIRLINE_ID) values('$airportname','$airlinesid')";
				if(mysqli_query($con,$sql4))
				{
				$flag=$flag+1;
				}
				$sql5="insert into flight(SOURCE,DESTINATION,DEPARTURE,ARRIVAL,DURATION,FLIGHT_CODE,AIRLINE_ID,PRICE_BUSINESS,PRICE_ECONOMY,PRICE_STUDENTS,PRICE_DIFFERENTLYABLED,DATE) values('$source','$destination','$departure','$arrival','$duration','$flightcode','$airlinesid','$businessclass','$economyclass','$students','$diff','$date')";
				if(mysqli_query($con,$sql5))
				{
				$flag=$flag+1;
				}
				if ($flag==4)
				{
				echo "<script>alert('Inserted successfully')</script>";
				echo "<script>window.location='index.html'</script>";
				}
				else
				{
				echo "<script>alert('Insertion Failed')</script>";
				}
				}
				else{
					echo "<script>alert('Flight Code should be up to 10 characters')</script>";
					echo "<script>window.location='admin_form.html'</script>";
				}
				}
				else{
					echo "<script>alert('Duplicate Flight Code !')</script>";
					echo "<script>window.location='admin_form.html'</script>";
				}
			}
		else{
			echo "<script>alert('Airline ID \'$airlinesid\' not found in database. Please check the Airline Matrix.')</script>";
			echo "<script>window.location='admin_form.html'</script>";
		}
	}
?>