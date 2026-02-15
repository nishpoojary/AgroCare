<?php
include "config.php";
session_start();

// Security: Only Admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_product'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']); // The SRC link

    $sql = "INSERT INTO fertilizers (name, price, description, image) 
            VALUES ('$name', '$price', '$desc', '$image_url')";
    
    if(mysqli_query($conn, $sql)){
        $msg = "Fertilizer added successfully using URL!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin | Add via URL</title>
    <style>
        .form-card { max-width: 500px; margin: 50px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #166534; font-family: sans-serif; }
        input, textarea, button { width: 100%; margin-bottom: 15px; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { background: #166534; color: white; border: none; font-weight: bold; cursor: pointer; }
        label { font-weight: bold; display: block; margin-bottom: 5px; color: #333; }
    </style>
</head>
<body style="background: #f0fdf4;">

<div class="form-card">
    <h2 style="color: #166534; text-align: center;">Add Product via Link</h2>
    
    <?php if(isset($msg)) echo "<p style='color:green; text-align:center;'>$msg</p>"; ?>

    <form method="POST">
        <label>Product Name</label>
        <input type="text" name="name" placeholder="e.g. Organic Nitrogen" required>

        <label>Price</label>
        <input type="number" step="0.01" name="price" placeholder="0.00" required>

        <label>Image Source (URL)</label>
        <input type="url" name="image_url" placeholder="https://example.com/image.jpg" required>

        <label>Description</label>
        <textarea name="description" rows="3" placeholder="Enter details..." required></textarea>

        <button type="submit" name="add_product">Save Product</button>
    </form>
</div>
</body>
</html>