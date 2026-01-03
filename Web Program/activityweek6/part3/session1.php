<?php
session_start();

// handle form submission
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $institution = "PSMZA";

    // validate credentials
    if (empty($name) || empty($institution)) {
        $error = "Invalid username or password.";
    }
    if (empty($error)) {
        $_SESSION["username"] = $name;
        echo $_SESSION["username"] . "<br>";
        echo $institution . "<br>";
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Session Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .error {
            color: red;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"] {
            width: 200px;
            padding: 5px;
            margin-bottom: 10px;
        }
        input[type="submit"] {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>Login</h1>
    <?php if (!empty($error)): ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="post">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
        <br>
        <label for="institution">Institution:</label>
        <input type="text" id="institution" name="institution" required>
        <br>
        <input type="submit" value="Login">
    </form>
</body>
</html>
