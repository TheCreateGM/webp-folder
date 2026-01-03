<?php
session_start();

// Dessert list
$desserts = [
    "Chocolate Cake" => 10,
    "Ice Cream" => 5,
    "Cheesecake" => 12,
    "Brownie" => 8,
    "Donut" => 3
];

// Handle cart submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product'])) {
    $product = $_POST['product'];
    $quantity = $_POST['quantity'];
    
    // Init cart
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Add to cart
    if (!isset($_SESSION['cart'][$product])) {
        $_SESSION['cart'][$product] = $quantity; // first add
    } else {
        $_SESSION['cart'][$product] += $quantity; // add qty
    }
    
    echo "<p style='color:green;'>$quantity x $product added to cart!</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dessert Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Welcome to Sweet Desserts</h1>
    
    <h2>Available Desserts</h2>
    
    <?php foreach ($desserts as $name => $price): ?>
        <form method="post">
            <?php echo "$name -> RM $price"; ?>
            <input type="hidden" name="product" value="<?php echo $name; ?>">
            <input type="number" name="quantity" value="1" min="1">
            <button type="submit">Add to Cart</button>
        </form>
    <?php endforeach; ?>
    
    <br>
    <a href="cart.php">View Cart</a>
</body>
</html>