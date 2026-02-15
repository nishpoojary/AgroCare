<?php
include "config.php";

// 1. Get ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2. Process Update
if (isset($_POST['btn_update'])) {
    $name = $_POST['p_name'];
    $price = $_POST['p_price'];
    $desc = $_POST['p_desc'];

    $stmt = $conn->prepare("UPDATE fertilizers SET name=?, price=?, description=? WHERE id=?");
    $stmt->bind_param("sdsi", $name, $price, $desc, $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Product Updated!'); window.location='admin_dashboard.php';</script>";
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// 3. Fetch current data for this ID
$res = $conn->query("SELECT * FROM fertilizers WHERE id = $id");
$data = $res->fetch_assoc();

if (!$data) {
    die("Product not found in database! Check if ID $id exists.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .save-btn { background: #166534; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Edit Product #<?php echo $id; ?></h3>
        <form method="POST">
            <label>Name</label>
            <input type="text" name="p_name" value="<?php echo htmlspecialchars($data['name']); ?>" required>
            
            <label>Price</label>
            <input type="number" step="0.01" name="p_price" value="<?php echo $data['price']; ?>" required>
            
            <label>Description</label>
            <textarea name="p_desc" rows="5"><?php echo htmlspecialchars($data['description']); ?></textarea>
            
            <button type="submit" name="btn_update" class="save-btn">SAVE CHANGES</button>
            <a href="admin_dashboard.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none;">Cancel</a>
        </form>
    </div>
</body>
</html>