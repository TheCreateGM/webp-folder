<?php
require_once 'config.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// Get item ID
if (!isset($_GET['id'])) {
    header("Location: view_inventory.php");
    exit();
}

$id = $_GET['id'];

// Get item data
$query = "SELECT * FROM inventory WHERE inventory_id = $id";
$result = mysqli_query($conn, $query);
$item = mysqli_fetch_assoc($result);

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
        // Update database
        $query = "UPDATE inventory SET 
                  item_code = '$item_code',
                  item_name = '$item_name',
                  category = '$category',
                  quantity = $quantity,
                  unit_price = $unit_price,
                  location = '$location'
                  WHERE inventory_id = $id";
        
        if (mysqli_query($conn, $query)) {
            $success = "Item updated!";
            // Refresh data
            $result = mysqli_query($conn, "SELECT * FROM inventory WHERE inventory_id = $id");
            $item = mysqli_fetch_assoc($result);
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Item - PSMZA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h2>Edit Item</h2>
        <a href="view_inventory.php" class="btn">Back</a>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Item Code:</label>
            <input type="text" name="item_code" value="<?php echo $item['item_code']; ?>" required>
            
            <label>Item Name:</label>
            <input type="text" name="item_name" value="<?php echo $item['item_name']; ?>" required>
            
            <label>Category:</label>
            <select name="category" required>
                <option value="Electronics" <?php if($item['category']=='Electronics') echo 'selected'; ?>>Electronics</option>
                <option value="Furniture" <?php if($item['category']=='Furniture') echo 'selected'; ?>>Furniture</option>
                <option value="Office Supplies" <?php if($item['category']=='Office Supplies') echo 'selected'; ?>>Office Supplies</option>
                <option value="Equipment" <?php if($item['category']=='Equipment') echo 'selected'; ?>>Equipment</option>
                <option value="Others" <?php if($item['category']=='Others') echo 'selected'; ?>>Others</option>
            </select>
            
            <label>Quantity:</label>
            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" required>
            
            <label>Unit Price (RM):</label>
            <input type="number" name="unit_price" step="0.01" value="<?php echo $item['unit_price']; ?>" required>
            
            <label>Location:</label>
            <input type="text" name="location" value="<?php echo $item['location']; ?>" required>
            
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
