<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$staff_name = $_SESSION['full_name'];
$login_date = date('d/m/Y H:i:s', strtotime($_SESSION['login_time']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KidZania Sales Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        
        .header {
            background: #667eea;
            color: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-info {
            text-align: right;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .nav-menu {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .nav-menu a {
            display: inline-block;
            padding: 10px 20px;
            margin-right: 10px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .nav-menu a:hover {
            background: #5568d3;
        }
        
        .logout-btn {
            background: #dc3545 !important;
        }
        
        .logout-btn:hover {
            background: #c82333 !important;
        }
        
        .content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .welcome-box {
            background: #e7f3ff;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>KidZania Sales System</h1>
            <div class="user-info">
                <strong><?php echo htmlspecialchars($staff_name); ?></strong><br>
                <small>Logged in: <?php echo $login_date; ?></small>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="sales_form.php">New Sale</a>
            <a href="view_sales.php">View Sales</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        
        <div class="content">
            <h2>Welcome to KidZania Sales System</h2>
            <div class="welcome-box">
                <p><strong>Staff:</strong> <?php echo htmlspecialchars($staff_name); ?></p>
                <p><strong>Login Time:</strong> <?php echo $login_date; ?></p>
                <p style="margin-top: 15px;">Use the navigation menu above to manage sales records.</p>
            </div>
        </div>
    </div>
</body>
</html>
