<!DOCTYPE html>
<html>
<head>
    <title>Patient Registration - Sultan Ahmad Shah Medical Centre</title>
    <style>
        body {
            font-family: Arial;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .card {
            border: 2px solid #333;
            padding: 20px;
            margin-top: 20px;
            background: #f9f9f9;
        }
        .card h2 {
            text-align: center;
            color: #007bff;
        }
    </style>
</head>
<body>
    <h1>Patient Registration Form</h1>

    <form method="POST">
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>IC Number:</label>
            <input type="text" name="ic" pattern="[0-9]{12}" placeholder="12 digits" required>
        </div>

        <div class="form-group">
            <label>Phone Number:</label>
            <input type="text" name="phone" pattern="[0-9]{10,11}" placeholder="10-11 digits" required>
        </div>

        <div class="form-group">
            <label>Blood Type:</label>
            <select name="blood_type" required>
                <option value="">Select Blood Type</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select>
        </div>

        <button type="submit" name="submit">Register Patient</button>
    </form>

<?php if (isset($_POST["submit"])) {
    // Get data
    $name = $_POST["name"];
    $ic = $_POST["ic"];
    $phone = $_POST["phone"];
    $blood_type = $_POST["blood_type"];

    // Capitalize name
    $name = ucwords(strtolower($name));

    // Generate Patient ID
    $year = date("Y");
    $last4ic = substr($ic, -4);
    $random = rand(1000, 9999);
    $patient_id = "$year/$last4ic/$random";

    // Display card
    echo "<div class='card'>";
    echo "<h2>Treatment Appointment Card</h2>";
    echo "<p><strong>Patient ID:</strong> $patient_id</p>";
    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>IC Number:</strong> $ic</p>";
    echo "<p><strong>Phone Number:</strong> $phone</p>";
    echo "<p><strong>Blood Type:</strong> $blood_type</p>";
    echo "</div>";
} ?>

</body>
</html>
