<?php
$paymentMethods = [
    "Credit Card",
    "Online Banking",
    "E-Wallet",
    "Cash on Delivery",
];

if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["customer_name"]) &&
    isset($_POST["payment"])
) {
    $customer_name = trim($_POST["customer_name"]);
    $payment = $_POST["payment"];

    $errors = [];

    if (empty($customer_name)) {
        $errors[] = "Customer name is required.";
    }

    if (!in_array($payment, $paymentMethods)) {
        $errors[] = "Invalid payment method selected.";
    }

    if (empty($errors)) {
        echo "<p>Thank you, <strong>" .
            htmlspecialchars($customer_name) .
            "</strong>!</p>";
        echo "<p>Your selected payment method is: <strong>" .
            htmlspecialchars($payment) .
            "</strong>.</p>";
    } else {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<body>
<form method="post">
<label for="customer_name">Customer Name:</label><br>
<input type="text" id="customer_name" name="customer_name"><br><br>
<label>Payment Method:</label><br>
<?php foreach ($paymentMethods as $method) {
    echo "<input type='radio' id='$method' name='payment' value='$method'> <label for='$method'>$method</label><br>";
} ?>
    <br>
    <button type="submit">Proceed to Payment</button>
</form>
</body>
</html>
