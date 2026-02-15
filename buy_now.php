<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['direct_id'])) {
    $f_id = intval($_GET['direct_id']);
} else {
    header("Location: user_dashboard.php");
    exit();
}

$res = mysqli_query($conn, "SELECT * FROM fertilizers WHERE id = $f_id");
$item = mysqli_fetch_assoc($res);

if(!$item) { die("Product not found."); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Purchase | AgroCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f1f5f9; padding: 40px; }
        .checkout-card { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .item-preview { display: flex; align-items: center; gap: 20px; margin: 20px 0; padding: 15px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; }
        .item-preview img { width: 80px; height: 80px; border-radius: 8px; object-fit: cover; }
        .confirm-btn { width: 100%; background: #166534; color: white; border: none; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        textarea { width: 100%; margin: 10px 0 20px; padding: 12px; border-radius: 8px; border: 1px solid #cbd5e1; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="checkout-card">
    <h2><i class="fas fa-shopping-bag" style="color:#166534;"></i> Confirm Order</h2>
    
    <div class="item-preview">
        <img src="<?php echo $item['image']; ?>" onerror="this.src='https://via.placeholder.com/80'">
        <div>
            <h4 style="margin:0;"><?php echo htmlspecialchars($item['name']); ?></h4>
            <p style="margin:5px 0; color:#166534; font-weight:bold;">Rs. <?php echo number_format($item['price'], 2); ?></p>
        </div>
    </div>

    <form action="place_order.php" method="POST">
        <input type="hidden" name="fertilizer_id" value="<?php echo $f_id; ?>">
        <input type="hidden" name="total_amount" value="<?php echo $item['price']; ?>">
        
        <label style="font-weight:600;">Shipping Address</label>
        <textarea name="address" rows="3" placeholder="Enter full delivery address..." required></textarea>
        
        <button type="submit" name="place_order" class="confirm-btn">PLACE ORDER NOW</button>
    </form>
    
    <a href="view_cart.php" style="display:block; text-align:center; margin-top: 20px; color:#64748b; text-decoration:none;">Cancel</a>
</div>

</body>
</html>