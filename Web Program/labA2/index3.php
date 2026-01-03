<?php
function getGenderFromIC($ic)
{
    $lastDigit = substr($ic, -1);
    if (!is_numeric($lastDigit)) {
        return "Unknown";
    }
    return $lastDigit % 2 == 0 ? "Female" : "Male";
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
    if ($ic == "") {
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
    <!-- Google Fonts for modern look -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .container {
            max-width: 400px;
            margin: 60px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            padding: 36px 32px 28px 32px;
        }
        h1 {
            text-align: center;
            color: #22223b;
            font-weight: 700;
            margin-bottom: 28px;
            font-size: 2rem;
            letter-spacing: 1px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        label {
            font-size: 1rem;
            color: #4a4e69;
            margin-bottom: 6px;
            font-weight: 500;
        }
        .input-group {
            display: flex;
            align-items: center;
            background: #f0f0f5;
            border-radius: 8px;
            padding: 8px 12px;
            margin-bottom: 4px;
        }
        .input-group .material-icons {
            color: #9a8c98;
            margin-right: 8px;
            font-size: 1.3em;
        }
        input[type="text"] {
            border: none;
            background: transparent;
            outline: none;
            font-size: 1rem;
            flex: 1;
            padding: 8px 0;
            color: #22223b;
        }
        input[type="submit"] {
            background: linear-gradient(90deg, #5f72bd 0%, #9a8c98 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 0;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 10px;
            box-shadow: 0 2px 8px rgba(95, 114, 189, 0.08);
        }
        input[type="submit"]:hover {
            background: linear-gradient(90deg, #9a8c98 0%, #5f72bd 100%);
        }
        .error-message p {
            margin: 0 0 8px 0;
            color: #d7263d;
            font-size: 0.98rem;
            background: #fff0f3;
            border-left: 4px solid #d7263d;
            padding: 8px 12px;
            border-radius: 4px;
        }
        .success-message {
            background: #e0ffe0;
            border-left: 4px solid #4caf50;
            color: #256029;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 1.08rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .result-details {
            margin-top: 18px;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 16px 18px;
            box-shadow: 0 1px 4px rgba(31,38,135,0.04);
        }
        .result-details p {
            margin: 8px 0;
            font-size: 1.04rem;
            color: #22223b;
        }
        @media (max-width: 500px) {
            .container {
                padding: 18px 8px 16px 8px;
            }
            h1 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!empty($errors)) { ?>
            <div class="error-message">
                <?php echo $errors; ?>
            </div>
        <?php } ?>
        <h1>
            <span class="material-icons" style="vertical-align: middle; font-size:1.3em; color:#5f72bd;">person</span>
            Enter Year of Birth and IC Number
        </h1>
        <form action="" method="post" autocomplete="off">
            <label for="yearBirth">Year of Birth</label>
            <div class="input-group">
                <span class="material-icons">calendar_today</span>
                <input type="text" name="yearBirth" id="yearBirth" maxlength="4" placeholder="e.g. 1990" value="<?php echo htmlspecialchars(
                    $_POST["yearBirth"] ?? "",
                    ENT_QUOTES,
                ); ?>">
            </div>
            <label for="ic">IC Number (12 digits)</label>
            <div class="input-group">
                <span class="material-icons">badge</span>
                <input type="text" name="ic" id="ic" maxlength="12" placeholder="e.g. 990101011234" value="<?php echo htmlspecialchars(
                    $_POST["ic"] ?? "",
                    ENT_QUOTES,
                ); ?>">
            </div>
            <input type="submit" value="Submit">
        </form>
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) {
            $gender = getGenderFromIC($ic); ?>
            <div class="success-message">
                <span class="material-icons">check_circle</span>
                Form submit success
            </div>
            <div class="result-details">
                <p><b>Year of birth:</b> <?php echo htmlspecialchars(
                    $yearBirth,
                    ENT_QUOTES,
                ); ?></p>
                <p><b>IC Number:</b> <?php echo htmlspecialchars(
                    $ic,
                    ENT_QUOTES,
                ); ?></p>
                <p><b>Gender:</b> <?php echo htmlspecialchars(
                    $gender,
                    ENT_QUOTES,
                ); ?></p>
            </div>
        <?php
        } ?>
    </div>
</body>
</html>
