<?php
session_start();
$errors = [];
$name = $email = $job = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Data Retrieval and Basic Validation
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $job = trim($_POST['job_position'] ?? '');

    if (empty($name) || empty($email) || empty($job) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please fill in all fields correctly.";
    }

    // ID Generation (Control Structure: switch)
    if (empty($errors)) {
        $job_letter = '';
        switch ($job) {
            case 'Web Developer': $job_letter = 'W'; break;
            case 'Mobile Developer': $job_letter = 'M'; break;
            case 'System Developer': $job_letter = 'S'; break;
            default: $job_letter = 'X'; break;
        }

        $app_id = date("Ym") . "/" . $job_letter . "/" . str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        $app_id = strtoupper($app_id);
        
        // Session
        $_SESSION['success_applicant'] = ['name' => htmlspecialchars($name), 'id' => $app_id];
        
        header("Location: " . $_SERVER['PHP_SELF'] . "?s=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head><title>Job Application</title></head>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
    }
    h2 {
        color: #333;
    }
    form {
        margin-top: 20px;
    }
    input, select {
        padding: 8px;
        margin: 5px 0 15px 0;
        width: 300px;
    }
    button {
        padding: 10px 15px;
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
    }
    button:hover {
        background-color: #45a049;
    }
</style>
<body>

    <h2>Job Application Registration</h2>

    <?php if (isset($_GET['s']) && $_GET['s'] == '1' && isset($_SESSION['success_applicant'])): ?>
        <?php $applicant = $_SESSION['success_applicant']; ?>
        <p style="color: green;">
            Registration **SUCCESSFUL**! Welcome, **<?php echo $applicant['name']; ?>**. 
            Your Application ID is: <strong><?php echo htmlspecialchars($applicant['id']); ?></strong>
        </p>
    <?php else: ?>
        
        <?php if (!empty($errors)): ?>
            <p style="color: red;">Error: <?php echo $errors[0]; ?></p>
        <?php endif; ?>

        <form method="POST">
            Name: <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required><br><br>
            Email: <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>
            Position: 
            <select name="job_position" required>
                <option value="">Select</option>
                <option value="Web Developer" <?php if ($job == 'Web Developer') echo 'selected'; ?>>Web Developer</option>
                <option value="Mobile Developer" <?php if ($job == 'Mobile Developer') echo 'selected'; ?>>Mobile Developer</option>
                <option value="System Developer" <?php if ($job == 'System Developer') echo 'selected'; ?>>System Developer</option>
            </select><br><br>
            <button type="submit">Submit</button>
        </form>

    <?php endif; ?>

</body>
</html>