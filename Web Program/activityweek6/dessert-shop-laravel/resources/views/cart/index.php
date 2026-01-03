<?php 
use App\Models\Product;
ob_start(); 
?>

<h1>Your Shopping Cart</h1>

<?php if (!empty($message)): ?>
    <p class="success-message"><?= $message ?></p>
<?php endif; ?>

<?php if (empty($cart)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
    <form method="post">
        <ul>
            <?php foreach ($cart as $item => $qty): ?>
                <?php 
                $price = Product::getPrice($item);
                $subtotal = $price * $qty;
                ?>
                <li class="cart-item">
                    <div>
                        <strong><?= $item ?></strong> (RM <?= $price ?> each)<br>
                        Quantity: <input type="number" name="quantities[<?= $item ?>]" value="<?= $qty ?>" min="0" style="width: 60px;">
                        = RM <?= $subtotal ?>
                    </div>
                    <button type="submit" name="remove_item" value="<?= $item ?>" onclick="return confirm('Remove <?= $item ?> from cart?')">Remove</button>
                </li>
            <?php endforeach; ?>
        </ul>
        
        <div class="total-price">Total: RM <?= $total ?></div>
        
        <br>
        <button type="submit" name="update_cart" value="1">Update Cart</button>
    </form>
    
    <br><hr><br>
    <button onclick="if(confirm('Proceed to checkout?')) alert('Thank you for your purchase! Total: RM <?= $total ?>')" 
            style="background-color: #ff6b35; padding: 15px 30px; font-size: 16px;">
        Checkout (RM <?= $total ?>)
    </button>
<?php endif; ?>

<br><br>
<a href="/">Back to Shop</a>

<?php
$content = ob_get_clean();
$title = 'Your Cart';
include __DIR__ . '/../layouts/app.php';
?>