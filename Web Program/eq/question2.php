<!DOCTYPE html>
<html>
<head>
    <title>Post Office - Small Parcel Service</title>
    <style>
        body {
            font-family: Arial;
            max-width: 700px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        .receipt {
            border: 2px dashed #333;
            padding: 20px;
            margin-top: 20px;
            background: #fffef0;
        }
        .receipt h2 {
            text-align: center;
            color: #28a745;
        }
        .error {
            color: red;
            font-weight: bold;
            padding: 10px;
            background: #ffe6e6;
            border: 1px solid red;
        }
    </style>
</head>
<body>
    <h1>Small Parcel Delivery Service</h1>

    <form method="POST">
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Delivery Address:</label>
            <input type="text" name="address" required>
        </div>

        <div class="form-group">
            <label>Phone Number:</label>
            <input type="text" name="phone" pattern="[0-9]{10,11}" placeholder="10-11 digits" required>
        </div>

        <div class="form-group">
            <label>Parcel Category:</label>
            <select name="category" required>
                <option value="">Select Category</option>
                <?php
                // Parcel categories
                $categories = [
                    "Documents",
                    "Books",
                    "Clothing",
                    "Electronics",
                    "Toys",
                    "Cosmetics",
                    "Food Items",
                    "Accessories",
                    "Stationery",
                    "Gifts",
                ];

                // Populate dropdown
                foreach ($categories as $cat) {
                    echo "<option value='$cat'>$cat</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Weight (grams):</label>
            <input type="number" name="weight" min="1" required>
        </div>

        <button type="submit" name="submit">Calculate Charges</button>
    </form>

<?php
if (isset($_POST["submit"])) {
    // Get form data
    $name = ucwords(strtolower($_POST["name"]));
    $address = $_POST["address"];
    $phone = $_POST["phone"];
    $category = $_POST["category"];
    $weight = $_POST["weight"];

    // Calc charges
    $charges = calculateCharges($weight);

    // Show output
    if (is_numeric($charges)) {
        displayReceipt($name, $address, $phone, $category, $weight, $charges);
    } else {
        echo "<div class='error'>$charges</div>";
    }
}

// Calculate charges
function calculateCharges($weight)
{
    if ($weight > 1000) {
        return "Maximum weight for small parcel exceeded. Please use large parcel service instead.";
    } elseif ($weight <= 300) {
        return 5;
    } else {
        // Charge: RM5 + RM2/100g over 300g
        $extra_weight = $weight - 300;
        $extra_charge = ceil($extra_weight / 100) * 2;
        return 5 + $extra_charge;
    }
}

// Display receipt
function displayReceipt($name, $address, $phone, $category, $weight, $charges)
{
    echo "<div class='receipt'>";
    echo "<h2>Delivery Receipt</h2>";
    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>Delivery Address:</strong> $address</p>";
    echo "<p><strong>Phone Number:</strong> $phone</p>";
    echo "<p><strong>Parcel Category:</strong> $category</p>";
    echo "<p><strong>Weight:</strong> {$weight}g</p>";
    echo "<p><strong>Charges:</strong> RM " .
        number_format($charges, 2) .
        "</p>";
    echo "</div>";
}
?>

</body>
</html>
