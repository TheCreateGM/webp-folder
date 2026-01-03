<?php
require_once 'config.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// When form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_code = $_POST['item_code'];
    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $unit_price = $_POST['unit_price'];
    $location = $_POST['location'];
    
    // Check if empty
    if (empty($item_code) || empty($item_name) || empty($category) || empty($location)) {
        $error = "All fields required";
    } else {
        // Check if code exists
        $check = "SELECT * FROM inventory WHERE item_code = '$item_code'";
        $result = mysqli_query($conn, $check);
        
        if (mysqli_num_rows($result) > 0) {
            $error = "Item code already exists";
        } else {
            // Add to database
            $query = "INSERT INTO inventory (item_code, item_name, category, quantity, unit_price, location) 
                      VALUES ('$item_code', '$item_name', '$category', $quantity, $unit_price, '$location')";
            
            if (mysqli_query($conn, $query)) {
                $success = "Item added!";
                $_POST = array();
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Item - PSMZA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h2>Add New Item</h2>
        <a href="index.php" class="btn">Back</a>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Item Code:</label>
            <input type="text" name="item_code" required>
            
            <label>Item Name:</label>
            <input type="text" name="item_name" required>
            
            <label>Category:</label>
            <select name="category" required>
                <option value="">Select</option>
                <option value="Electronics">Electronics</option>
                <option value="Furniture">Furniture</option>
                <option value="Office Supplies">Office Supplies</option>
                <option value="Equipment">Equipment</option>
                <option value="Others">Others</option>
            </select>
            
            <label>Quantity:</label>
            <input type="number" name="quantity" value="0" required>
            
            <label>Unit Price (RM):</label>
            <input type="number" name="unit_price" step="0.01" value="0.00" required>
            
            <label>Location:</label>
            <input type="text" name="location" required>
            
            <button type="submit">Add Item</button>
            <button type="reset">Reset</button>
        </form>
    </div>
</body>
</html>
