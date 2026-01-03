<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h2>Student Feedback Form</h2>
        <form action="process.php" method="post">
            <label for="name">Full name:</label><br>
            <input type="text" name="name" id="name"><br>
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email"><br>
            <label for="course">Cource:</label><br>
            <select name="course" id="course">
                <option value="">-- Option --</option>
                <option value="wp">Web Programming</option>
                <option value="db">Database</option>
                <option value="net">Network</option>
            </select><br>
            <label>Rating:</label><br>
            1<input type="radio" name="rate" id="rate1" value=1>
            2<input type="radio" name="rate" id="rate2" value=2>
            3<input type="radio" name="rate" id="rate3" value=3>
            4<input type="radio" name="rate" id="rate4" value=4>
            5<input type="radio" name="rate" id="rate5" value=5>
            <br>
            <label for="comment">Comments:</label><br>
            <textarea name="comment" id="comment" rows="4"></textarea>
            <br>
            <input type="submit" value="Submit Feedback">
            <footer>
                <p>Today's Date: <?php echo date("Y-m-d"); ?></p>
            </footer>
        </form>
    </div>
</body>
</html>