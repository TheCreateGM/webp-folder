<?php
session_start();
$error = "";
$msg = "";

// array
$services = [
    "General Consultation" => 50,
    "Blood Test" => 80,
    "X-Ray" => 100,
    "MRI Scan" => 500,
    "Surgery" => 2000
];

// function
function calculateCost($selectedServices, $riskLevel, $services) {
    $totalCost = 0;
    foreach ($selectedServices as $service) {
        if (isset($services[$service])) {
            $totalCost += $services[$service];
        }
    }

    // risk level adjustment
    switch (strtolower($riskLevel)) {
        case 'low':
            $totalCost *= 1.0;
            break;
        case 'medium':
            $totalCost *= 1.3;
            break;
        case 'high':
            $totalCost *= 1.8;
            break;
    }

    return $totalCost;
}

// validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $selectedServices = $_POST['services'] ?? [];
    $riskLevel = $_POST['risk'] ?? '';

    if (empty($name) || empty($selectedServices) || empty($riskLevel)) {
        $error = "All fields are required.";
    } else {
        $totalCost = calculateCost($selectedServices, $riskLevel, $services);

        $_SESSION['patientCost'] = [
            'name' => $name,
            'services' => $selectedServices,
            'riskLevel' => $riskLevel,
            'totalCost' => $totalCost
        ];

        $msg = "Thank you, " . htmlspecialchars($name) . ". Your total cost for the selected services is $" . number_format($totalCost, 2) . ".";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question 4</title>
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
        <h2 class="text-2xl font-bold mb-4 text-center">Patient Cost Calculator</h2>
        <hr>
        <form action="" method="post" class="flex flex-col gap-4 mt-4">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="border rounder-lg focus:ring focus:ring-blue-300">
            <label for="services">Services</label>
            <div class="flex flex-col gap-2">
                <?php foreach( $services as $service => $cost ) : ?>
                    <div>
                        <input type="checkbox" name="services[]" value="<?php echo htmlspecialchars($service); ?>" id="<?php echo htmlspecialchars($service); ?>">
                        <label for="<?php echo htmlspecialchars($service); ?>"><?php echo htmlspecialchars($service) . " ($" . number_format($cost, 2) . ")"; ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <label for="risk">Risk Level</label>
            <select name="risk" id="risk" class="border rounder-lg focus:ring focus:ring-blue-300">
                <option>Low</option>
                <option>Medium</option>
                <option>High</option>
            </select>
            <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-700">Calculate</button>
        </form>
        <p class="text-center text-red-600 mt4 font-semibold"><?php echo $error; ?></p>
        <p class="text-center text-green-600 mt4 font-semibold"><?php echo $msg; ?></p>
    </div>
</body>
</html>