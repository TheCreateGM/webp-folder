<?php
// 1. Apply Session
session_start();

// 2. Define Array for Services (Table 2.1)
// Note: Consultation is handled separately as a mandatory fee based on instructions
$services_list = [
    "Chemotherapy" => 2000,
    "Surgery" => 3000,
    "Blood Test" => 10,
    "CT Scan" => 450,
    "Ultrasound" => 150,
    "Mobility Equipment (Wheelchair/Crutches/Walker)" => 50
];

$consultation_fee = 50; // Mandatory fee

// 3. Function to Determine Patient Risk (Table 2.2)
function getPatientRisk($total_charges) {
    if ($total_charges > 5500) {
        return "High";
    } elseif ($total_charges >= 3000 && $total_charges <= 5499) {
        return "Moderate";
    } else {
        return "Low";
    }
}

$errors = [];
$success = false;

// 4. Form Handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 5. Field Validation
    $name = trim($_POST['patient_name']);
    $ic_number = trim($_POST['patient_ic']);
    $phone = trim($_POST['patient_phone']);
    $selected_services = isset($_POST['services']) ? $_POST['services'] : [];

    if (empty($name)) { $errors['name'] = "Patient Name is required."; }
    if (empty($ic_number)) { $errors['ic'] = "IC Number is required."; }
    if (empty($phone)) { $errors['phone'] = "Phone Number is required."; }

    // If no errors, process calculation
    if (empty($errors)) {
        $total_cost = $consultation_fee; // Start with mandatory fee
        $breakdown = []; // To store selected items for the receipt

        // Add consultation to breakdown
        $breakdown["Consultation"] = $consultation_fee;

        // 6. Control Structure (Foreach) to calculate cost
        foreach ($selected_services as $service_key) {
            if (array_key_exists($service_key, $services_list)) {
                $price = $services_list[$service_key];
                $total_cost += $price;
                $breakdown[$service_key] = $price;
            }
        }

        $risk_level = getPatientRisk($total_cost);

        // Store data in session to simulate passing data or persistent state
        $_SESSION['receipt'] = [
            'name' => $name,
            'ic' => $ic_number,
            'phone' => $phone,
            'breakdown' => $breakdown,
            'total' => $total_cost,
            'risk' => $risk_level
        ];
        
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Cost Calculator</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">

    <div class="container mx-auto px-4 max-w-4xl">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-blue-800">Hospital Cost Calculator</h1>
            <p class="text-gray-600">Calculate patient fees and risk assessment</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Left Column: Input Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4 border-b pb-2">Patient Information</h2>
                
                <form action="" method="POST">
                    <!-- Patient Name -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="patient_name">
                            Patient Name
                        </label>
                        <input class="shadow appearance-none border <?php echo isset($errors['name']) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                               id="patient_name" name="patient_name" type="text" placeholder="Full Name" value="<?php echo isset($_POST['patient_name']) ? htmlspecialchars($_POST['patient_name']) : ''; ?>">
                        <?php if(isset($errors['name'])): ?>
                            <p class="text-red-500 text-xs italic"><?php echo $errors['name']; ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Patient IC -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="patient_ic">
                            IC / ID Number
                        </label>
                        <input class="shadow appearance-none border <?php echo isset($errors['ic']) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                               id="patient_ic" name="patient_ic" type="text" placeholder="e.g. 900101-10-1234" value="<?php echo isset($_POST['patient_ic']) ? htmlspecialchars($_POST['patient_ic']) : ''; ?>">
                        <?php if(isset($errors['ic'])): ?>
                            <p class="text-red-500 text-xs italic"><?php echo $errors['ic']; ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Phone -->
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="patient_phone">
                            Contact Number
                        </label>
                        <input class="shadow appearance-none border <?php echo isset($errors['phone']) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                               id="patient_phone" name="patient_phone" type="text" placeholder="012-3456789" value="<?php echo isset($_POST['patient_phone']) ? htmlspecialchars($_POST['patient_phone']) : ''; ?>">
                        <?php if(isset($errors['phone'])): ?>
                            <p class="text-red-500 text-xs italic"><?php echo $errors['phone']; ?></p>
                        <?php endif; ?>
                    </div>

                    <h2 class="text-xl font-semibold mb-4 border-b pb-2">Services (Table 2.1)</h2>
                    
                    <!-- Mandatory Consultation -->
                    <div class="flex items-center mb-2 bg-blue-50 p-2 rounded">
                        <input type="checkbox" checked disabled class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                        <label class="ml-2 text-sm font-medium text-gray-900 w-full flex justify-between">
                            <span>Consultation (Mandatory)</span>
                            <span class="font-bold">RM <?php echo $consultation_fee; ?></span>
                        </label>
                    </div>

                    <!-- Dynamic Services from Array -->
                    <?php foreach($services_list as $item => $price): ?>
                    <div class="flex items-center mb-2">
                        <input id="<?php echo md5($item); ?>" name="services[]" value="<?php echo $item; ?>" type="checkbox" 
                               class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                        <label for="<?php echo md5($item); ?>" class="ml-2 text-sm font-medium text-gray-900 w-full flex justify-between">
                            <span><?php echo $item; ?></span>
                            <span class="text-gray-600">RM <?php echo $price; ?></span>
                        </label>
                    </div>
                    <?php endforeach; ?>

                    <div class="mt-6">
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-300" type="submit">
                            Calculate Cost
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Output Display -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4 border-b pb-2">Payment Receipt</h2>
                
                <?php if($success && isset($_SESSION['receipt'])): 
                    $r = $_SESSION['receipt'];
                ?>
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded border">
                            <p class="text-sm text-gray-600">Patient Name:</p>
                            <p class="font-bold text-lg uppercase"><?php echo $r['name']; ?></p>
                            <div class="flex justify-between mt-2">
                                <div>
                                    <p class="text-sm text-gray-600">ID No:</p>
                                    <p class="font-medium"><?php echo $r['ic']; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Contact:</p>
                                    <p class="font-medium"><?php echo $r['phone']; ?></p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <p class="font-semibold mb-2 text-gray-700">Charges Breakdown:</p>
                            <ul class="border rounded divide-y">
                                <?php foreach($r['breakdown'] as $svc => $amt): ?>
                                    <li class="flex justify-between p-2 text-sm">
                                        <span><?php echo $svc; ?></span>
                                        <span class="font-mono">RM <?php echo number_format($amt, 2); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="flex justify-between items-center bg-blue-100 p-4 rounded text-blue-900">
                            <span class="text-lg font-bold">Total Amount:</span>
                            <span class="text-2xl font-bold">RM <?php echo number_format($r['total'], 2); ?></span>
                        </div>

                        <!-- Risk Display (Table 2.2) -->
                        <div class="text-center mt-4">
                            <p class="text-gray-600 mb-1">Patient Risk Assessment</p>
                            <?php 
                                $riskColor = 'bg-green-100 text-green-800';
                                if($r['risk'] == 'Moderate') $riskColor = 'bg-yellow-100 text-yellow-800';
                                if($r['risk'] == 'High') $riskColor = 'bg-red-100 text-red-800';
                            ?>
                            <span class="<?php echo $riskColor; ?> text-lg font-bold px-4 py-2 rounded-full border shadow-sm inline-block w-full">
                                <?php echo $r['risk']; ?> Risk
                            </span>
                            <p class="text-xs text-gray-400 mt-2">Based on total charges (Table 2.2)</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center h-64 text-gray-400">
                        <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <p>Enter details and submit to view calculation.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>