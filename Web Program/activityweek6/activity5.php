<?php
// array services
$services = [
    "Consultation" => 50,
    "Chemotherapy" => 2000,
    "Surgery" => 3000,
    "Blood Test" => 10,
    "CT Scan" => 450,
    "Ultrasound" => 150,
    "Mobility Equipment (Wheelchair / Crutches / folding Walker)" => 50,
];

// patient method
function generatePatientID($ic)
{
    $year = date("Y");
    $last4 = substr($ic, -4);
    $rand = rand(1000, 9999);
    return $year . "/" . $last4 . "/" . $rand;
}

// risk level method
function getRiskLevel($total)
{
    if ($total > 5500) {
        return "High";
    } elseif ($total >= 3000 && $total <= 5499) {
        return "Moderate";
    } else {
        return "Low";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $ic = $_POST["ic"];
    $blood = $_POST["blood"];
    if (isset($_POST["services"])) {
        $selected_services = $_POST["services"];
    } else {
        $selected_services = [];
    }

    $patientID = generatePatientID($ic);

    $total = 0;
    $service_details = [];

    foreach ($selected_services as $service) {
        $charge = $services[$service];
        $service_details[] = ["name" => $service, "charge" => $charge];
        $total = $total + $charge;
    }

    $consultation_fee = $services["Consultation"];
    $total = $total + $consultation_fee;

    $risk = getRiskLevel($total);
    $datetime = date("d-m-Y H:i:s");
    ?>
    <div>
        <h2>Treatment Appointment Card</h2>
        <table border="1">
            <tr>
                <th>Patient ID</th>
                <td><?php echo $patientID; ?></td>
            </tr>
            <tr>
                <th>Name</th>
                <td><?php echo htmlspecialchars($name); ?></td>
            </tr>
            <tr>
                <th>IC Number</th>
                <td><?php echo htmlspecialchars($ic); ?></td>
            </tr>
            <tr>
                <th>Blood Type</th>
                <td><?php echo htmlspecialchars($blood); ?></td>
            </tr>
            <tr>
                <th>Consultation Fee</th>
                <td>RM <?php echo number_format($consultation_fee, 2); ?></td>
            </tr>
            <tr>
                <th>Selected Services</th>
                <td>
                    <ul>
                    <?php if (count($service_details) > 0) {
                        foreach ($service_details as $s) {
                            echo "<li>" .
                                $s["name"] .
                                " - RM " .
                                number_format($s["charge"], 2) .
                                "</li>";
                        }
                    } else {
                        echo "<li>None</li>";
                    } ?>
                    </ul>
                </td>
            </tr>
            <tr>
                <th>Total Charges</th>
                <td>RM <?php echo number_format($total, 2); ?></td>
            </tr>
            <tr>
                <th>Patient Risk</th>
                <td><?php echo $risk; ?></td>
            </tr>
            <tr>
                <th>Date/Time</th>
                <td><?php echo $datetime; ?></td>
            </tr>
        </table>
    </div>
    <?php
} else {
     ?>
    <form method="post">
        <h2>Register Treatment</h2>
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>
        <label>IC Number:</label><br>
        <input type="text" name="ic" required><br><br>
        <label>Blood Type:</label><br>
        <input type="text" name="blood" required><br><br>
        <label>Select Services:</label><br>
        <?php foreach ($services as $key => $value) {
            if ($key == "Consultation") {
                continue;
            }
            echo '<input type="checkbox" name="services[]" value="' .
                $key .
                '"> ' .
                $key .
                " (RM " .
                $value .
                ")<br>";
        } ?>
        <br>
        <input type="submit" value="Register">
    </form>
    <?php
}
?>
