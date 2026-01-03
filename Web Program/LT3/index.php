<?php
require_once 'config.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['full_name'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home - PSMZA</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            margin: 0;
        }
        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
        }
        .logout {
            float: right;
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
        }
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }
        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: #333;
        }
        .menu-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="logout.php" class="logout">Logout</a>
        <h1>PSMZA Inventory System</h1>
        <p>Welcome, <?php echo $name; ?>!</p>
    </div>
    
    <div class="container">
        <h2>Menu</h2>
        
        <div class="menu-grid">
            <a href="add_inventory.php" class="menu-card">
                <div class="icon">➕</div>
                <h3>Add Item</h3>
            </a>
            
            <a href="view_inventory.php" class="menu-card">
                <div class="icon">📋</div>
                <h3>View All</h3>
            </a>
            
            <a href="search_inventory.php" class="menu-card">
                <div class="icon">🔍</div>
                <h3>Search</h3>
            </a>
        </div>
    </div>
</body>
</html>
