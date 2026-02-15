<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// --- MULTI-LANGUAGE LOGIC ---
if (!isset($_SESSION['lang'])) { $_SESSION['lang'] = 'en'; }
if (isset($_GET['set_lang'])) {
    $_SESSION['lang'] = $_GET['set_lang'];
    header("Location: user_dashboard.php");
    exit();
}

$translations = [
    'en' => [
        'welcome' => 'Welcome back',
        'market' => 'Fertilizer Market',
        'analysis' => 'Smart Analysis',
        'cart' => 'My Cart',
        'wishlist' => 'Wishlist',
        'orders' => 'My Orders',
        'search_ph' => 'Search fertilizers...',
        'start_btn' => 'Start Analysis',
        'filter_all' => 'All Categories'
    ],
    'kn' => [
        'welcome' => 'ಮತ್ತೆ ಸ್ವಾಗತ',
        'market' => 'ಗೊಬ್ಬರ ಮಾರುಕಟ್ಟೆ',
        'analysis' => 'ಸ್ಮಾರ್ಟ್ ವಿಶ್ಲೇಷಣೆ',
        'cart' => 'ನನ್ನ ಕಾರ್ಟ್',
        'wishlist' => 'ಆಸೆ ಪಟ್ಟಿ',
        'orders' => 'ನನ್ನ ಆದೇಶಗಳು',
        'search_ph' => 'ಹುಡುಕಿ...',
        'start_btn' => 'ವಿಶ್ಲೇಷಣೆ ಪ್ರಾರಂಭಿಸಿ',
        'filter_all' => 'ಎಲ್ಲಾ ವರ್ಗಗಳು'
    ],
    // ... (other languages hi, ta, te, ml, mr remain the same as your previous code)
];

$lang = $_SESSION['lang'];
$t = isset($translations[$lang]) ? $translations[$lang] : $translations['en'];

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$u_id = $_SESSION['user_id'];
$u_name = $_SESSION['user_name'] ?? "User";

$searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$categoryFilter = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | AgroCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #166534;
            --primary-dark: #14532d;
            --white: #ffffff;
            --text: #1e293b;
            --accent-blue: #3b82f6;
            --accent-red: #ef4444;
        }

        body { 
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.7)), url('img.jpeg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Segoe UI', sans-serif; 
            margin: 0; 
            color: var(--text); 
            min-height: 100vh; 
        }

        /* Header & Nav */
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; background: var(--white); padding: 12px 5%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
        .logo { font-size: 22px; font-weight: 800; color: var(--text); text-decoration: none;}
        .logo span { color: var(--primary); }
        .main-nav { display: flex; gap: 15px; align-items: center; }
        .nav-link { text-decoration: none; color: #64748b; font-weight: 600; font-size: 1.2rem; }

        .lang-switcher { display: flex; gap: 5px; background: #f1f5f9; padding: 4px; border-radius: 8px; }
        .lang-btn { text-decoration: none; padding: 4px 8px; font-size: 0.7rem; border-radius: 5px; color: #64748b; font-weight: bold; }
        .lang-btn.active { background: white; color: var(--primary); box-shadow: 0 2px 4px rgba(0,0,0,0.1); }

        /* Container */
        .container { 
            max-width: 1200px; margin: 30px auto; padding: 30px; 
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px);
            border-radius: 20px; border: 1px solid rgba(255,255,255,0.2);
        }

        /* Tabs */
        .tab-container { display: flex; gap: 10px; margin-bottom: 30px; }
        .tab-btn { padding: 12px 25px; border: none; background: rgba(255,255,255,0.8); border-radius: 30px; cursor: pointer; font-weight: 600; }
        .tab-btn.active { background: var(--primary); color: white; }

        /* Market Section */
        .market-actions { display: flex; gap: 12px; margin-bottom: 25px; flex-wrap: wrap; }
        .action-card { background: white; padding: 12px 18px; border-radius: 12px; text-decoration: none; color: var(--text); font-weight: 600; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        
        .search-filter-group { display: flex; flex: 1; min-width: 300px; }
        .filter-select { padding: 10px; border: 1px solid #ddd; border-radius: 12px 0 0 12px; }
        .search-input { flex: 1; padding: 10px; border: 1px solid #ddd; border-left: none; }
        .search-btn { background: var(--primary); color: white; border: none; padding: 0 20px; border-radius: 0 12px 12px 0; cursor: pointer; }

        .section { display: none; }
        .section.active { display: block; }

        /* PRODUCT CARDS WITH WISHLIST & SHARE */
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px; }
        .product-card { background: white; border-radius: 15px; padding: 15px; text-align: center; position: relative; transition: 0.3s; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .product-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 10px; }

        .icon-overlay {
            position: absolute; width: 35px; height: 35px; background: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; text-decoration: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2); border: none; cursor: pointer; z-index: 5; transition: 0.3s;
        }
        .wishlist-btn { top: 25px; right: 25px; color: #94a3b8; }
        .wishlist-btn:hover { color: var(--accent-red); transform: scale(1.1); }
        .share-btn { top: 25px; left: 25px; color: var(--accent-blue); }
        .share-btn:hover { background: var(--accent-blue); color: white; }

        /* Analysis Form */
        .analysis-card { background: white; padding: 30px; border-radius: 20px; max-width: 600px; margin: auto; }
        .form-input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 15px; }

        /* Toast */
        #toast { visibility: hidden; min-width: 250px; background-color: var(--primary); color: #fff; text-align: center; border-radius: 8px; padding: 16px; position: fixed; z-index: 2000; left: 50%; bottom: 30px; transform: translateX(-50%); }
        #toast.show { visibility: visible; animation: fadein 0.5s, fadeout 0.5s 2.5s; }
        @keyframes fadein { from {bottom: 0; opacity: 0;} to {bottom: 30px; opacity: 1;} }
        @keyframes fadeout { from {bottom: 30px; opacity: 1;} to {bottom: 0; opacity: 0;} }
    </style>
</head>
<body>

    <header class="dashboard-header">
        <a href="user_dashboard.php" class="logo">Agro<span>Care</span></a>
        <nav class="main-nav">
            <div class="lang-switcher">
                <a href="?set_lang=en" class="lang-btn <?php echo $lang=='en'?'active':''; ?>">EN</a>
                <a href="?set_lang=kn" class="lang-btn <?php echo $lang=='kn'?'active':''; ?>">KN</a>
                <a href="?set_lang=hi" class="lang-btn <?php echo $lang=='hi'?'active':''; ?>">HI</a>
            </div>
            <a href="user_dashboard.php" class="nav-link"><i class="fas fa-home"></i></a>
            <a href="profile.php" class="nav-link"><i class="fas fa-user-circle"></i></a>
            <a href="logout.php" class="nav-link" style="color:var(--accent-red)"><i class="fas fa-power-off"></i></a>
        </nav>
    </header>

    <div class="container">
        <h2 style="color:white; margin-bottom:20px;"><?php echo $t['welcome']; ?>, <?php echo htmlspecialchars($u_name); ?>!</h2>
        
        <div class="tab-container">
            <button class="tab-btn active" onclick="switchTab('market', this)"><?php echo $t['market']; ?></button>
            <button class="tab-btn" onclick="switchTab('analysis', this)"><?php echo $t['analysis']; ?></button>
        </div>

        <div id="market-section" class="section active">
            <div class="market-actions">
                <a href="view_cart.php" class="action-card"><i class="fas fa-shopping-cart" style="color: var(--primary);"></i> <?php echo $t['cart']; ?></a>
                <a href="view_wishlist.php" class="action-card"><i class="fas fa-heart" style="color: var(--accent-red);"></i> <?php echo $t['wishlist']; ?></a>
                
                <form action="" method="GET" class="search-filter-group">
                    <select name="category" class="filter-select">
                        <option value=""><?php echo $t['filter_all']; ?></option>
                        <option value="organic">Organic</option>
                        <option value="chemical">Chemical</option>
                    </select>
                    <input type="text" name="search" class="search-input" placeholder="<?php echo $t['search_ph']; ?>" value="<?php echo htmlspecialchars($searchTerm); ?>">
                    <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <div class="product-grid">
                <?php
                $query = "SELECT * FROM fertilizers WHERE 1=1";
                if(!empty($searchTerm)) { $query .= " AND name LIKE '%$searchTerm%'"; }
                $products = mysqli_query($conn, $query);
                while($row = mysqli_fetch_assoc($products)):
                ?>
                <div class="product-card">
                    <a href="wishlist_process.php?id=<?php echo $row['id']; ?>" class="icon-overlay wishlist-btn" title="Add to Wishlist">
                        <i class="fas fa-heart"></i>
                    </a>
                    <button onclick="shareProduct('<?php echo $row['name']; ?>', '<?php echo $row['id']; ?>')" class="icon-overlay share-btn" title="Share Product">
                        <i class="fas fa-share-alt"></i>
                    </button>

                    <img src="<?php echo $row['image']; ?>">
                    <h3 style="margin:15px 0 5px;"><?php echo $row['name']; ?></h3>
                    <p style="color: var(--primary); font-weight: 700; margin-bottom:15px;">Rs.<?php echo number_format($row['price'], 2); ?></p>
                    
                    <a href="cart_process.php?id=<?php echo $row['id']; ?>" class="tab-btn active" style="text-decoration:none; font-size:13px; display:block; width:100%; box-sizing:border-box;">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div id="analysis-section" class="section">
            <div class="analysis-card">
                <h3 style="color: var(--primary);"><i class="fas fa-microscope"></i> Soil Analysis</h3>
                <form action="analyze_process.php" method="POST">
                    <label style="font-size:0.8rem; font-weight:bold;">Crop Type</label>
                    <select name="crop_type" class="form-input">
                        <option value="Rice">Rice</option>
                        <option value="Wheat">Wheat</option>
                        <option value="Maize">Maize</option>
                    </select>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <input type="number" name="n_val" class="form-input" placeholder="Nitrogen (N)">
                        <input type="number" name="p_val" class="form-input" placeholder="Phosphorus (P)">
                    </div>
                    <button type="submit" class="tab-btn active" style="width:100%;"><?php echo $t['start_btn']; ?></button>
                </form>
            </div>
        </div>
    </div>

    <div id="toast"></div>

    <script>
        function switchTab(tab, btn) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.tab-container .tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(tab + '-section').classList.add('active');
            btn.classList.add('active');
        }

        function shareProduct(name, id) {
            const url = window.location.origin + '/product.php?id=' + id;
            if (navigator.share) {
                navigator.share({ title: name, url: url });
            } else {
                navigator.clipboard.writeText(url);
                showToast("Link copied to clipboard!");
            }
        }

        function showToast(message) {
            const t = document.getElementById("toast");
            t.innerHTML = message;
            t.className = "show";
            setTimeout(() => { t.className = ""; }, 3000);
        }
    </script>
</body>
</html>