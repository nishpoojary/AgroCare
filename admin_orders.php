<?php
include "config.php";
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin") exit;

// Handle Status Update
if(isset($_POST['update_status'])){
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders | AgroCare Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f1f5f9; padding: 20px; }
        .order-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .Pending { background: #fef3c7; color: #92400e; }
        .Delivered { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>

<div class="order-container">
    <h1><i class="fas fa-clipboard-list"></i> Customer Orders</h1>
    <a href="admin_dashboard.php" style="text-decoration:none; color:#166534;">← Back to Dashboard</a>
    
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT orders.*, users.username FROM orders 
                      JOIN users ON orders.user_id = users.id 
                      ORDER BY order_date DESC";
            $res = mysqli_query($conn, $query);
            while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td>$<?php echo number_format($row['total_amount'], 2); ?></td>
                <td><span class="status-badge <?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                <td>
                    <form method="POST" style="display:flex; gap:5px;">
                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                        <select name="status">
                            <option value="Pending">Pending</option>
                            <option value="Processing">Processing</option>
                            <option value="Shipped">Shipped</option>
                            <option value="Delivered">Delivered</option>
                        </select>
                        <button type="submit" name="update_status" style="cursor:pointer;">Update</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>