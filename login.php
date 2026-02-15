<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "nishmitha", "agrocare");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

// Hardcoded Admin Credentials
$fixed_admin_user = "admin";
$fixed_admin_pass = "admin123";

if (isset($_POST['login_btn'])) {
    $identifier = trim($_POST['identifier']); 
    $pass = trim($_POST['password']);
    $role_selection = $_POST['login_type']; 

    if ($role_selection === 'admin') {
        if ($identifier === $fixed_admin_user && $pass === $fixed_admin_pass) {
            $_SESSION['user_id'] = 0; 
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = 'System Administrator';
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid Administrator credentials.";
        }
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'user'");
        $stmt->bind_param("s", $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($pass, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = 'user';
                $_SESSION['name'] = $row['name'];
                header("Location: user_dashboard.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "User account not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroCare Login</title>
    <style>
        * { box-sizing: border-box; }
        
        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            /* Background Image Setup */
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('img.jpeg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }

        .login-card { 
            background: rgba(255, 255, 255, 0.40); 
            padding: 2.5rem; 
            border-radius: 15px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); 
            width: 100%;
            max-width: 400px; 
            border-top: 6px solid #166534; 
            backdrop-filter: blur(5px);
        }

        h2 { 
            color: #166534; 
            text-align: center; 
            margin-top: 0; 
            font-size: 32px;
            letter-spacing: -1px;
        }

        .form-group { margin-bottom: 15px; }
        
        label { 
            display: block;
            font-size: 14px; 
            color: #444; 
            margin-bottom: 5px;
            font-weight: 600;
        }

        input, select { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #166534;
            background-color: #f0fdf4;
        }

        button { 
            width: 100%;
            padding: 14px;
            background: #166534; 
            color: white; 
            border: none; 
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold; 
            cursor: pointer; 
            transition: background 0.3s, transform 0.2s; 
            margin-top: 10px;
        }

        button:hover { 
            background: #14532d; 
            transform: translateY(-1px);
        }

        button:active {
            transform: translateY(0);
        }

        .error-box { 
            background: #fee2e2; 
            color: #b91c1c; 
            padding: 12px; 
            border-radius: 8px; 
            text-align: center; 
            margin-bottom: 20px; 
            font-size: 14px; 
            border: 1px solid #fecaca;
        }

        .register-link { 
            text-align: center; 
            margin-top: 20px; 
            font-size: 14px; 
            color: #555; 
        }

        .register-link a { 
            color: #166534; 
            text-decoration: none; 
            font-weight: bold; 
        }

        .register-link a:hover { 
            text-decoration: underline; 
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>AgroCare</h2>
        
        <?php if($error): ?>
            <div class="error-box"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Login Type</label>
                <select name="login_type">
                    <option value="user">Farmer (User)</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>

            <div class="form-group">
                <label>Identifier</label>
                <input type="text" name="identifier" placeholder="Email or Username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" name="login_btn">Sign In</button>
        </form>

        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>

</body>
</html>