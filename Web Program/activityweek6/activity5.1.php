<?php
// Array of services and their charges
$services = [
    "Consultation" => 50,
    "Chemotherapy" => 2000,
    "Surgery" => 3000,
    "Blood Test" => 10,
    "CT Scan" => 450,
    "Ultrasound" => 150,
    "Mobility Equipment (Wheelchair / Crutches / folding Walker)" => 50,
];

function generatePatientID($ic)
{
    $year = date("Y");
    $last4 = substr($ic, -4);
    $rand = rand(1000, 9999);
    return $year . "/" . $last4 . "/" . $rand;
}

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
    $selected_services = isset($_POST["services"]) ? $_POST["services"] : [];

    $patientID = generatePatientID($ic);

    $total = 0;
    $service_details = [];

    foreach ($selected_services as $service) {
        $charge = $services[$service];
        $service_details[] = ["name" => $service, "charge" => $charge];
        $total += $charge;
    }

    // Add consultation fee (always included)
    $consultation_fee = $services["Consultation"];
    $total += $consultation_fee;

    $risk = getRiskLevel($total);
    $datetime = date("d-m-Y H:i:s");
    ?>
    <style>
    .card {
        border: 2px solid #333;
        padding: 20px;
        width: 400px;
        margin: 30px auto;
        background: #f9f9f9;
        font-family: Arial, sans-serif;
        border-radius: 10px;
    }
    .card h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    .card table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }
    .card table td, .card table th {
        border: 1px solid #ccc;
        padding: 6px;
        text-align: left;
    }
    .risk-high { color: red; font-weight: bold; }
    .risk-moderate { color: orange; font-weight: bold; }
    .risk-low { color: green; font-weight: bold; }
    </style>
    <div class="card">
        <h2>Treatment Appointment Card</h2>
        <table>
            <tr><th>Patient ID</th><td><?php echo $patientID; ?></td></tr>
            <tr><th>Name</th><td><?php echo htmlspecialchars(
                $name,
            ); ?></td></tr>
            <tr><th>IC Number</th><td><?php echo htmlspecialchars(
                $ic,
            ); ?></td></tr>
            <tr><th>Blood Type</th><td><?php echo htmlspecialchars(
                $blood,
            ); ?></td></tr>
            <tr><th>Consultation Fee</th><td>RM <?php echo number_format(
                $consultation_fee,
                2,
            ); ?></td></tr>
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
            <tr><th>Total Charges</th><td>RM <?php echo number_format(
                $total,
                2,
            ); ?></td></tr>
            <tr>
                <th>Patient Risk</th>
                <td>
                    <?php
                    $risk_class = "risk-low";
                    if ($risk == "High") {
                        $risk_class = "risk-high";
                    } elseif ($risk == "Moderate") {
                        $risk_class = "risk-moderate";
                    }
                    echo "<span class='$risk_class'>$risk</span>";
                    ?>
                </td>
            </tr>
            <tr><th>Date/Time</th><td><?php echo $datetime; ?></td></tr>
        </table>
    </div>
    <?php
} else {
     ?>
<form method="post" style="width:400px;margin:30px auto;padding:20px;border:1px solid #ccc;border-radius:10px;background:#f4f4f4;">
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
        } // Consultation always included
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
