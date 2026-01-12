<?php
session_start();
include('db_connect.php');

if(isset($_GET['id'])) {
    $job_id = mysqli_real_escape_string($conn, $_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Verify ownership before deleting
    $check = mysqli_query($conn, "SELECT id FROM tasks WHERE id = '$job_id' AND created_by = '$user_id'");
    
    if(mysqli_num_rows($check) > 0) {
        // First delete bookings/applicants related to this job to avoid SQL errors
        mysqli_query($conn, "DELETE FROM bookings WHERE task_id = '$job_id'");
        // Then delete the job
        mysqli_query($conn, "DELETE FROM tasks WHERE id = '$job_id'");
        
        header("Location: manage_jobs.php?msg=deleted");
    } else {
        header("Location: manage_jobs.php?msg=error");
    }
}
?>