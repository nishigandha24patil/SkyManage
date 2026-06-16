<?php
session_start();
require_once "dbconnection.php";
if(isset($_GET['id']))
{
	$id=$_GET['id'];
	$sql1="select PRICE_DIFFERENTLYABLED from flight where FLIGHT_CODE='$id'";
    $query=mysqli_query($con,$sql1);
    if($rows=mysqli_fetch_array($query)){
        $_SESSION['booking_flight'] = $id;
        $_SESSION['booking_price'] = $rows['PRICE_DIFFERENTLYABLED'];
        $_SESSION['booking_type'] = 'DIFFERENTLY ABLED';
        echo "<script>window.location='Passenger_Details.php'</script>";
    } else {
        echo "<script>alert('Error: Flight not found')</script>";
        echo "<script>window.location='index.html'</script>";
    }
}
else{
	echo "<script>alert('Click Select text !')</script>";
	echo "<script>window.location='index.html'</script>";
}
?>