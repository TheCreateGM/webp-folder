<?php
session_start();

// input
$user = "admin";
$pass = "password123";

$error = "";
$msg = "";

// validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputUser = $_POST['user'] ?? '';
    $inputPass = $_POST['pass'] ?? '';

    if (empty($inputUser) || empty($inputPass)) {
        $error = "All fields are required.";
    } else {
        if ($inputUser === $user && $inputPass === $pass) {
            $_SESSION['fullname'] = "Administrator";
            $_SESSION['email'] = "admin@gmail.com";
            $msg = "Welcome, " . htmlspecialchars($inputUser) . "!" . " Your email is " . $_SESSION['email'] . "." . " You have successfully logged in.";
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question 1</title>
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
        <h2 class="text-2xl font-bold mb-4 text-center">Login Form</h2>
        <hr>
        <form action="" method="post" class="flex flex-col gap-4 mt-4">
            <label for="user">Username :</label>
            <input type="text" name="user" id="user" class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="pass">Password :</label>
            <input type="text" name="pass" id="pass" class="border rounder-lg focus:ring focus:ring-blue-300">
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue700">Login</button>
        </form>
        <p class="text-center text-red-600 mt4 font-semibold"><?php echo $error; ?></p>
        <p class="text-center text-green-600 mt4 font-semibold"><?php echo $msg; ?></p>
    </div>
</body>
</html>