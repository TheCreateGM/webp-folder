<?php
session_start();
$error = "";
$msg = "";

// input
$user = "admin";
$pass = "123";

// validation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $inUser = $_POST['user'] ?? '';
    $inPass = $_POST['pass'] ?? '';

    if (empty($inUser) || empty($inPass)) {
        $error = "All fields are required.";
    }
    else {
        if ($inUser === $user && $inPass === $pass) {
            $_SESSION['fullname'] = "Administrator";
            $_SESSION['email'] = htmlspecialchars($user) . "@gmail.com";
            $date = date("Y-m-d H:i:s");
            $msg = "Welcome, " . htmlspecialchars($inUser) . "! Your email is " . $_SESSION['email'] . ". You have successfully logged in on " . $date . ".";
        }
        else {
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
    <title>Question 1 update</title>
    <!-- CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: aliceblue;
        }
        .container {
            max-width: 400px;
            background-color: azure;
            padding: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Form -->
    <div class="container mx-auto mt-10 px-54">
        <h2 class="text-2xl font-bold mb-4 text-center">Login Form</h2>
        <hr>
        <form action="" method="post" class="flex flex-col gap-4 mt-4">
            <label for="user">Username</label>
            <input type="text" id="user" name="user" class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="pass">Password</label>
            <input type="text" name="pass" id="pass" class="border rounded-lg focus:ring focus:ring-blue-300">
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Login</button>
        </form>
        <!-- Output/Print -->
        <?php if (!empty($error) || !empty($msg)): ?>
            <hr>
            <div class="bg-red-300 w-full rounded-lg mt-4">
                <p class="text-center text-red-600 mt4 font-semibold"><?php echo $error; ?></p>
            </div>
            <hr>
            <div class="bg-green-300 w-full rounded-lg mt-4">
                <p class="text-center text-green-600 mt4 font-semibold"><?php echo $msg; ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>