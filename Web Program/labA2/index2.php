<?php
function getGenderFromIC($ic)
{
    $lastDigit = substr($ic, -1);
    if (!is_numeric($lastDigit)) {
        return "Unknown";
    }
    return $lastDigit % 2 == 0 ? "Female" : "Male";
}

function getAgeFromIC($yearBirth)
{
    $currentYear = date("Y");
    return $currentYear - $yearBirth;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $yearBirth = $_POST["yearBirth"] ?? "";
    $ic = $_POST["ic"] ?? "";

    $errors = "";

    if (
        empty($yearBirth) ||
        !is_numeric($yearBirth) ||
        strlen($yearBirth) != 4 ||
        $yearBirth > date("Y")
    ) {
        $errors .= "<p style='color: red'>Please enter  valid year </p>";
    }
    if (empty($ic) || !is_numeric($ic) || strlen($ic) != 12) {
        $errors .=
            "<p style='color: red'>Please enter a valid 12-digit IC number </p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello World</title>
</head>
<body>
    <?php if (!empty($errors)) {
        echo $errors;
    } ?>
    <h1>Enter Year of Birth and IC Number</h1>
    <form action="" method="post">
        <label>Enter Year of Birth:</label><br>
        <input type="text" name="yearBirth" id="yearBirth"><br><br>
        <label>Enter IC Number (12 digits):</label><br>
        <input type="text" name="ic" id="ic"><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
<?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) {
    $gender = getGenderFromIC($ic);
    $age = getAgeFromIC($yearBirth);
    echo "<h3 style='color: green'>Form submit success</h3>";
    echo "<p><b>Year of birth:</b> " . $yearBirth . "</p>";
    echo "<p><b>IC Number:</b> " . $ic . "</p>";
    echo "<p><b>Gender:</b> " . $gender . "</p>";
    echo "<p><b>Age:</b> " . $age . "</p>";
} ?>
</html>
