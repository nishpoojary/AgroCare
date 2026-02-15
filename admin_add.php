<?php
include "config.php";

// Standardize session handling to prevent the header warning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_btn'])){
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $desc  = mysqli_real_escape_string($conn, $_POST['desc']);
    $stock = $_POST['stock'];
    
    // Create folder if missing
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $file_name = time() . "_" . basename($_FILES["image_file"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
        // Query matches your specific AgroCare table structure
        $query = "INSERT INTO fertilizers (name, image, description, price, stock) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssdi", $name, $target_file, $desc, $price, $stock);
        
        if($stmt->execute()){
            header("Location: admin_dashboard.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Fertilizer | AgroCare</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 400px; border-top: 5px solid #166534; }
        h2 { color: #166534; text-align: center; margin-bottom: 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; color: #475569; font-size: 0.9rem; }
        input, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #166534; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 20px; }
    </style>
</head>
<body>
<div class="form-card">
    <h2>Add Fertilizer</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Fertilizer Name</label>
        <input type="text" name="name" required>
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" required>
        <label>Stock Quantity</label>
        <input type="number" name="stock" required>
        <label>Product Image</label>
        <input type="file" name="image_file" accept="image/*" required>
        <label>Description</label>
        <textarea name="desc" rows="3" required></textarea>
        <button type="submit" name="add_btn">SAVE PRODUCT</button>
        <p style="text-align:center;"><a href="admin_dashboard.php" style="color:#64748b; text-decoration:none;">Cancel</a></p>
    </form>
</div>
</body>
</html>