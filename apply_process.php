<?php
// Make sure session_start() is here if not in db_connect.php
session_start(); 
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    // 1. Get IDs from form and session
    $job_id = intval($_POST['job_id']);
    $freelancer_id = $_SESSION['user_id'];

    // 2. Check if already applied using your actual table 'bookings'
    // Based on image_7f0844.png, columns are task_id and freelancer_id
    $check = $conn->prepare("SELECT id FROM bookings WHERE task_id = ? AND freelancer_id = ?");
    $check->bind_param("ii", $job_id, $freelancer_id);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        echo "<script>alert('You have already applied for this gig!'); window.history.back();</script>";
    } else {
        // 3. Insert into 'bookings' table
        // We set status to 'pending' as it's a new request
        $stmt = $conn->prepare("INSERT INTO bookings (task_id, freelancer_id, status) VALUES (?, ?, 'pending')");
        $stmt->bind_param("ii", $job_id, $freelancer_id);
        
        if ($stmt->execute()) {
            echo "<script>alert('Application submitted successfully!'); window.location='freelancer_feed.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
} else {
    // Redirect if not logged in or not a POST request
    header("Location: login.php");
    exit();
}
?>