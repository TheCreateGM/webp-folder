<?php
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['submit_reg'])) {
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $icNumber = $_POST['ic_number'];
    $mobileNumber = $_POST['mobile_number'];
    $gender = $_POST['gender'];
    $bloodType = $_POST['blood_type'];

    if (empty($firstName)) {
        $errors[] = "First Name is required";
    } elseif (empty($lastName)) {
        $errors[] = "Last Name is required";
    } elseif (empty($icNumber)) {
        $errors[] = "IC Number is required";
    } elseif (empty($mobileNumber)) {
        $errors[] = "Mobile Number is required";
    } elseif (empty($gender)) {
        $errors[] = "Gender is required";
    } elseif (empty($bloodType)) {
        $errors[] = "Blood Type is required";
    } else {
        // save user data
        if (saveUserData($firstName, $lastName, $icNumber, $mobileNumber, $gender, $bloodType)) {
            $success = "Registration successful!";
        } else {
            $error = "An error occurred while saving your data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Page</title>
</head>
<body>
    <h1>Green Valley Healthcare Center</h1>
    <hr>
    <h2>PATIENT INFORMATION</h2>
    <?php if (!empty($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <!-- call for form -->
    <form action="" method="post">
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" required><br>

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" required><br>

        <label for="ic_number">IC Number:</label>
        <input type="text" id="ic_number" name="ic_number" required><br>

        <label for="mobile_number">Mobile Number:</label>
        <input type="text" id="mobile_number" name="mobile_number" required><br>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="">Select</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select><br>

        <label for="blood_type">Blood Type:</label>
        <select id="blood_type" name="blood_type" required>
            <option value="">Select</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option> 
        </select><br>

        <input type="submit" value="Submit" name="submit_reg">
    </form>
</body>
<?php if (!empty($success)): ?>
    <p style="color: green;"><?php echo $success; ?></p>
<?php endif; ?>
<?php
// validation for POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_reg'])) {
    echo "<br>";
    echo "<script>alert('Form submitted successfully!');</script>";
    echo $firstName = $_POST['first_name'] . "<br>";
    echo $lastName = $_POST['last_name'] . "<br>";
    echo $icNumber = $_POST['ic_number'] . "<br>";
    echo $mobileNumber = $_POST['mobile_number'] . "<br>";
    echo $gender = $_POST['gender'] . "<br>";
    echo $bloodType = $_POST['blood_type'] . "<br>";
}
?>
</html>
