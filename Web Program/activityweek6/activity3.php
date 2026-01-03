<?php
$toppings = [
    "Cheese",
    "Pepperoni",
    "Mushrooms",
    "Olives",
    "Chicken",
    "Pineapple",
];

// Simple validation and processing
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = trim($_POST["customer_name"]);
    $selected_toppings = isset($_POST["toppings"]) ? $_POST["toppings"] : [];

    // Basic validation
    if (empty($customer_name)) {
        echo "<p style='color:red;'>Please enter your name.</p>";
    } else {
        echo "<h3>Order Summary</h3>";
        echo "<p><strong>Name:</strong> " .
            htmlspecialchars($customer_name) .
            "</p>";
        echo "<p><strong>Toppings:</strong> ";
        if (!empty($selected_toppings)) {
            echo htmlspecialchars(implode(", ", $selected_toppings));
        } else {
            echo "No toppings selected.";
        }
        echo "</p><hr>";
    }
}
?>

<form method="post" action="">
    <label for="customer_name">Customer Name:</label><br>
    <input type="text" id="customer_name" name="customer_name" required><br><br>

    <label>Select Your Pizza Toppings:</label><br>
    <?php foreach ($toppings as $topping) {
        echo "<input type='checkbox' id='$topping' name='toppings[]' value='$topping'>
              <label for='$topping'>$topping</label><br>";
    } ?>

    <br>
    <button type="submit">Place Order</button>
</form>
