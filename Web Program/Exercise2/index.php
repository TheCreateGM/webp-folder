<?php
$activities = ["reading", "writing", "running", "cooking"];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST["name"] ?? '';
    $age = $_POST["age"] ?? '';
    $selected_activities = $_POST["activities"] ?? [];

    $errors = "";

    if (empty($name) || !is_string($name) || strlen($name) != 20) {
        $errors .= "<p style='color: red'>Please enter valid name</p>";
    }
    if (empty($age) || !is_numeric($age) || strlen($age) != 3) {
        $errors .= "<p style='color: red'>Please enter valid age</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise 2</title>
</head>
<body>
    <?php
    if (!empty($errors)) {
        echo $errors;
    }
    foreach ($activities as $a) {
        echo "<input type='checkbox' id='' name='activities[]' value='$a'";
        echo "<label for='$a'>$activities></label><br>";
    }
    ?>
    <h1>Forum Example - Checkbox</h1>
    <hr>
    <form action="" method="post">
        <input type="text" name="name" id="name" placeholder="Name" required><br><br>
        <input type="number" name="age" id="age" placeholder="Age" required><br><br>
        <label>Activities you're interested in:</label><br>
        <input type="checkbox" name="acivities" id="reading" value="reading">Reading<br>
        <input type="checkbox" name="acivities" id="writing" value="writing">Writing<br>
        <input type="checkbox" name="acivities" id="running" value="running">Running<br>
        <input type="checkbox" name="acivities" id="cooking" value="cooking">Cooking<br><br>
        <input type="submit" value="Submit">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($errors)) {
        echo "<h3 style='color: green'>Form submit success</h3>";
        echo "<p><b>Name:</b> " . $name . "</p>";
        echo "<p><b>Age:</b> " . $age . "</p>";
        echo "<p><b>Activities:</b> " . implode(",", $selected_activities) . "</p>";
    }
    ?>
</body>
</html>