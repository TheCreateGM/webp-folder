<?php
$username = "";
$ic = "";
$selDepartment = "";
$department = ["DDT1", "DDT2", "DDT3", "DDT4", "DDT5"];
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $ic = $_POST["ic"] ?? "";
    $selDepartment = $_POST["department"] ?? "";

    if (empty($username)) {
        $error .= "<p style='color: red'>Enter username</p>";
    }
    if (empty($ic)) {
        $error .= "<p style='color: red'>Enter IC</p>";
    }
    if (!empty($ic) && !is_numeric($ic)) {
        $error .= "<p style='color: red'>IC must be numeric</p>";
    }
    if (!empty($ic) && !is_numeric($ic) && strlen($ic) != 12) {
        $error .=
            "<p style='color: red'>IC number must be exactly 12 digits</p>";
    }
    if (empty($selDepartment) || !in_array($selDepartment, $department)) {
        $error .= "<p style='color: red'>Invalid department selected</p>";
    }
}
function getAge($ic)
{
    $year = substr($ic, 0, 2);
    // calculate age
    if ($year <= 30) {
        $fullYear = 2000 + $year;
    } else {
        $fullYear = 1900 + $year;
    }
    $currentYear = date("Y");
    $age = $currentYear - $fullYear;
    // validate age
    if ($age < 18) {
        $errors = "Must be 18 years old";
    }
    return $age;
}
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile Display</title>
    <!-- CSS -->
    <style>
        body {
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h3 {
            color: #1d2129;
        }
        hr {
            border: 0;
            border-top: 1px solid #ddd;
            width: 100%;
            max-width: 340px;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 300px;
            box-sizing: border-box;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }
        input[type="radio"] {
            margin-right: 5px;
        }
        label {
            display: inline-block;
            margin-bottom: 10px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #1877f2;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover {
            background-color: #166fe5;
        }
        p:not(:empty) {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            width: 100%;
            max-width: 310px;
            box-sizing: border-box;
            text-align: left;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <?php if (!empty($error)) {
        echo $error;
    } ?>
    <h3>User Profile Display</h3>
    <hr>
    <form action="" method="post">
        <input type="text" name="username" id="username" placeholder="Username" value="<?php echo htmlspecialchars(
            $username,
        ); ?>"><br>
        <input type="text" name="ic" id="ic" placeholder="IC" maxlength="12" value="<?php echo htmlspecialchars(
            $ic,
        ); ?>"><br><br>
        <?php foreach ($department as $sec) {
            $checked = $selDepartment == $sec ? "checked" : "";
            echo "<input type='radio' id='$sec' name='department' value='$sec' $checked><label for='$sec'>$sec</label><br>";
        } ?><br>
        <button type="submit">Update</button>
    </form>
    <p><?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error)) {
        echo "<h3><b>Output</b></h3>";
        echo "Username: " . $username . "<br>";
        echo "IC: " . $ic . "<br>";
        echo "Department: " . $selDepartment . "<br>";
        $yearAge = getAge($ic);
        echo "Age: " . $yearAge . "<br>";
    } ?></p>
</body>
</html>
