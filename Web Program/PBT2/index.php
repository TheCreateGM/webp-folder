<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Honda Club - Malaysia Family Camping Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🏕️ Terengganu Honda Club</h1>
            <h2>Malaysia Family Camping Program - Merdeka Month</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </header>

        <nav>
            <a href="index.php" class="active">Register</a>
            <a href="view_participants.php">View Participants</a>
        </nav>

        <div class="form-container">
            <h3>Participant Registration Form</h3>
            <form action="process_registration.php" method="POST" enctype="multipart/form-data" id="registrationForm">
                
                <!-- Full Name -->
                <div class="form-group">
                    <label for="fullname">Full Name: <span class="required">*</span></label>
                    <input type="text" id="fullname" name="fullname" required>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email Address: <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required>
                </div>

                <!-- Phone Number -->
                <div class="form-group">
                    <label for="phone">Phone Number: <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone" pattern="[0-9]{10,11}" required>
                    <small>Format: 10-11 digits</small>
                </div>

                <!-- Number of Family Members -->
                <div class="form-group">
                    <label for="family_members">Number of Family Members: <span class="required">*</span></label>
                    <input type="number" id="family_members" name="family_members" min="1" max="10" required>
                </div>

                <!-- Camping Date -->
                <div class="form-group">
                    <label for="camping_date">Preferred Camping Date: <span class="required">*</span></label>
                    <input type="date" id="camping_date" name="camping_date" required>
                </div>

                <!-- Participant Photo -->
                <div class="form-group">
                    <label for="photo">Participant Photo: <span class="required">*</span></label>
                    <input type="file" id="photo" name="photo" accept="image/*" required>
                    <small>Accepted formats: JPG, PNG, GIF (Max 5MB)</small>
                </div>

                <button type="submit" class="submit-btn">Register Now</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
