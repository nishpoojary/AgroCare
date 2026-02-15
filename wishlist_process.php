<?php
include "config.php";
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){
    $u_id = $_SESSION['user_id'];
    $f_id = intval($_GET['id']);

    // Check if it already exists
    $check = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id = '$u_id' AND fertilizer_id = '$f_id'");
    
    if(mysqli_num_rows($check) == 0){
        // INSERT with current timestamp
        $query = "INSERT INTO wishlist (user_id, fertilizer_id, added_date) VALUES ('$u_id', '$f_id', NOW())";
        mysqli_query($conn, $query);
    } else {
        // OPTIONAL: Update the date so it moves to the top even if it was already there
        mysqli_query($conn, "UPDATE wishlist SET added_date = NOW() WHERE user_id = '$u_id' AND fertilizer_id = '$f_id'");
    }
    
    header("Location: view_wishlist.php");
    exit();
}
?>