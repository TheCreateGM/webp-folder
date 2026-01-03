<?php
// global input
$activities = ["Tree planting", "Community clean-up", "Recycling", "Water conservation", "Energy saving", "Wildlife conservation", "Environmental awareness campaigns"];
$name = "";
$email = "";
$age = "";
$gender = "";
$selected_activities = [];
$comment = "";
$errors = "";

// Simple validation function
function validate_input($name, $email, $age, $gender)
{
    $errors = "";

    if (empty($name) || !is_string($name) || strlen($name) < 1) {
        $errors .=
            "<p style='color: red; text-align: center;'>Please enter a valid name</p>";
    }
    if (empty($email) || strlen($email) < 1) {
        $errors .=
            "<p style='color: red; text-align: center;'>Please enter a valid email</p>";
    }
    if (empty($age) || !is_numeric($age) || $age < 0) {
        $errors .=
            "<p style='color: red; text-align: center;'>Please enter a valid age</p>";
    }
    if ($gender == '') {
        $errors .= "<p style='color: red; text-align: center;'>Please select a gender</p>";
    }
    return $errors;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $age = $_POST["age"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $selected_activities = $_POST["activities"] ?? [];
    $comment = $_POST["comment"] ?? "";

    $errors = validate_input($name, $email, $age, $gender);
}
?>

<!-- HTML code -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CSS code -->
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        h1, h2, h3 {
            text-align: center;
            margin-top: 20px;
            color: #222;
        }
        form {
            max-width: 400px;
            margin: 30px auto;
            padding: 24px 32px 28px 32px;
        }
        input[type="text"], input[type="email"], input[type="number"], textarea {
            width: 94%;
            padding: 12px 14px;
            margin: 10px 0 16px 0;
            border: 1px solid #cccccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1em;
            background: #ffffff;
            transition: border 0.2s;
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="number"]:focus, textarea:focus {
            border: 1px solid #4fc3f7;
            outline: none;
        }
        input[type="radio"], input[type="checkbox"] {
            accent-color: #4fc3f7;
            margin-right: 7px;
            transform: scale(1.2);
            vertical-align: middle;
        }
        label {
            margin-right: 14px;
            font-size: 1em;
            color: #333;
            vertical-align: middle;
        }
        textarea {
            resize: vertical;
            min-height: 60px;
            max-height: 180px;
        }
        .submit-container {
            text-align: right;
        }
        input[type="submit"] {
            background: #4fc3f7;
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            margin-top: 14px;
            transition: background 0.2s;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        input[type="submit"]:hover {
            background: #0288d1;
        }
        ::placeholder {
            color: #b0b0b0;
            opacity: 1;
        }
    </style>
    <title>Lab Task 1</title>
</head>
<body>
    <h1>Activity application Form</h1>
    <h2>Kelab Alam Sekitar members in SK Batu 7</h2>
    <?php if (!empty($errors)) {
        echo $errors;
    } ?>
    <form action="" method="post">
        <input type="text" class="name" name="name" id="name" placeholder="Name"><br>
        <input type="email" class="email" name="email" id="email" placeholder="Email"><br>
        <input type="number" class="age" name="age" id="age" placeholder="Age"><br>
        <input type="radio" name="gender" id="gender" value="male"><label for="male">Male</label>
        <input type="radio" name="gender" id="gender" value="female"><label for="female">Female</label><br><br>
        <label>Activities:</label><br>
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
        <textarea name="comment" id="comment" cols="30" rows="5" placeholder="Comments"></textarea>
        <br>
        <div class="submit-container">
            <input type="submit" value="Submit">
        </div>
    </form>
    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) {
        echo "<h3 style='color: green'>Form submit success</h3>";
        echo "<p style='text-align: center;'><b>Name:</b> {$name}</p>";
        echo "<p style='text-align: center;'><b>Email:</b> {$email}</p>";
        echo "<p style='text-align: center;'><b>Age:</b> {$age}</p>";
        echo "<p style='text-align: center;'><b>Gender:</b> {$gender}</p>";
        echo "<p style='text-align: center;'><b>Activities:</b> " .
            htmlspecialchars(implode(", ", $selected_activities)) .
            "</p>";
        echo "<p style='text-align: center;'><b>Comment:</b> {$comment}</p>";
    } ?>
</body>
</html>
