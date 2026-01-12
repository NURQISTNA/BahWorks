<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bahworks_db";

// Direct connection (Simple & Stable)
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Global cleaning function (Safe from errors)
if (!function_exists('clean')) {
    function clean($data) {
        global $conn;
        $data = trim($data);
        $data = strip_tags($data);
        $data = htmlspecialchars($data);
        return mysqli_real_escape_string($conn, $data);
    }
}
?>