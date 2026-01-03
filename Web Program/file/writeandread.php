<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $fname = $_POST['fname'] . "\t";
        $lname = $_POST['lname'] . "\t";
        $email = $_POST['email'] . "\r\n";
        $myfile = fopen('newfile3.txt', 'a') or die('Unable to open file');
        fwrite($myfile, $fname);
        fwrite($myfile, $lname);
        fwrite($myfile, $email);
        fclose($myfile);
    }
    ?>
    <h2>HTML Forms</h2>
    <form action="" method="post">
        <label for="fname">First Name: </label><br>
        <input type="text" name="fname" id="fname"><br>
        <label for="lname">Last Name: </label><br>
        <input type="text" name="lname" id="lname"><br>
        <label for="email">Email: </label><br>
        <input type="email" name="email" id="email"><br>
        <input type="submit" value="Submit">
    </form>
    <?php
    if (file_exists('newfile3.txt')) {
        echo "<h3>Submitted Entries:</h3>";
        $file_handle = fopen('newfile3.txt', 'r');
        while (!feof($file_handle)) {
            $line = fgets($file_handle);
            $parts = explode("\t", trim($line));
            if (count($parts) >= 3) {
                echo 'First Name: ' . htmlspecialchars($parts[0]) . ', Last Name: ' . htmlspecialchars($parts[1]) . ', Email: ' . htmlspecialchars($parts[2]) . "<br>\n";
            }
        }
        fclose($file_handle);
    }
    ?>
</body>
</html>