<style>
    .error {
        color: red;
    }
</style>
<h2>Login</h2>
<form action="login.php" method="post">
    <label for="username">Username:</label><br>
    <input type="text" id="username" name="username" required><br>
    <label for="password">Password:</label><br>
    <input type="password" id="password" name="password" required><br>
    <br>
    <button type="submit">Login</button>
</form>
<?php if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $user = "adamgay";
    $pass = "123456";

    $error = "";
    if ($username == "") {
        $error .= "Username is required.<br>";
    }
    if ($password == "") {
        $error .= "Password is required.<br>";
    }
    echo "<p class = 'error'>";
    if ($error != "") {
        echo $error;
    }
    echo "</p>";

    // Perform login validation here
    if ($username === $user && $password === $pass) {
        echo "Welcome, $username!";
        echo "<p>Login successful!</p>";
        // header("location:main.php");
    } else {
        echo "<p>Invalid username or password.</p>";
    }
}
?>
