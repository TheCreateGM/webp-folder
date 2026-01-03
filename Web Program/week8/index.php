<?php
$error = "";
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
// post method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = test_input($_POST["username"]);

    if (empty($user_input)) {
        $error = "Enter Username";
    }
    echo "Welcome, " . $user_input;
}
?>
<form action="" method="post">
    <div>
        <?php echo $error; ?>
    </div>
    <label for="username">Enter your name:</label>
    <input type="text" name="username" id="username">
    <button type="submit">Submit</button>
</form>
