<?php
// Shopping Page
session_start();

if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit();
}

$products = array(
    'iPhone 15 Pro Max' => 5999.00,
    'Samsung Galaxy S24 Ultra' => 5499.00,
    'Xiaomi 14 Pro' => 3499.00,
    'OPPO Find X7 Pro' => 3999.00,
    'Vivo X100 Pro' => 3799.00,
    'Huawei Mate 60 Pro' => 4299.00,
    'Google Pixel 8 Pro' => 4599.00,
    'OnePlus 12' => 3299.00,
    'Realme GT 5 Pro' => 2499.00,
    'Nothing Phone 2' => 2799.00,
    'Sony Xperia 1 V' => 5299.00,
    'ASUS ROG Phone 8' => 4899.00
);

$fullname = $_SESSION['fullname'];
$phoneNo = $_SESSION['phoneNo'];
$icNo = $_SESSION['icNo'];
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hajra Mobile Store - Shopping</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Hajra Mobile Store</h1>
            <p>Select Your Favorite Mobile Phone</p>
        </div>
        
        <div class="user-info">
            <h3>Customer Information</h3>
            <p><strong>Full Name:</strong> <?php echo $fullname; ?></p>
            <p><strong>IC Number:</strong> <?php echo $icNo; ?></p>
            <p><strong>Phone Number:</strong> <?php echo $phoneNo; ?></p>
        </div>
        
        <form method="POST" action="receipt.php" id="shoppingForm">
            <div class="form-group">
                <label for="product">Select Mobile Phone:</label>
                <select id="product" name="product" required>
                    <option value="">-- Choose a product --</option>
                    <?php 
                    foreach ($products as $name => $price) {
                        echo '<option value="' . $name . '">';
                        echo $name . ' - RM ' . number_format($price, 2);
                        echo '</option>';
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" 
                       min="1" max="10" value="1" required 
                       placeholder="Enter quantity (1-10)">
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Proceed to Checkout</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
        
        <div class="logout-link">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
