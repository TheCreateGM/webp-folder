<?php
// Start with empty values
$name = "";
$ic = "";
$department = "";
$age = "";
$errors = "";

// Check if form was submitted
if ($_POST) {
    // Get the form data
    $name = $_POST["name"];
    $ic = $_POST["ic"];
    $department = $_POST["department"];

    // Simple validation
    if (empty($name)) {
        $errors = "Please enter your name";
    } elseif (empty($ic)) {
        $errors = "Please enter your IC number";
    } elseif (strlen($ic) != 12) {
        $errors = "IC number must be exactly 12 digits";
    } elseif (empty($department)) {
        $errors = "Please select a department";
    } else {
        // Calculate age from IC number
        $year = substr($ic, 0, 2);

        // If year is 00-30, it's 2000s, otherwise 1900s
        if ($year <= 30) {
            $fullYear = 2000 + $year;
        } else {
            $fullYear = 1900 + $year;
        }

        $currentYear = date("Y");
        $age = $currentYear - $fullYear;

        // Check if user is old enough
        if ($age < 18) {
            $errors = "You must be 18 years or older";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile Display System</title>
</head>
<body>
    <div class="container">
        <h2>User Profile Display System</h2>

        <?php if ($errors): ?>
            <div style="color: red; margin: 10px 0;">
                <strong>Error:</strong> <?php echo $errors; ?>
            </div>
        <?php endif; ?>

        <?php if (!$errors && $_POST): ?>
            <div style="background: #f0f0f0; padding: 20px; border-radius: 5px;">
                <h3>User Profile</h3>
                <p><strong>Name:</strong> <?php echo $name; ?></p>
                <p><strong>IC Number:</strong> <?php echo $ic; ?></p>
                <p><strong>Department:</strong> <?php echo $department; ?></p>
                <p><strong>Age:</strong> <?php echo $age; ?> years old</p>
                <a href="">Create New Profile</a>
            </div>
        <?php else: ?>
            <form method="POST" action="">
                <div style="margin: 10px 0;">
                    <label>Full Name:</label><br>
                    <input type="text" name="name" value="<?php echo $name; ?>" style="width: 300px; padding: 5px;">
                </div>

                <div style="margin: 10px 0;">
                    <label>IC Number (12 digits):</label><br>
                    <input type="text" name="ic" value="<?php echo $ic; ?>" maxlength="12" style="width: 300px; padding: 5px;">
                </div>

                <div style="margin: 10px 0;">
                    <label>Department:</label><br>
                    <input type="radio" name="department" value="Human Resources" <?php if (
                        $department == "Human Resources"
                    ) {
                        echo "checked";
                    } ?>> Human Resources<br>
                    <input type="radio" name="department" value="Information Technology" <?php if (
                        $department == "Information Technology"
                    ) {
                        echo "checked";
                    } ?>> Information Technology<br>
                    <input type="radio" name="department" value="Finance" <?php if (
                        $department == "Finance"
                    ) {
                        echo "checked";
                    } ?>> Finance<br>
                    <input type="radio" name="department" value="Marketing" <?php if (
                        $department == "Marketing"
                    ) {
                        echo "checked";
                    } ?>> Marketing<br>
                    <input type="radio" name="department" value="Operations" <?php if (
                        $department == "Operations"
                    ) {
                        echo "checked";
                    } ?>> Operations<br>
                </div>

                <button type="submit" style="padding: 10px 20px; background: #007cba; color: white; border: none; border-radius: 3px;">Create Profile</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
