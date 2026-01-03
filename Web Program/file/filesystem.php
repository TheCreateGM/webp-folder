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
        $lname = $_POST['lname'] . "\r\n";
        $myfile = fopen('newfile.txt', 'a') or die('Unable to open file');
        fwrite($myfile, $fname);
        fwrite($myfile, $lname);
        fclose($myfile);
    }
    ?>
    <h2>HTML Forms</h2>
    <form action="" method="post">
        <label for="">First name:</label><br>
        <input type="text" name="fname" id="fname"><br>
        <label for="">Last name:</label><br>
        <input type="text" name="lname" id="lname"><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>