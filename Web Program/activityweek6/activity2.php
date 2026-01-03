<?php
$positions = [
    "Software Engineer",
    "Data Analyst",
    "UI/UX Designer",
    "HR Executive",
];

// Simple validation and processing
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["applicant_name"]);
    $position = $_POST["position"];

    // Basic validation
    $errors = [];
    if (empty($name)) {
        $errors[] = "Full Name is required.";
    }
    if (empty($position) || !in_array($position, $positions)) {
        $errors[] = "Please select a valid position.";
    }

    // If no errors, process the application
    if (empty($errors)) {
        echo "<p>Thank you, <strong>" .
            htmlspecialchars($name) .
            "</strong>, for applying for the <strong>" .
            htmlspecialchars($position) .
            "</strong> position.</p>";
    } else {
        // Display errors
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}
?>
<form method="post" action="">
    <label for="applicant_name">Full Name:</label><br>
    <input type="text" id="applicant_name" name="applicant_name" required><br><br>

    <!-- Job Position Dropdown -->
    <label for="position">Apply for position:</label><br>
    <select id="position" name="position" required>
        <?php foreach ($positions as $pos) {
            echo "<option value='$pos'>$pos</option>";
        } ?>
    </select><br><br>
    <button type="submit">Submit Application</button>
</form>
