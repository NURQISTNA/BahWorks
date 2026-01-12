<?php
session_start();
include 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $email = clean($_POST['email']);
    $password = $_POST['password'];

    if ($action == 'register') {
        $name = clean($_POST['name']);
        $role = clean($_POST['role']);
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        
        // Save to your 'users' table
        $sql = "INSERT INTO users (name, email, PasswordHash, role, status) VALUES ('$name', '$email', '$hashed', '$role', 'active')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = $role;
            
            // Redirect based on role
            header("Location: " . $role . "_dashboard.php");
            exit();
        }
    } else {
        // LOGIN PROCESS
        $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if ($user = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $user['PasswordHash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                
                header("Location: " . $user['role'] . "_dashboard.php");
                exit();
            }
        }
        header("Location: auth.php?mode=login&error=1");
    }
}
?>