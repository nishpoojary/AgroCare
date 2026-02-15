<?php
include "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$u_id = $_SESSION['user_id'];

if(isset($_GET['remove'])){
    $wid = intval($_GET['remove']);
    $del_stmt = $conn->prepare("DELETE FROM wishlist WHERE id = ? AND user_id = ?");
    $del_stmt->bind_param("ii", $wid, $u_id);
    $del_stmt->execute();
    header("Location: view_wishlist.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Wishlist | AgroCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            /* BACKGROUND IMAGE ADDED HERE */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #1e293b; 
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .wish-container { 
            max-width: 800px; 
            margin: 40px auto; 
            /* Glassmorphism Effect */
            background: rgba(255, 255, 255, 0.6); 
            backdrop-filter: blur(8px);
            padding: 30px; 
            border-radius: 16px; 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3); 
        }

        .wish-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 2px solid #f1f5f9; 
            padding-bottom: 20px; 
            margin-bottom: 20px; 
        }

        .wish-item { 
            display: flex; 
            align-items: center; 
            gap: 20px; 
            padding: 15px; 
            border-radius: 12px; 
            transition: all 0.3s ease; 
            border-bottom: 1px solid #f1f5f9; 
        }

        .wish-item:hover { 
            background: rgba(22, 101, 52, 0.05); 
            transform: scale(1.01);
        }

        .prod-img { 
            width: 90px; 
            height: 90px; 
            border-radius: 10px; 
            object-fit: cover; 
            border: 1px solid #e2e8f0; 
        }

        .item-details { flex-grow: 1; }
        .item-details h4 { margin: 0; font-size: 1.2rem; color: #1e293b; }
        .price-tag { color: #166534; font-weight: 700; font-size: 1.1rem; }

        .btn-cart { 
            background: #166534; 
            color: white; 
            padding: 10px 18px; 
            text-decoration: none; 
            border-radius: 8px; 
            font-weight: 600; 
            font-size: 0.9rem; 
            transition: background 0.3s;
        }

        .btn-cart:hover { background: #14532d; }

        .btn-remove { color: #ef4444; text-decoration: none; padding: 10px; transition: transform 0.2s; }
        .btn-remove:hover { transform: scale(1.2); }

        .empty-state { text-align: center; padding: 50px; color: #64748b; }
    </style>
</head>
<body>

<div class="wish-container">
    <div class="wish-header">
        <h2 style="margin:0;"><i class="fas fa-heart" style="color:#ef4444; margin-right:10px;"></i> My Wishlist</h2>
        <a href="user_dashboard.php" style="color: #64748b; text-decoration: none; font-weight: 500;"><i class="fas fa-arrow-left"></i> Back to Shop</a>
    </div>

    <?php
    $query = "SELECT w.id as w_id, f.* FROM wishlist w 
              JOIN fertilizers f ON w.fertilizer_id = f.id 
              WHERE w.user_id = '$u_id' 
              ORDER BY w.added_date DESC";
    
    $res = mysqli_query($conn, $query);

    if(mysqli_num_rows($res) > 0):
        while($row = mysqli_fetch_assoc($res)):
            $p_name = $row['name'] ?? $row['fertilizer_name'] ?? "Agricultural Product";
    ?>
    <div class="wish-item">
        <img src="<?php echo $row['image']; ?>" class="prod-img" onerror="this.src='https://via.placeholder.com/90?text=AgroCare'">
        
        <div class="item-details">
            <h4><?php echo htmlspecialchars($p_name); ?></h4>
            <div class="price-tag">Rs. <?php echo number_format($row['price'], 2); ?></div>
        </div>

        <div style="display:flex; align-items:center; gap:10px;">
            <a href="cart_process.php?id=<?php echo $row['id']; ?>" class="btn-cart">Add to Cart</a>
            <a href="view_wishlist.php?remove=<?php echo $row['w_id']; ?>" class="btn-remove" onclick="return confirm('Remove from wishlist?')">
                <i class="fas fa-trash-alt"></i>
            </a>
        </div>
    </div>
    <?php endwhile; else: ?>
        <div class="empty-state">
            <i class="fas fa-heart-broken" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
            <p>Your wishlist is currently empty.</p>
            <a href="user_dashboard.php" style="color: #166534; font-weight: bold; text-decoration: none;">Explore Fertilizers</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>