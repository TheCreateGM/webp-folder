<?php
session_start();

// Dessert prices
$desserts = [
    "Chocolate Cake" => 10,
    "Ice Cream" => 5,
    "Cheesecake" => 12,
    "Brownie" => 8,
    "Donut" => 3
];

// Update quantities
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $product => $quantity) {
        if ($quantity > 0) {
            $_SESSION['cart'][$product] = $quantity;
        } else {
            // Remove if qty = 0
            unset($_SESSION['cart'][$product]);
        }
    }
    echo "<p class='success-message'>Cart updated successfully!</p>";
}

// Remove items
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['remove_item'])) {
    $product_to_remove = $_POST['remove_item'];
    unset($_SESSION['cart'][$product_to_remove]);
    echo "<p class='success-message'>$product_to_remove removed from cart!</p>";
}

// Calculate total
function calculateTotal($cart, $desserts) {
    $total = 0;
    foreach ($cart as $product => $quantity) {
        if (isset($desserts[$product])) {
            $total += $desserts[$product] * $quantity;
        }
    }
    return $total;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Your Shopping Cart</h1>
    
    <?php
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo "<p>Your cart is empty.</p>";
    } else {
        echo "<form method='post'>";
        echo "<ul>";
        foreach ($_SESSION['cart'] as $item => $qty) {
            $price = isset($desserts[$item]) ? $desserts[$item] : 0;
            $subtotal = $price * $qty;
            echo "<li class='cart-item'>";
            echo "<div>";
            echo "<strong>$item</strong> (RM $price each)<br>";
            echo "Quantity: <input type='number' name='quantities[$item]' value='$qty' min='0' style='width: 60px;'>";
            echo " = RM $subtotal";
            echo "</div>";
            echo "<button type='submit' name='remove_item' value='$item' onclick='return confirm(\"Remove $item from cart?\")'>Remove</button>";
            echo "</li>";
        }
        echo "</ul>";
        
        // Show total
        $total = calculateTotal($_SESSION['cart'], $desserts);
        echo "<div class='total-price'>Total: RM $total</div>";
        
        echo "<br>";
        echo "<button type='submit' name='update_cart' value='1'>Update Cart</button>";
        echo "</form>";
        
        echo "<br><hr><br>";
        echo "<button onclick='if(confirm(\"Proceed to checkout?\")) alert(\"Thank you for your purchase! Total: RM $total\")' style='background-color: #ff6b35; padding: 15px 30px; font-size: 16px;'>Checkout (RM $total)</button>";
    }
    ?>
    
    <br><br>
    <a href="product.php">Back to Shop</a>
</body>
</html>