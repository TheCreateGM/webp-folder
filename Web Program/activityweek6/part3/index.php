<?php
$cookie_name = "user";
$cookie_value = "John Doe";

// 1 day
setcookie($cookie_name, $cookie_value, time() + 86400 * 30, "/");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cookie Example</title>
</head>
<body>
<?php if (isset($_COOKIE[$cookie_name])) {
    echo "Cookie named '" . $cookie_name . "' is not set!";
} else {
    echo "Cookie named '" . $cookie_name . "' is set!" . "<br>";
    echo "The value is: " . $_COOKIE[$cookie_name];
} ?>
</body>
</html>
