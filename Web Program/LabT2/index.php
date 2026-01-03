<?php
// array
$coffee_menu = [
    "Espresso" => 6.5,
    "Americano" => 7.0,
    "Latte" => 8.5,
    "Cappuccino" => 8.5,
    "Mocha" => 9.0,
    "Caramel Macchiato" => 10.5,
    "Hazelnut Latte" => 10.0,
];

$customer_name = "";
$customer_email = "";
$order_type = "";
$selected_coffee = "";
$quantity = 1;
$special_instructions = "";
$phone_number = "";
$errors = [];

// calculate method
function calculate_price($coffee, $quantity, $menu)
{
    $subtotal = 0;
    $discount = 0;
    $final_price = 0;

    if (array_key_exists($coffee, $menu)) {
        $subtotal = $menu[$coffee] * $quantity;
        if ($subtotal > 100) {
            $discount = $subtotal * 0.1;
        }
        $final_price = $subtotal - $discount;
    }

    return [
        "subtotal" => $subtotal,
        "discount" => $discount,
        "final_price" => $final_price,
    ];
}

// server post
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["customer_name"])) {
        $errors[] = "Customer Name is required.";
    } else {
        $customer_name = $_POST["customer_name"];
    }

    if (empty($_POST["customer_email"])) {
        $errors[] = "Email is required.";
    } else {
        $customer_email = $_POST["customer_email"];
    }

    if (empty($_POST["phone_number"])) {
        $errors[] = "Phone Number is required.";
    } else {
        $phone_number = $_POST["phone_number"];
    }

    if (empty($_POST["order_type"])) {
        $errors[] = "Please select an Order Type.";
    } else {
        $order_type = $_POST["order_type"];
    }

    if (empty($_POST["selected_coffee"])) {
        $errors[] = "You must select a coffee.";
    } else {
        $selected_coffee = $_POST["selected_coffee"];
    }

    if (empty($_POST["quantity"]) || $_POST["quantity"] <= 0) {
        $errors[] = "Quantity must be at least 1.";
    } else {
        $quantity = (int) $_POST["quantity"];
    }

    $special_instructions = $_POST["special_instructions"];
}
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coffee Order</title>
    <!-- CSS -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        h2, h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        input[type="radio"] {
            width: auto;
            margin-right: 8px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .radio-group label {
            display: flex;
            align-items: center;
            font-weight: normal;
            margin-bottom: 0;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        input[type="submit"] {
            background: #27ae60;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background: #219a52;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            border: 1px solid #f5c6cb;
            margin-bottom: 20px;
        }

        .error p {
            margin: 5px 0;
        }

        .receipt {
            background: #e8f5e8;
            padding: 20px;
            border: 1px solid #c3e6c3;
            border-radius: 4px;
            margin-top: 20px;
        }

        .receipt hr {
            margin: 15px 0;
            border: none;
            border-top: 1px solid #bbb;
        }

        .receipt p {
            margin: 8px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Coffee Order</h1>
    <!-- validation -->
    <?php if (!empty($errors)) {
        echo '<div class="error">';
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
        echo "</div>";
    } ?>

    <form method="post">
        <div>
            <label>Customer Name:</label>
            <input type="text" name="customer_name" value="<?php echo $customer_name; ?>">
        </div>

        <div>
            <label>Email:</label>
            <input type="email" name="customer_email" value="<?php echo $customer_email; ?>">
        </div>

        <div>
            <label>Phone Number:</label>
            <input type="tel" name="phone_number" value="<?php echo $phone_number; ?>">
        </div>

        <div>
            <label>Choose Coffee:</label>
            <select name="selected_coffee">
                <option value="">-- Select --</option>
                <?php foreach ($coffee_menu as $coffee_name => $price) {
                    $selected_attr =
                        $selected_coffee == $coffee_name ? "selected" : "";
                    echo "<option value=\"$coffee_name\" $selected_attr>$coffee_name - RM $price</option>";
                } ?>
            </select>
        </div>

        <div>
            <label>Quantity:</label>
            <input type="number" name="quantity" min="1" value="<?php echo $quantity; ?>">
        </div>

        <div>
            <label>Order Type:</label>
            <div class="radio-group">
                <label><input type="radio" name="order_type" value="Dine-in" <?php if (
                    $order_type == "Dine-in"
                ) {
                    echo "checked";
                } ?>> Dine-in</label>
                <label><input type="radio" name="order_type" value="Takeaway" <?php if (
                    $order_type == "Takeaway"
                ) {
                    echo "checked";
                } ?>> Takeaway</label>
            </div>
        </div>

        <div>
            <label>Special Instructions:</label>
            <textarea name="special_instructions"><?php echo $special_instructions; ?></textarea>
        </div>

        <input type="submit" value="Place Order">
    </form>
    <!-- server post output -->
    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) {
        $pricing = calculate_price($selected_coffee, $quantity, $coffee_menu);

        echo '<div class="receipt">';
        echo "<h2>Order Receipt</h2>";
        echo "<p><strong>Thank you, $customer_name!</strong></p>";
        echo "<p>Order confirmed. Receipt sent to <strong>$customer_email</strong>.</p>";
        echo "<hr>";
        echo "<h3>Order Summary:</h3>";
        echo "<p><strong>Phone:</strong> $phone_number</p>";
        echo "<p><strong>Order Type:</strong> $order_type</p>";
        echo "<p><strong>Coffee:</strong> $quantity x $selected_coffee</p>";
        if (!empty($special_instructions)) {
            echo "<p><strong>Instructions:</strong> $special_instructions</p>";
        }
        echo "<hr>";
        echo "<h3>Payment:</h3>";
        echo "<p><strong>Subtotal:</strong> RM " .
            number_format($pricing["subtotal"], 2) .
            "</p>";
        if ($pricing["discount"] > 0) {
            echo "<p><strong>Discount (10%):</strong> - RM " .
                number_format($pricing["discount"], 2) .
                "</p>";
        }
        echo "<p><strong>Total:</strong> RM " .
            number_format($pricing["final_price"], 2) .
            "</p>";
        echo "</div>";
    } ?>
</div>

</body>
</html>
