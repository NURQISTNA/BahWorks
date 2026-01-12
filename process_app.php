<?php
session_start();
include('db_connect.php');

if(isset($_GET['action']) && isset($_GET['id']) && isset($_GET['job_id'])) {
    
    $action = $_GET['action'];
    $booking_id = mysqli_real_escape_string($conn, $_GET['id']);
    $job_id = mysqli_real_escape_string($conn, $_GET['job_id']);
    
    // Status must be 'hired' or 'rejected' per your SQL schema
    $status = ($action == 'accept') ? 'hired' : 'rejected';

    $sql = "UPDATE bookings SET status = '$status' WHERE id = '$booking_id'";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: view_freelancer.php?job_id=$job_id&msg=success");
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }
} else {
    header("Location: employer_dashboard.php");
    exit();
}
?>