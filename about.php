<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Optional: Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About AgroCare</title>
    <link rel="stylesheet" href="style_about.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .about-container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            line-height: 1.6;
        }
        .highlight { color: #166534; font-weight: bold; }
        .contact-info {
            background: #f0fdf4;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
    </style>
</head>
<body style="background: #f8fafc; font-family: 'Segoe UI', sans-serif;">

    <div class="about-container">
        <h1 style="color: #166534; text-align: center;">About <span style="color: #333;">AgroCare</span></h1>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <p>Welcome to <span class="highlight">AgroCare</span>, your all-in-one digital farming companion. Our mission is to bridge the gap between traditional farming and modern technology.</p>
        
        <h3>What we do:</h3>
        <ul>
            <li><strong>Smart Analysis:</strong> We provide real-time fertilizer recommendations based on your specific crop and soil type.</li>
            <li><strong>Quality Market:</strong> A curated marketplace for the best organic and chemical fertilizers.</li>
            <li><strong>Farmer Support:</strong> Helping you optimize growth stages from seedling to harvest.</li>
        </ul>

        <div class="contact-info">
            <h3 style="margin-top: 0;"><i class="fas fa-envelope"></i> Contact Information</h3>
            <p><strong>Address:</strong> 123 Agriculture Lane, Green Valley, India</p>
            <p><strong>Email:</strong> support@agrocare.com</p>
            <p><strong>Phone:</strong> +91 98765 43210</p>
            <p><strong>Operating Hours:</strong> Mon - Sat (9:00 AM - 6:00 PM)</p>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="user_dashboard.php" style="text-decoration: none; background: #166534; color: white; padding: 12px 30px; border-radius: 30px; font-weight: bold; display: inline-block;">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

</body>
</html>