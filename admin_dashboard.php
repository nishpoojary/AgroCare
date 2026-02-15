<?php
include "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

// Handle Delete for Market Products
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM fertilizers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_dashboard.php?msg=deleted");
    exit();
}

// --- FETCH STATS ---
// 1. Market Products (The ones with images)
$prod_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM fertilizers");
$prod_count = mysqli_fetch_assoc($prod_res)['total'];

// 2. Training Dataset (The 10,000 rows from CSV)
$rec_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM fertilizer_recommendations");
$rec_count = mysqli_fetch_assoc($rec_res)['total'] ?? 0;

// 3. Registered Farmers
$user_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'");
$user_count = mysqli_fetch_assoc($user_res)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AgroCare | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #166534; --bg: #f8fafc; --sidebar: #064e3b; --accent: #0284c7; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: var(--bg); display: flex; }
        
        .sidebar { width: 260px; background: var(--sidebar); color: white; height: 100vh; position: fixed; padding: 20px; box-sizing: border-box; }
        .sidebar h2 { font-size: 1.2rem; border-bottom: 1px solid #ffffff33; padding-bottom: 15px; margin-bottom: 20px; }
        .sidebar a { display: block; color: #dcfce7; text-decoration: none; padding: 12px; border-radius: 6px; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background: var(--primary); color: white; }

        .main { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border-left: 6px solid var(--primary); }
        .card.blue { border-left-color: var(--accent); }
        .card h3 { margin: 0; color: #64748b; font-size: 0.75rem; text-transform: uppercase; }
        .card p { margin: 10px 0 0; font-size: 2rem; font-weight: bold; color: #1e293b; }

        .section-header { display: flex; justify-content: space-between; align-items: center; margin-top: 30px; }
        .table-container { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-top: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; padding: 15px; text-align: left; font-size: 0.85rem; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; }
        
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 0.85rem; }
        .btn-add { background: var(--primary); color: white; }
        .btn-manage { background: var(--accent); color: white; }
        .img-preview { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>AgroCare Admin</h2>
    <a href="admin_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
    <a href="admin_add.php"><i class="fas fa-plus-circle"></i> Add Product</a>
    <a href="edit_dataset.php"><i class="fas fa-database"></i> Training Data</a>
    <a href="logout.php" style="margin-top:40px; color:#fca5a5;"><i class="fas fa-power-off"></i> Logout</a>
</div>

<div class="main">
    <h1>System Overview</h1>

    <div class="stats-grid">
        <div class="card">
            <h3>Market Products</h3>
            <p><?php echo $prod_count; ?></p>
        </div>
        <div class="card blue">
            <h3>Training Records</h3>
            <p><?php echo number_format($rec_count); ?></p>
        </div>
        <div class="card">
            <h3>Registered Farmers</h3>
            <p><?php echo $user_count; ?></p>
        </div>
    </div>

    <div class="section-header">
        <h2>Market Inventory</h2>
        <a href="admin_add.php" class="btn btn-add"><i class="fas fa-plus"></i> NEW PRODUCT</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM fertilizers ORDER BY id DESC LIMIT 5");
                while($row = mysqli_fetch_assoc($res)):
                ?>
                <tr>
                    <td><img src="<?php echo $row['image']; ?>" class="img-preview"></td>
                    <td><strong><?php echo $row['name']; ?></strong></td>
                    <td>Rs. <?php echo number_format($row['price'], 2); ?></td>
                    <td>
                        <a href="admin_edit.php?id=<?php echo $row['id']; ?>" style="color:var(--accent)">Edit</a> | 
                        <a href="?delete_id=<?php echo $row['id']; ?>" style="color:red" onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="section-header">
        <h2>Recommendation Dataset (CSV Records)</h2>
        <a href="edit_dataset.php" class="btn btn-manage"><i class="fas fa-tasks"></i> MANAGE 10K ROWS</a>
    </div>
    <div class="table-container">
        <div style="padding: 20px; color: #64748b;">
            <i class="fas fa-info-circle"></i> This dataset contains <strong><?php echo $rec_count; ?></strong> entries used for the AI recommendation engine. Click "Manage" to edit soil parameters or recommended fertilizers.
        </div>
    </div>
</div>

</body>
</html>