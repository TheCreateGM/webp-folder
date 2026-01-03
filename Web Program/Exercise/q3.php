<?php
session_start();
$error = "";
$msg = "";

// validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $type = $_POST['type'] ?? '';
    $qty = $_POST['qty'] ?? '';

    if (empty($name) || empty($email) || empty($phone) || empty($type) || empty($qty)) {
        $error = "All fields are required.";
    } else {
        // calculate total price
        $pricePerTicket = 0;
        switch (strtolower($type)) {
            case 'standard':
                $pricePerTicket = 100;
                break;
            case 'premium':
                $pricePerTicket = 600;
                break;
            case 'vip':
                $pricePerTicket = 1200;
                break;
            default:
                $error = "Invalid ticket type.";
        }

        $totalPrice = $pricePerTicket * (int)$qty;

        // discounts
        if ($totalPrice > 3000) {
            $pricePerTicket *= 0.15;
        } elseif ($totalPrice > 1000) {
            $pricePerTicket *= 0.10; 
        }

        if (empty($error)) {
            $totalPrice = $pricePerTicket * (int)$qty;

            $_SESSION['booking'] = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'type' => $type,
                'qty' => $qty,
                'totalPrice' => $totalPrice
            ];

            $msg = "Thank you, " . htmlspecialchars($name) . ", for booking " . htmlspecialchars($qty) . " " . htmlspecialchars($type) . " ticket(s). Your total price is $" . number_format($totalPrice, 2) . ". We will contact you at " . htmlspecialchars($email) . " or " . htmlspecialchars($phone) . ".";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question 3</title>
    <!-- CDN CSS -->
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
        <h1 class="text-2xl font-bold mb-4 text-center">Event Booking</h1>
        <hr>
        <form action="" method="post" class="flex flex-col gap-4 mt-4">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="phone">Phone Number</label>
            <input type="text" name="phone" id="phone" class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="type">Ticket Type</label>
            <select name="type" id="type" class="border rounder-lg focus:ring focus:ring-blue-300">
                <option>Standard</option>
                <option>Premium</option>
                <option>VIP</option>
            </select>
            <label for="qty">Quantity</label>
            <input type="number" name="qty" id="qty" min="1" placeholder="Number" class="border rounder-lg focus:ring focus:ring-blue-300"><br><br>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue700">Book</button>
        </form>
        <p class="text-center text-red-600 mt4 font-semibold"><?php echo $error; ?></p>
        <p class="text-center text-green-600 mt4 font-semibold"><?php echo $msg ?></p>
    </div>
</body>
</html>