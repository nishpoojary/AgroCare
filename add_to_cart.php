<?php
include "config.php";

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

mysqli_query($conn,"INSERT INTO orders (user_id,fertilizer_id,quantity)
VALUES ('$user_id','$id',1)");

echo "Order Placed Successfully!";
?>
