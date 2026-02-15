<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if(isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $p_id = mysqli_real_escape_string($conn, $_GET['id']);
    $u_id = $_SESSION['user_id'];

    // This uses 'product_id' to match the new table
    $query = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$u_id', '$p_id', 1)";
    
    if(mysqli_query($conn, $query)) {
        header("Location: view_cart.php");
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
} else {
    header("Location: user_dashboard.php");
}
?>