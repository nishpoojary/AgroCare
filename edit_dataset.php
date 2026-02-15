<?php
include "config.php";

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security: Check if user is admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

// 1. Handle Update Request
if(isset($_POST['save_edit'])) {
    $id = $_POST['id'];
    $crop = $_POST['crop_type'];
    $n = $_POST['nitrogen'];
    $p = $_POST['phosphorus'];
    $k = $_POST['potassium'];
    $fert = $_POST['recommended_fertilizer'];

    // Updating the specific row in the 10k dataset
    $stmt = $conn->prepare("UPDATE fertilizer_recommendations SET crop_type=?, nitrogen=?, phosphorus=?, potassium=?, recommended_fertilizer=? WHERE id=?");
    $stmt->bind_param("siiisi", $crop, $n, $p, $k, $fert, $id);
    
    if($stmt->execute()) {
        $msg = "Record #$id updated successfully!";
    }
}

// 2. Search Logic
$search = $_GET['search'] ?? '';
$where_clause = "";
if(!empty($search)) {
    $where_clause = " WHERE crop_type LIKE '%$search%' OR recommended_fertilizer LIKE '%$search%' OR soil_type LIKE '%$search%' ";
}

// Pagination for performance (10,000 rows is too many for one page)
$query = "SELECT * FROM fertilizer_recommendations $where_clause ORDER BY id DESC LIMIT 25";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Training Data | AgroCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #166534;
            --overlay: rgba(0, 0, 0, 0.5); /* Darkens the background image for better contrast */
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0;
            padding: 30px;
            /* BACKGROUND IMAGE LOGIC */
            background: linear-gradient(var(--overlay), var(--overlay)), 
                        url('img.jpeg'); 
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            color: #fff;
        }

        .container { 
            max-width: 1150px; 
            margin: auto; 
            background: rgba(255, 255, 255, 0.1); /* Glass effect */
            padding: 25px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .back-link { 
            text-decoration: none; 
            color: #ffffff; 
            background: var(--primary-green);
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: bold; 
            display: inline-block; 
            margin-bottom: 20px; 
            transition: 0.3s;
        }
        .back-link:hover { background: #14532d; }
        
        .search-box { 
            background: white; 
            padding: 15px; 
            border-radius: 10px; 
            display: flex; 
            gap: 10px; 
            margin-bottom: 25px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.2); 
        }
        
        .search-box input { 
            flex: 1; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            outline: none; 
            font-size: 1rem;
        }
        
        .row-card { 
            background: white; 
            padding: 15px; 
            border-radius: 8px; 
            margin-bottom: 12px; 
            display: grid; 
            grid-template-columns: 80px 150px 100px 100px 100px 1fr 100px; 
            gap: 12px; 
            align-items: center; 
            border-left: 6px solid #cbd5e1; 
            transition: 0.3s;
            color: #333; /* Text inside cards should be dark */
        }

        .row-card:hover { 
            border-left-color: var(--primary-green); 
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .row-card input { 
            width: 100%; 
            padding: 8px; 
            border: 1px solid #e2e8f0; 
            border-radius: 4px; 
            font-size: 0.9rem; 
        }

        .btn-update { 
            background: var(--primary-green); 
            color: white; 
            border: none; 
            padding: 10px; 
            border-radius: 5px; 
            cursor: pointer; 
            font-weight: bold; 
            transition: 0.3s; 
        }
        .btn-update:hover { background: #14532d; transform: translateY(-2px); }

        .alert { 
            background: #22c55e; 
            color: white; 
            padding: 15px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .header-row { 
            font-weight: bold; 
            color: #ffffff; 
            font-size: 0.85rem; 
            text-transform: uppercase; 
            margin-bottom: 8px; 
            padding: 0 15px; 
            display: grid; 
            grid-template-columns: 80px 150px 100px 100px 100px 1fr 100px; 
            gap: 12px; 
            letter-spacing: 1px;
        }

        h1 { margin-top: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
        p { text-shadow: 1px 1px 2px rgba(0,0,0,0.5); }
    </style>
</head>
<body>

<div class="container">
    <a href="admin_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> BACK TO DASHBOARD</a>
    
    <h1>Dataset Manager</h1>
    <p>Live Editing: Fertilizer Recommendation Training Data (10,000 Rows)</p>

    <?php if(isset($msg)) echo "<div class='alert'><i class='fas fa-check-circle'></i> $msg</div>"; ?>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search by crop, soil, or fertilizer..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn-update" style="padding: 10px 30px;">SEARCH</button>
    </form>

    <div class="header-row">
        <span>ID</span><span>Crop</span><span>N</span><span>P</span><span>K</span><span>Recommendation</span><span>Action</span>
    </div>

    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <form method="POST" class="row-card">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <span style="color:#64748b; font-weight:bold;">#<?php echo $row['id']; ?></span>
        
        <input type="text" name="crop_type" value="<?php echo htmlspecialchars($row['crop_type']); ?>">
        <input type="number" name="nitrogen" value="<?php echo $row['nitrogen']; ?>">
        <input type="number" name="phosphorus" value="<?php echo $row['phosphorus']; ?>">
        <input type="number" name="potassium" value="<?php echo $row['potassium']; ?>">
        <input type="text" name="recommended_fertilizer" value="<?php echo htmlspecialchars($row['recommended_fertilizer']); ?>">
        
        <button type="submit" name="save_edit" class="btn-update">UPDATE</button>
    </form>
    <?php endwhile; ?>

    <?php if(mysqli_num_rows($result) == 0) echo "<div style='text-align:center; padding:50px; font-weight:bold;'>No records found for '$search'</div>"; ?>
</div>

</body>
</html>