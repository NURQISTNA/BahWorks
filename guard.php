<?php
function requireRole($r){
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $r) {
        header("Location: index.php");
        exit;
    }
}
?>