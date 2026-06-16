<?php
session_start();
require_once "dbconnection.php";

if(!isset($_SESSION['user_passport'])) {
    echo "<script>alert('Please log in first to book a flight.'); window.location='passenger_login.php';</script>";
    exit;
}

if(isset($_POST['submit']))
{
	$firstname=$_POST['firstname'];
	$middlename=$_POST['middlename'];
	$lastname=$_POST['lastname'];
	$age=$_POST['age'];
	$sex=$_POST['Sex'];
	$phonenumber=$_POST['phonenumber'];
	$address=$_POST['address'];
	$passportnumber=$_POST['passportnumber'];
	
    if(strlen($passportnumber) != 8){
        echo "<script>alert('Passport Number should be 8 digits !'); window.history.back();</script>";
        exit;
    }

    if(!isset($_SESSION['booking_flight'])) {
        echo "<script>alert('Booking session expired. Please search again.'); window.location='searchflight.php';</script>";
        exit;
    }

	$flight = $_SESSION['booking_flight'];
    $price = $_SESSION['booking_price'];
    $type = $_SESSION['booking_type'];

	$sql="select * from passenger where PASSPORT_NO='$passportnumber'";
	$res=mysqli_query($con,$sql);
    if(mysqli_num_rows($res) == 0){
        $sql_insert="insert into passenger(FNAME,MNAME,LNAME,PASSPORT_NO,AGE,SEX,PHONE,ADDRESS,FLIGHT_CODE) values('$firstname','$middlename','$lastname','$passportnumber','$age','$sex','$phonenumber','$address','$flight')";
        mysqli_query($con,$sql_insert);
    }

	$query=mysqli_query($con,("select SOURCE,DESTINATION,DATE from flight where FLIGHT_CODE='$flight'"));
	$rows1=mysqli_fetch_array($query);
	$source=$rows1['SOURCE'];
	$destination=$rows1['DESTINATION'];
	$date=$rows1['DATE'];

	$sql_ticket="insert into ticket(PRICE,SOURCE,DESTINATION,DATE_OF_TRAVEL,PASSPORT_NO,FLIGHT_CODE,TYPE) values('$price','$source','$destination','$date','$passportnumber','$flight','$type')";
	if(mysqli_query($con,$sql_ticket))
	{
        $ticket_id = mysqli_insert_id($con);
        // Clear session cart
        unset($_SESSION['booking_flight']);
        unset($_SESSION['booking_price']);
        unset($_SESSION['booking_type']);

	    echo "<script>alert('Ticket Booked Successfully')</script>";
	    echo "<script>window.location='reviewticket.php?id=$ticket_id'</script>";
	}
	else
	{
	    echo"<script>alert('Ticket Booking Failed')</script>";
        echo "<script>window.history.back();</script>";
	}
} else {
    header("Location: index.html");
}
?>
