<?php
// Receipt Page
session_start();

if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: shopping.php');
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

$selectedProduct = $_POST['product'];
$quantity = $_POST['quantity'];

$fullname = $_SESSION['fullname'];
$phoneNo = $_SESSION['phoneNo'];
$icNo = $_SESSION['icNo'];

function calculateSubtotal($price, $quantity) {
    return $price * $quantity;
}

function getDiscountPercentage($subtotal) {
    if ($subtotal >= 40 && $subtotal <= 50) {
        return 2;
    } 
    elseif ($subtotal >= 51 && $subtotal <= 100) {
        return 5;
    } 
    elseif ($subtotal >= 101 && $subtotal <= 200) {
        return 10;
    } 
    elseif ($subtotal > 200) {
        return 12;
    } 
    else {
        return 0;
    }
}

function calculateDiscount($subtotal, $percentage) {
    return $subtotal * $percentage / 100;
}

function calculateTotal($subtotal, $discount) {
    return $subtotal - $discount;
}

$unitPrice = $products[$selectedProduct];
$subtotal = calculateSubtotal($unitPrice, $quantity);
$discountPercentage = getDiscountPercentage($subtotal);
$discountAmount = calculateDiscount($subtotal, $discountPercentage);
$finalTotal = calculateTotal($subtotal, $discountAmount);

$receiptNo = 'HMS' . date('Ymd') . rand(1000, 9999);
$date = date('d/m/Y H:i:s');
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hajra Mobile Store - Receipt</title>
    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
    <style>
        .container { max-width: 700px; }
        .btn { text-decoration: none; display: inline-block; }
        .btn-secondary { background-color: #008CBA; color: white; }
        .btn-secondary:hover { background-color: #007399; }
    </style>
</head>
<body>
    <div class="container">
        <div class="receipt-header">
            <h1>HAJRA MOBILE STORE</h1>
            <p>Dungun Branch</p>
            <p>Jalan Dungun Raya, 23000 Dungun, Terengganu</p>
            <p>Tel: 09-8481234 | Email: info@hajramobile.com</p>
        </div>
        
        <div class="receipt-info">
            <div class="info-item">
                <strong>Receipt No:</strong>
                <span><?php echo $receiptNo; ?></span>
            </div>
            <div class="info-item">
                <strong>Date & Time:</strong>
                <span><?php echo $date; ?></span>
            </div>
        </div>
        
        <div class="customer-section">
            <h3>Customer Information</h3>
            <p><strong>Name:</strong> <?php echo $fullname; ?></p>
            <p><strong>IC Number:</strong> <?php echo $icNo; ?></p>
            <p><strong>Phone:</strong> <?php echo $phoneNo; ?></p>
        </div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Unit Price (RM)</th>
                    <th style="text-align: right;">Amount (RM)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $selectedProduct; ?></td>
                    <td style="text-align: center;"><?php echo $quantity; ?></td>
                    <td style="text-align: right;">RM <?php echo number_format($unitPrice, 2); ?></td>
                    <td style="text-align: right;">RM <?php echo number_format($subtotal, 2); ?></td>
                </tr>
            </tbody>
        </table>
        
        <div class="calculation-section">
            <div class="calc-row subtotal">
                <span>Subtotal:</span>
                <span>RM <?php echo number_format($subtotal, 2); ?></span>
            </div>
            <div class="calc-row discount">
                <span>Discount (<?php echo $discountPercentage; ?>%):</span>
                <span>- RM <?php echo number_format($discountAmount, 2); ?></span>
            </div>
            <div class="calc-row total">
                <span>TOTAL TO PAY:</span>
                <span>RM <?php echo number_format($finalTotal, 2); ?></span>
            </div>
        </div>
        
        <div class="btn-group">
            <a href="shopping.php" class="btn btn-primary">Shop Again</a>
        </div>
        
        <div class="thank-you">
            <p><strong>Thank you for shopping with us!</strong></p>
            <p>Please come again.</p>
        </div>
    </div>
</body>
</html>
