<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // 1. Collect inputs
        $fullname = $_POST['fullname'];
        // get posted value
        // revents the warning when none
        $gender = $_POST['gender'] ?? '';
        $country = $_POST['country'] ?? '';
        // initialize variable error
        $errors = "";
        // full name: required
        if ($fullname == '') {
            $errors .= 'Full name is required <br>';
        }
        // gender: required
        if ($gender == '') {
            $errors .= 'Please select a gender <br>';
        }
        // country: required
        if ($country == '') {
            $errors .= 'Please select a country <br>';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sample Form</title>
</head>
<body>
    <?php
        if (!empty($errors)) {
            echo "<p style='color: red'> $errors</p>";
        }
    ?>
    <h2>User Information Form</h2>
    <form method="post" action="">
        <label for="fullname">Full Name:</label>
        <input type="text" name="fullname" id="fullname"><br><br>
        <!-- Radio Buttons -->
        <label>Gender:</label><br>
        <input type="radio" name="gender" id="gender" value="Male">Male<br>
        <input type="radio" name="gender" id="gender" value="Female">Female<br>
        <!-- Dropdown List -->
        <label for="country">Select Country:</label>
        <select name="country" id="country">
            <option value="">--Select--</option>
            <option value="malaysia">Malaysia</option>
            <option value="singapore">Singapore</option>
            <option value="indonesia">Indonesia</option>
            <option value="thailand">Thailand</option>
        </select><br><br>
        <!-- Submit Button -->
        <input type="submit" value="Submit">
    </form>
    <?php
        // Show success
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($errors)) {
            echo "<h3 style='color: green'>Form submit success</h3>";
            echo "<p><b>Full Name:</b> " . $fullname . "</p>";
            echo "<p><b>Gender:</b> " . $gender . "</p>";
            echo "<p><b>Country:</b> " . $country . "</p>";
        }
    ?>
</body>
</html>