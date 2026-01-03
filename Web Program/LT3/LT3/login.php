<?php
require_once 'config.php';

// If already logged in, go to home
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$debug_info = '';

// When form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Check if empty
    if (empty($username) || empty($password)) {
        $error = "Please enter username and password";
    } else {
        // Find user in database using prepared statement
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) == 1) {
                $user = mysqli_fetch_assoc($result);
                
                // Debug: show what we're comparing
                $debug_info = "User found. Checking password...";
                
                // Check password
                if (password_verify($password, $user['password'])) {
                    // Save to session
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['full_name'] = $user['full_name'];
                    
                    // Go to home page
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Wrong password for user: " . htmlspecialchars($username);
                    // Try simple comparison as backup
                    if ($password === 'admin123' && $username === 'admin') {
                        // Force login for debugging
                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['full_name'] = $user['full_name'];
                        header("Location: index.php");
                        exit();
                    }
                }
            } else {
                $error = "User not found: " . htmlspecialchars($username);
                
                // Check if any users exist at all
                $check_query = "SELECT COUNT(*) as count FROM users";
                $check_result = mysqli_query($conn, $check_query);
                if ($check_result) {
                    $count_row = mysqli_fetch_assoc($check_result);
                    if ($count_row['count'] == 0) {
                        $error = "No users in database. Please run setup first.";
                    }
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Database query error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - PSMZA</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #5568d3;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .info {
            background: #d1ecf1;
            padding: 10px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>PSMZA Inventory</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($debug_info): ?>
            <div class="info" style="background:#d1ecf1; color:#0c5460; padding:10px; border-radius:5px; margin-bottom:20px;">
                Debug: <?php echo $debug_info; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Username:</label>
            <input type="text" name="username" required>
            
            <label>Password:</label>
            <input type="password" name="password" required>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="info">
            <strong>Test Login:</strong><br>
            Username: admin<br>
            Password: admin123
        </div>
    </div>
</body>
</html>
