<?php
session_start();
require_once "dbconnection.php";

if(!isset($_SESSION['user_passport'])) {
    header("Location: passenger_login.php");
    exit;
}

if(isset($_GET['id'])) {
    $ticket_id = mysqli_real_escape_string($con, $_GET['id']);
    $passport = $_SESSION['user_passport'];

    // Verify ownership before deleting
    $check = mysqli_query($con, "SELECT * FROM ticket WHERE TICKET_NO='$ticket_id' AND PASSPORT_NO='$passport'");
    if(mysqli_num_rows($check) > 0) {
        $delete = mysqli_query($con, "DELETE FROM ticket WHERE TICKET_NO='$ticket_id'");
        if($delete) {
            echo "<script>alert('Booking successfully cancelled and deleted.'); window.location='passenger_dashboard.php';</script>";
        } else {
            echo "<script>alert('Error: Could not cancel booking.'); window.location='passenger_dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Unauthorized action.'); window.location='passenger_dashboard.php';</script>";
    }
} else {
    header("Location: passenger_dashboard.php");
}
?>
