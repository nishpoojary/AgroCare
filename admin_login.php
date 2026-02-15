<?php
include "config.php";
session_start();

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Pointing to the SEPARATE 'admins' table
    $sql = "SELECT * FROM admins WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    
    if($result && mysqli_num_rows($result) > 0){
        $admin = mysqli_fetch_assoc($result);
        
        // Verify the Bcrypt hash
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['role'] = "admin";
            
            // Redirect to the Admin Dashboard
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Incorrect Password!";
        }
    } else {
        $error = "No Admin found with this email!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - AgroCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin: 100px auto; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #2d5a27;">Admin Portal</h2>
        
        <?php if(isset($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Admin Email" required style="width:100%; margin-bottom:15px; padding:10px;">
            <input type="password" name="password" placeholder="Password" required style="width:100%; margin-bottom:15px; padding:10px;">
            <button name="login" class="buy-now-btn" style="width:100%; background:#2d5a27; color:white; border:none; padding:12px; cursor:pointer;">Login</button>
        </form>
    </div>
</body>
</html>