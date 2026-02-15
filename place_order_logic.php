<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (isset($_POST['place_order'])) {
    $u_id = $_SESSION['user_id'];
    $f_id = mysqli_real_escape_string($conn, $_POST['fertilizer_id']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $total = mysqli_real_escape_string($conn, $_POST['total_amount']);
    $order_date = date("Y-m-d H:i:s");

    // Insert order into database
    $query = "INSERT INTO orders (user_id, fertilizer_id, amount, address, order_date, status) 
              VALUES ('$u_id', '$f_id', '$total', '$address', '$order_date', 'Pending')";

    if (mysqli_query($conn, $query)) {
        // Optional: Clear this item from cart if it was there
        mysqli_query($conn, "DELETE FROM cart_table WHERE user_id = '$u_id' AND fertilizer_id = '$f_id' LIMIT 1");
        
        header("Location: view_order.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: user_dashboard.php");
    exit();
}
?>