<?php
session_start();
include('db_connect.php');

if(isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action']; // 'accept' or 'decline'
    $booking_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Determine the status based on the button clicked
    $status = ($action == 'accept') ? 'accepted' : 'rejected';

    // Update the booking status in the database
    $sql = "UPDATE bookings SET status = '$status' WHERE id = '$booking_id'";
    
    if(mysqli_query($conn, $sql)) {
        // Redirect back with a success message
        header("Location: view_freelancer.php?job_id=" . $_GET['job_id'] . "&msg=success");
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>