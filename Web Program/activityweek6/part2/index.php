<!-- PHP validation -->
<?php
// array
$prices = [
    "child" => 5,
    "adult" => 10,
    "senior" => 7,
];
$ticketLabel = [
    "child" => "(under 12)",
    "adult" => "(12 - 64)",
    "senior" => "(65+)",
];
// initialize variable
$error = "";
$name = "";
$ic = "";
$selectedTickets = [];
$selectedQty = [];
// hold value
$selectedTickets = $_POST["age"] ?? [];
$selectedQty = $_POST["quantity"] ?? [];
// post server call
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"] ?? "";
    $ic = $_POST["ic"] ?? "";

    // validation
    if (empty($name)) {
        $error .= "Enter name <br>";
    }
    if (empty($ic)) {
        $error .= "Enter ic <br>";
    }
    if (!empty($ic) && !is_numeric($ic)) {
        $error .= "IC must be numeric <br>";
    }
    if (!empty($ic) && strlen($ic) != 12) {
        $error .= "IC must be 12 digits <br>";
    }
    if (empty($selectedTickets)) {
        $error .= "Choose tickets to purchase";
    }
    if (empty($error)) {
        echo "<h3>ZOO DUNGUN</h3>";
        generateTicketID($ic);
        echo "<p>Name : " . htmlspecialchars($name) . "</p>";
        echo "<p>IC : " . htmlspecialchars($ic) . "</p>";
        calcPrice($prices, $selectedTickets, $selectedQty);
    }
}
?>
<!-- HTML -->
<!DOCTYPE html>
<?php
// ticket function
function generateTicketID($getIC)
{
    $ic = $getIC;
    $currentDateTime = date("YmdHi");
    $last4IC = substr($ic, -4);
    $ticketID = "{$currentDateTime}-{$last4IC}";
    echo "<p>TiketID: {$ticketID}</p>";
}
function calcPrice($arr_price, $arr_selectedTickets, $arr_selectedQty)
{
    $total_price = 0;
    echo "<h3>Ticket Purchase Summary</h3>";
    echo "<h4>Selected Age Groups and Quantities</h4>";
    foreach ($arr_selectedTickets as $age => $qty) {
        $quantity = (int) $arr_selectedQty[$age];
        $price = $quantity * $arr_price[$age];
        $total_price += $price;
        echo "<p>$age : {$quantity} ticket(s) - ({$quantity} x RM {$arr_price[$age]}) : RM $price</p> <br>";
    }
    echo "<h4>Total Price : $total_price</h4>";
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Ticket System</title>
    <!-- CSS -->
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "Segoe UI", Arial;
            font-size: 16px;
            margin: 0.2%;
        }
        h2, h3, h4, p {
            text-align: center;
        }
        .error {
            color: red;
            font-style: italic;
        }
        input[type="number"], input[type="text"], button {
            width: 100%;
            padding: 10px 20px;
            margin: 10px 5px;
            font-size: 16px;
            border: 1px solid lightgrey;
            border-radius: 10px;
        }
        input[type="number"] {
            width: 120px;
        }
        #checkbox-ticket {
            border: 1px solid lightgrey;
            border-radius: 10px;
            margin: 10px 0;
            display: flex;
            padding: 15px 0 0 10px;
        }
        .column-left {
            flex: 50%;
        }
        .rm {
            background-color: lightgreen;
            border: 2px solid green;
            font-size: 12px;
            margin-left: 20px;
            border-radius: 15px;
            padding: 10px;
        }
        button {
            background-color: green;
            color: white;
        }
    </style>
</head>
<body>
    <!-- validation error -->
    <p class="error">
        <?php echo $error; ?>
    </p>
    <h2>ZOO TICKETS</h2>
    <hr>
    <form action="" method="post">
        <!-- Name input -->
        <input type="text" name="name" id="name" placeholder="Name" value="<?php echo htmlspecialchars(
            $name,
        ); ?>"><br>

        <!-- Ic input -->
        <input type="text" name="ic" id="ic" placeholder="IC Number" value="<?php echo htmlspecialchars(
            $ic,
        ); ?>"><br>

        <!-- Age and quantity -->
        <label>Select Age Group(s) and Enter Quantity:</label><br>
        <?php foreach ($prices as $age => $price) { ?>
        <div id="checkbox-ticket">
            <div class="column-left">
                <?php
                // checkbox hold
                $checked = isset($selectedTickets[$age]) ? "checked" : "";
                $quantityValues = $selectedQty[$age] ?? "";
                echo "<input type='checkbox' name='age[$age]' value='$age' $checked>" .
                    ucfirst($age) .
                    " " .
                    $ticketLabel[$age] .
                    "<span class='rm'>" .
                    "RM " .
                    $price .
                    "</span>";
                ?>
            </div>
            <div class="column-right">
                <?php echo "<input type='number' name='quantity[$age]' value='{$quantityValues}' placeholder='Quantity'><br>"; ?>
            </div>
        </div>
        <?php } ?>

        <!-- button submit -->
        <button type="submit">Register</button>
    </form>
</body>
</html>
