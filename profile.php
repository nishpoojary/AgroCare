<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// Fetch user data
$query = "SELECT * FROM users WHERE id = '$u_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Error Handling: If user doesn't exist in DB
if(!$user) {
    echo "User not found.";
    exit();
}

// FIX: Provide default values
$username = $user['username'] ?? $user['name'] ?? 'User'; 
$email = $user['email'] ?? 'No email provided';
$created_at = isset($user['created_at']) ? date("M Y", strtotime($user['created_at'])) : "Feb 2026";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | AgroCare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            /* Applied background image with a dark gradient overlay */
            background: linear-gradient(rgba(0, 0, 0, 0.11), rgba(0, 0, 0, 0.6)), url('img.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .profile-card {
            /* Semi-transparent white for a 'glass' effect */
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            text-align: center;
            width: 350px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .user-icon-circle {
            width: 100px;
            height: 100px;
            background: #e8f5e9;
            color: #2d6a4f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
            box-shadow: 0 5px 15px rgba(45, 106, 79, 0.2);
        }

        .btn-return {
            display: block;
            margin-top: 25px;
            text-decoration: none;
            background: #2d6a4f;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-return:hover {
            background: #1b4332;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <div class="profile-card">
        <div class="user-icon-circle">
            <i class="fas fa-user"></i>
        </div>
        
        <h2 style="margin: 0; color: #1b4332;"><?php echo htmlspecialchars($username); ?></h2>
        <p style="color: #444; margin: 5px 0 20px; font-weight: 500;"><?php echo htmlspecialchars($email); ?></p>
        
        <div style="border-top: 1px solid #ccc; padding-top: 20px; text-align: left; font-size: 14px; color: #555;">
            <p><i class="fas fa-calendar-alt"></i> Member since: <?php echo $created_at; ?></p>
        </div>

        <a href="user_dashboard.php" class="btn-return">Return to Shop</a>
    </div>

</body>
</html>