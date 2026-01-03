<?php ob_start(); ?>

<h1>Welcome to Sweet Desserts</h1>

<?php if (!empty($message)): ?>
    <p class="success-message"><?= $message ?></p>
<?php endif; ?>

<h2>Available Desserts</h2>

<?php foreach ($products as $product): ?>
    <form method="post">
        <?= $product->name ?> -> RM <?= $product->price ?>
        <input type="hidden" name="product" value="<?= $product->name ?>">
        <input type="number" name="quantity" value="1" min="1">
        <button type="submit">Add to Cart</button>
    </form>
<?php endforeach; ?>

<br>
<a href="/cart">View Cart</a>

<?php
$content = ob_get_clean();
$title = 'Dessert Shop';
include __DIR__ . '/../layouts/app.php';
?>