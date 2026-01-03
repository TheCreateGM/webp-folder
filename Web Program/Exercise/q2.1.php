<?php
session_start();
$error = "";
$msg = "";

// validation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $job = $_POST['job'] ?? '';

    if (empty($name) || empty($email) || empty($phone) || empty($job)) {
        $error = 'All fields are required.';
    }
    else {
        // generate ID
        $year = date('Y');
        $fLetter = strtoupper($job[0]);
        $sLetter = strtoupper($job[1]);
        $random = rand(100, 999);
        $ran = rand(10, 99);

        $id = strtoupper($year . '/' . $name . '/' . $fLetter . $sLetter . '/' . $random . '.' . $ran);

        $_SESSION['jobApplyID'] = [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'job' => $job
        ];

        $msg = 'Thank you, ' . htmlspecialchars($name) . ", for applying for the " . htmlspecialchars($job) . " position. Your application ID is " . $id . ". We will contact you at " . htmlspecialchars($email) . " or " . htmlspecialchars($phone) . ".";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question 2 update</title>
    <!-- CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: azure;
        }
        .container {
            max-width: 400px;
            background-color: beige;
            padding: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container mx-auto mt-10 px-54">
        <h1 class="text-2xl font-bold mb-4 text-center">Job Application Form</h1>
        <hr>
        <form action="" method="post" class="flex flex-col gap-4 mt-4">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="border rounder-lg focus:ring focus ring-blue-300">
            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="job">Job Postion</label>
            <select name="job" id="job" class="border rounder-lg focus:ring focus:ring-blue-300">
                <option value="">--Choose Job--</option>
                <option>Web Development</option>
                <option>Mobile Development</option>
                <option>System Development</option>
                <option>Networking</option>
            </select>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Submit</button>
        </form>
        <!-- Output/Print -->
        <?php if (!empty($error) || !empty($msg)): ?>
            <hr>
            <div class="bg-red-300 w-full rounded-lg mt-4">
                <p class="text-center text-red-600 mt-4 font-semibold"><?php echo $error ?></p>
            </div>
            <hr>
            <div class="bg-green-300 w-full rounded-lg mt-4">
                <p class="text-center text-green-600 mt-4 font-semibold"><?php echo $msg ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>