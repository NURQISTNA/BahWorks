<?php
session_start();
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // IMPORTANT: Use the ID from the session, not a hardcoded number
    $creator_id = $_SESSION['user_id']; 
    $title = $_POST['title'];
    $cat_id = $_POST['category_id'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    $desc = $_POST['description'];

    $sql = "INSERT INTO tasks (created_by, category_id, title, description, price, location, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'active')";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissds", $creator_id, $cat_id, $title, $desc, $price, $location);

    if ($stmt->execute()) {
        header("Location: employer_dashboard.php?success=1");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>