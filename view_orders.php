<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$u_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders | AgroCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f1f5f9; padding: 20px; }
        .order-container { max-width: 800px; margin: auto; }
        .order-card { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .order-header { display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px; }
        .item-row { display: flex; align-items: center; gap: 15px; padding: 10px 0; border-bottom: 1px dotted #eee; }
        .item-row img { width: 50px; height: 50px; border-radius: 5px; object-fit: cover; }
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; background: #dcfce7; color: #166534; }
    </style>
</head>
<body>

<div class="order-container">
    <h2><i class="fas fa-box-open"></i> My Order History</h2>
    <p><a href="user_dashboard.php" style="text-decoration:none; color:#64748b;">← Back to Shop</a></p>

    <?php
    // Fetch all orders for this user
    $order_query = "SELECT * FROM orders WHERE user_id = '$u_id' ORDER BY order_date DESC";
    $order_res = mysqli_query($conn, $order_query);

    if(mysqli_num_rows($order_res) > 0):
        while($order = mysqli_fetch_assoc($order_res)):
            $order_id = $order['id'];
    ?>
    <div class="order-card">
        <div class="order-header">
            <div>
                <strong>Order #<?php echo $order_id; ?></strong><br>
                <small style="color:#64748b;"><?php echo date('M d, Y', strtotime($order['order_date'])); ?></small>
            </div>
            <div style="text-align:right;">
                <span class="status-badge"><?php echo $order['status']; ?></span><br>
                <strong style="color:#166534;">Total: $<?php echo number_format($order['total_amount'], 2); ?></strong>
            </div>
        </div>

        <div class="order-items">
            <?php
            $items_query = "SELECT oi.*, f.name, f.image FROM order_items oi 
                            JOIN fertilizers f ON oi.fertilizer_id = f.id 
                            WHERE oi.order_id = '$order_id'";
            $items_res = mysqli_query($conn, $items_query);
            
            while($item = mysqli_fetch_assoc($items_res)):
            ?>
            <div class="item-row">
                <img src="<?php echo $item['image']; ?>" onerror="this.src='https://via.placeholder.com/50'">
                <div style="flex-grow:1;">
                    <span style="font-weight:600;"><?php echo htmlspecialchars($item['name']); ?></span>
                </div>
                <div>
                    Qty: <?php echo $item['quantity']; ?> | 
                    <strong>$<?php echo number_format($item['price_at_purchase'] * $item['quantity'], 2); ?></strong>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endwhile; else: ?>
        <p style="text-align:center; padding:50px; color:#64748b;">You haven't placed any orders yet.</p>
    <?php endif; ?>
</div>

</body>
</html>