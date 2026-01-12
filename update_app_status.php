<?php
session_start();
include('db_connect.php');

// Security: Only Employers can change applicant status
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'employer') {
    header("Location: auth.php");
    exit();
}

if(isset($_GET['id']) && isset($_GET['status'])) {
    $booking_id = intval($_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;

    // Update the booking status
    $query = "UPDATE bookings SET status = '$status' WHERE id = $booking_id";
    
    if(mysqli_query($conn, $query)) {
        // Optional: If hired, update the task/gig status to assigned
        if ($status === 'accepted' && $job_id > 0) {
            mysqli_query($conn, "UPDATE tasks SET status = 'assigned' WHERE id = $job_id");
        }

        // Redirect back with a success message
        if($job_id > 0) {
            header("Location: view_freelancer.php?job_id=" . $job_id . "&msg=hired");
        } else {
            header("Location: manage_jobs.php?success=1");
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: employer_dashboard.php");
}
?>