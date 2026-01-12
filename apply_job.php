<?php
session_start();
include('db_connect.php');

// Security check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'freelancer') {
    die("Unauthorized access.");
}

$job_id = intval($_GET['job_id']);
$freelancer_id = $_SESSION['user_id'];

// Check for existing application
$check = $conn->query("SELECT id FROM bookings WHERE task_id = $job_id AND freelancer_id = $freelancer_id");

if ($check->num_rows > 0) {
    echo "<script>alert('You have already applied for this gig!'); window.location.href='freelancer_feed.php';</script>";
} else {
    // Insert record with 'pending' status
    $sql = "INSERT INTO bookings (task_id, freelancer_id, status) VALUES ($job_id, $freelancer_id, 'pending')";
    
    if ($conn->query($sql)) {
        echo "<script>alert('Application successful! BahWorks will notify the employer.'); window.location.href='freelancer_feed.php';</script>";
    } else {
        echo "Database Error: " . $conn->error;
    }
}
?>