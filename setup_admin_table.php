<?php
include "config.php";

$user = "admin_master";
$email = "admin@agrismart.com";
$pass = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, email, password) VALUES ('$user', '$email', '$pass')";

if(mysqli_query($conn, $sql)) {
    echo "Admin Table entry created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>