<?php
session_start();
include('db_connect.php');

if(isset($_GET['job_id'])) {
    $job_id = intval($_GET['job_id']);
    
    // 1. Get the accepted booking and the price of the job
    $info_q = mysqli_query($conn, "
        SELECT b.id as booking_id, t.price, b.freelancer_id 
        FROM bookings b 
        JOIN tasks t ON b.task_id = t.id 
        WHERE b.task_id = '$job_id' AND b.status = 'accepted'
        LIMIT 1
    ");
    $info = mysqli_fetch_assoc($info_q);

    if($info) {
        $booking_id = $info['booking_id'];
        $amount = $info['price'];

        // 2. Update Job to 'closed'
        mysqli_query($conn, "UPDATE tasks SET status = 'closed' WHERE id = '$job_id'");

        // 3. Update Booking to 'completed'
        mysqli_query($conn, "UPDATE bookings SET status = 'completed' WHERE id = '$booking_id'");

        // 4. Insert Payment record (This makes the money show up in the freelancer's dashboard)
        $payment_sql = "INSERT INTO payments (booking_id, amount, status, created_at) 
                        VALUES ('$booking_id', '$amount', 'released', NOW())";
        
        if(mysqli_query($conn, $payment_sql)) {
            header("Location: manage_jobs.php?msg=Job Completed & Payment Released");
        }
    } else {
        echo "<script>alert('Error: You must accept an applicant before you can complete this job.'); window.history.back();</script>";
    }
}
?>