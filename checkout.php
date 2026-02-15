<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// Get the ID from the URL (from the 'Proceed to Checkout' link)
if(isset($_GET['direct_id'])) {
    $f_id = intval($_GET['direct_id']);
} else {
    // Redirect back if no product is selected
    header("Location: user_dashboard.php");
    exit();
}

// Fetch product for the summary
$res = mysqli_query($conn, "SELECT * FROM fertilizers WHERE id = $f_id");
$item = mysqli_fetch_assoc($res);

if(!$item) {
    die("Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Purchase | AgroCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f1f5f9; padding: 40px; display: flex; align-items: center; min-height: 80vh; }
        .checkout-card { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .item-preview { display: flex; align-items: center; gap: 20px; margin: 20px 0; padding: 15px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; }
        .item-preview img { width: 80px; height: 80px; border-radius: 8px; object-fit: cover; }
        .confirm-btn { width: 100%; background: #166534; color: white; border: none; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 1rem; transition: 0.3s; }
        .confirm-btn:hover { background: #14532d; }
        label { font-weight: 600; color: #1e293b; }
        textarea { width: 100%; margin: 10px 0 20px; padding: 12px; border-radius: 8px; border: 1px solid #cbd5e1; box-sizing: border-box; font-family: inherit; }
    </style>
</head>
<body>

<div class="checkout-card">
    <h2><i class="fas fa-shopping-bag" style="color:#166534;"></i> Confirm Order</h2>
    <p style="color: #64748b;">Review your item and provide delivery details.</p>
    
    <div class="item-preview">
        <img src="<?php echo $item['image']; ?>" onerror="this.src='https://via.placeholder.com/80'">
        <div>
            <h4 style="margin:0;"><?php echo htmlspecialchars($item['name']); ?></h4>
            <p style="margin:5px 0; color:#166534; font-weight:bold;">Rs. <?php echo number_format($item['price'], 2); ?></p>
        </div>
    </div>

    <form action="place_order_logic.php" method="POST">
        <input type="hidden" name="fertilizer_id" value="<?php echo $f_id; ?>">
        <input type="hidden" name="total_amount" value="<?php echo $item['price']; ?>">
        
        <label>Shipping Address</label>
        <textarea name="address" rows="3" placeholder="Enter your full address..." required></textarea>
        
        <button type="submit" name="place_order" class="confirm-btn">PLACE ORDER NOW</button>
    </form>
    
    <a href="user_dashboard.php" style="display:block; text-align:center; margin-top: 20px; color:#64748b; text-decoration:none; font-size: 0.9rem;">Cancel and Go Back</a>
</div>

</body>
</html>