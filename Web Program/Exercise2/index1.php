<?php
$activities = ["reading", "writing", "running", "cooking"];

$name = "";
$age = "";
$selected_activities = [];
$errors = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"] ?? "";
    $age = $_POST["age"] ?? "";
    $selected_activities = $_POST["activities"] ?? [];

    $errors = "";

    if (empty($name) || !is_string($name) || strlen($name) < 1) {
        $errors .= "<p style='color: red'>Please enter a valid name</p>";
    }
    if (empty($age) || !is_numeric($age) || $age < 0) {
        $errors .= "<p style='color: red'>Please enter a valid age</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise 2</title>
</head>
<body>
    <?php if (!empty($errors)) {
        echo $errors;
    } ?>
    <h1>Forum Example - Checkbox</h1>
    <hr>
    <form action="" method="post">
        <input type="text" name="name" id="name" placeholder="Name" value="<?php echo htmlspecialchars(
            $name,
        ); ?>" required><br><br>
        <input type="number" name="age" id="age" placeholder="Age" value="<?php echo htmlspecialchars(
            $age,
        ); ?>" required><br><br>
        <label>Activities you're interested in:</label><br>
        <?php foreach ($activities as $a): ?>
            <input type="checkbox" name="activities[]" id="<?php echo $a; ?>" value="<?php echo $a; ?>" <?php if (
    in_array($a, $selected_activities)
) {
    echo "checked";
} ?>>
            <label for="<?php echo $a; ?>"><?php echo ucfirst(
    $a,
); ?></label><br>
        <?php endforeach; ?>
        <br>
        <input type="submit" value="Submit">
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) {
        echo "<h3 style='color: green'>Form submit success</h3>";
        echo "<p><b>Name:</b> {$name}</p>";
        echo "<p><b>Age:</b> {$age}</p>";
        echo "<p><b>Activities:</b> " .
            htmlspecialchars(implode(", ", $selected_activities)) .
            "</p>";
    } ?>
</body>
</html>
