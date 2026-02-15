<?php
// 1. Database Connection
$host = "localhost";
$user = "root"; // adjust to your DB username
$pass = "nishmitha";     // adjust to your DB password
$db   = "agrocare";

$conn = new mysqli($host, $user, $pass, $db);

// 2. Get data from URL
$fert = $_GET['fert'] ?? "Urea";
$crop = $_GET['crop'] ?? "Crop";
$rain = $_GET['rain'] ?? "0";
$temp = $_GET['temp'] ?? "0";

// 3. Fetch extra info from your new 'fertilizers' table
$stmt = $conn->prepare("SELECT image, description, price FROM fertilizers WHERE name LIKE ? LIMIT 1");
$search_param = "%$fert%";
$stmt->bind_param("s", $search_param);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

// Default values if product isn't found
$img_path = $product['image'] ?? 'default.jpeg';
$desc = $product['description'] ?? 'No description available for this recommendation.';
$price = $product['price'] ?? '0.00';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Analysis Result</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #f8fafc; text-align: center; padding: 50px; }
        .card { background: white; max-width: 500px; margin: auto; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        
        /* New Image Style */
        .prod-img { width: 100%; max-height: 200px; object-fit: cover; border-radius: 15px; margin-top: 20px; border: 1px solid #eee; }
        
        .badge { background: #dcfce7; color: #166534; padding: 15px 25px; border-radius: 12px; font-size: 1.5rem; font-weight: 800; margin: 15px 0; display: inline-block; }
        .description { color: #64748b; font-size: 0.95rem; line-height: 1.5; margin-bottom: 20px; padding: 0 10px; }
        .stats { display: flex; justify-content: space-around; margin: 20px 0; background: #f1f5f9; padding: 15px; border-radius: 10px; }
        .price-tag { font-size: 1.2rem; color: #166534; font-weight: bold; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <i class="fas fa-seedling" style="font-size: 3rem; color: #166534;"></i>
        <h2>Recommendation for <?php echo htmlspecialchars($crop); ?></h2>
        
        <img src="<?php echo htmlspecialchars($img_path); ?>" alt="Fertilizer Image" class="prod-img">
        
        <div class="badge"><?php echo htmlspecialchars($fert); ?></div>
        
        <p class="description"><?php echo htmlspecialchars($desc); ?></p>
        <div class="price-tag">Estimated Price: ₹<?php echo htmlspecialchars($price); ?></div>

        <div class="stats">
            <div><small><i class="fas fa-cloud-rain"></i> Ideal Rain</small><br><strong><?php echo htmlspecialchars($rain); ?>mm</strong></div>
            <div><small><i class="fas fa-thermometer-half"></i> Ideal Temp</small><br><strong><?php echo htmlspecialchars($temp); ?>°C</strong></div>
        </div>

        <a href="user_dashboard.php?search=<?php echo urlencode($fert); ?>" style="display:block; background:#166534; color:white; padding:15px; border-radius:10px; text-decoration:none; font-weight:bold;">
            <i class="fas fa-shopping-cart"></i> SEARCH & BUY IN MARKET
        </a>
    </div>
</body>
</html>