<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// 1. Handle Deleting an item
if(isset($_GET['remove'])) {
    $c_id = mysqli_real_escape_string($conn, $_GET['remove']);
    mysqli_query($conn, "DELETE FROM cart WHERE cart_id = '$c_id' AND user_id = '$u_id'");
    header("Location: view_cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart | AgroCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            /* Applied background image with overlay */
            background: linear-gradient(rgba(0, 0, 0, 0.11), rgba(0, 0, 0, 0.11)), url('img.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            padding: 40px;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .cart-container {
            max-width: 800px;
            margin: auto;
            /* Semi-transparent background for readability */
            background: rgba(255, 255, 255, 0.6);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            backdrop-filter: blur(5px);
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table th {
            text-align: left;
            background: #f8fafc;
            padding: 12px;
            color: #475569;
        }

        .cart-table td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .checkout-box {
            margin-top: 30px;
            text-align: right;
            background: #fdfdfd;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <div class="cart-container">
        <h2 style="color: #2d6a4f; margin-top: 0;"><i class="fas fa-shopping-basket"></i> Your Shopping Cart</h2>
        <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">

        <?php
        // Query to join cart and fertilizers
        $sql = "SELECT c.cart_id, f.name, f.price, f.image 
                FROM cart c 
                JOIN fertilizers f ON c.product_id = f.id 
                WHERE c.user_id = '$u_id'";
        
        $result = mysqli_query($conn, $sql);
        $total = 0;

        if(mysqli_num_rows($result) > 0): ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): 
                        $total += $row['price'];
                    ?>
                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="<?php echo $row['image']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" onerror="this.src='https://via.placeholder.com/50'">
                                <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                            </div>
                        </td>
                        <td>Rs.<?php echo number_format($row['price'], 2); ?></td>
                        <td>
                            <a href="view_cart.php?remove=<?php echo $row['cart_id']; ?>" style="color: #e63946; text-decoration: none;" title="Remove Item">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div class="checkout-box">
                <h3 style="margin: 0;">Total: <span style="color: #2d6a4f;">Rs.<?php echo number_format($total, 2); ?></span></h3>
                <br>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <a href="user_dashboard.php" style="color: #2d6a4f; text-decoration: none; font-weight: 600;"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
                    <a href="checkout.php" style="background: #2d6a4f; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.3s;">Proceed to Checkout</a>
                </div>
            </div>

        <?php else: ?>
            <div style="text-align: center; padding: 40px;">
                <p style="color: #888; font-size: 1.1rem;">Your cart is empty.</p>
                <a href="user_dashboard.php" style="background: #2d6a4f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;">Start Shopping</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>