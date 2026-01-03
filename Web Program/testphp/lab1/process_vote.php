<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Voting Result</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .result { border: 1px solid #ccc; padding: 20px; max-width: 400px; }
        .eligible { background-color: #eaf7ec; border-left: 5px solid #28a745; }
        .ineligible { background-color: #fbebee; border-left: 5px solid #dc3545; }
    </style>
</head>
<body>

    <h1>Voting Eligibility Result</h1>

    <?php // Check if the 'age' value was sent from the form
    if (isset($_POST["age"]) && is_numeric($_POST["age"])) {
        $age = (int) $_POST["age"]; // Get the age from the POST data

        // Check the voting condition
        if ($age >= 18) {
            echo "<div class='result eligible'>";
            echo "<p>Congratulations! At age $age, you are <b>eligible</b> to vote.</p>";
            echo "</div>";
        } else {
            echo "<div class='result ineligible'>";
            echo "<p>Sorry. At age $age, you are <b>not yet eligible</b> to vote.</p>";
            echo "</div>";
        }
    } else {
        // Handle case where data is missing or invalid
        echo "<div class='result ineligible'>";
        echo "<p>Error: Invalid age submitted. Please go back and try again.</p>";
        echo "</div>";
    } ?>

    <p><a href="vote_form.php">Go back to the form</a></p>

</body>
</html>
