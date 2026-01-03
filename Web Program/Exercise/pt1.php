<?php
session_start();
$error = "";
$msg = "";

// array
$price = [
    "infant" => 0,
    "children" => 5,
    "adult" => 10,
    "old" => 7
];

// function
function calculateTotal($qty, $price) {
    $total = 0;
    foreach ($qty as $category => $amount) {
        $total += $amount * $price[$category];
    }
    return $total;
}

// validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $qty = [
        'infant' => (int)($_POST['infant'] ?? 0),
        'children' => (int)($_POST['children'] ?? 0),
        'adult' => (int)($_POST['adult'] ?? 0),
        'old' => (int)($_POST['old'] ?? 0)
    ];

    if (empty($qty['infant']) && empty($qty['children']) && empty($qty['adult']) && empty($qty['old'])) {
        $error = "All fields are required.";
    } else {
        foreach ($qty as $category => $amount) {
            $pricePerTicket = $price[$category];
            $cost = $amount * $pricePerTicket;
            $breakdown[] = ucfirst($category) . ": " . $amount . " x $" . number_format($pricePerTicket, 2) . " = $" . number_format($cost, 2);
        }
    }

    $total = calculateTotal($qty, $price);

    $msg = "Thank you for visiting Terengganu Bird Park. Your total ticket price is $" . number_format($total, 2) . ".";  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practical Test 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
        }
        .container {
            max-width: 400px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <!-- Form -->
    <div class="container mx-auto mt-10 px-54">
        <h1 class="text-2xl font-bold mb-4 text-center">Terengganu Bird Park Ticketing</h1>
        <hr>
        <form action="" method="post" class="flex flex-col gap-4 mt-4">
            <label for="infant">Infant (0-2 years) - $0 :</label>
            <input type="number" name="infant" id="infant" required class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="children">Children (3-12 years) - $5 :</label>
            <input type="number" name="children" id="children" required class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="adult">Adult (13-59 years) - $10 :</label>
            <input type="number" name="adult" id="adult" required class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="old">Old (60 years and above) - $7 :</label>
             <input type="number" name="old" id="old" required class="border rounder-lg focus:ring focus:ring-blue-300">
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue700">Generate Receipt</button>
        </form>
        <?php if (!empty($breakdown)): ?>
            <hr>
            <h2 class="text-2xl font-bold mb-4 text-center">Receipt Breakdown:</h2>
            <ul class="list-disc list-inside">
                <?php foreach ($breakdown as $line): ?>
                    <li class="text-center mt4"><?php echo $line; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <p class="text-center text-red-600 mt4 font-semibold"><?php echo $error; ?></p>
        <p class="text-center text-green-600 mt4 font-semibold"><?php echo $msg; ?></p>
    </div>
</body>
</html>