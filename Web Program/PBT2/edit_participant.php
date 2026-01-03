<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Function to get participant by ID
function getParticipantById($id) {
    $data_file = 'participants.txt';
    if (file_exists($data_file)) {
        $lines = file($data_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $parts = explode('|', $line);
            if (count($parts) === 8 && $parts[0] === $id) {
                return [
                    'id' => $parts[0],
                    'fullname' => $parts[1],
                    'email' => $parts[2],
                    'phone' => $parts[3],
                    'family_members' => $parts[4],
                    'camping_date' => $parts[5],
                    'photo' => $parts[6],
                    'registered_at' => $parts[7]
                ];
            }
        }
    }
    return null;
}

// Get participant ID from URL
$participant_id = $_GET['id'] ?? '';
$participant = getParticipantById($participant_id);

if (!$participant) {
    die("Participant not found!");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $family_members = intval($_POST['family_members'] ?? 0);
    $camping_date = trim($_POST['camping_date'] ?? '');
    
    // Handle photo update
    $photo_name = $participant['photo'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        $file_tmp = $_FILES['photo']['tmp_name'];
        $file_name = $_FILES['photo']['name'];
        $file_size = $_FILES['photo']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($file_ext, $allowed_extensions) && $file_size <= 5 * 1024 * 1024) {
            // Delete old photo
            if (file_exists($upload_dir . $participant['photo'])) {
                unlink($upload_dir . $participant['photo']);
            }
            
            // Upload new photo
            $photo_name = uniqid() . '_' . time() . '.' . $file_ext;
            move_uploaded_file($file_tmp, $upload_dir . $photo_name);
        }
    }
    
    // Update participant data
    $data_file = 'participants.txt';
    $lines = file($data_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $updated_lines = [];
    
    foreach ($lines as $line) {
        $parts = explode('|', $line);
        if ($parts[0] === $participant_id) {
            // Update this participant
            $updated_data = [
                $participant_id,
                $fullname,
                $email,
                $phone,
                $family_members,
                $camping_date,
                $photo_name,
                $participant['registered_at']
            ];
            $updated_lines[] = implode('|', $updated_data);
        } else {
            $updated_lines[] = $line;
        }
    }
    
    // Save updated data
    file_put_contents($data_file, implode(PHP_EOL, $updated_lines) . PHP_EOL);
    
    $_SESSION['success_message'] = "Participant updated successfully!";
    header('Location: view_participants.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Participant - Honda Club</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🏕️ Terengganu Honda Club</h1>
            <h2>Edit Participant</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </header>

        <nav>
            <a href="index.php">Register</a>
            <a href="view_participants.php">View Participants</a>
        </nav>

        <div class="form-container">
            <h3>Edit Participant Information</h3>
            <form action="edit_participant.php?id=<?php echo urlencode($participant_id); ?>" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="fullname">Full Name: <span class="required">*</span></label>
                    <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($participant['fullname']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address: <span class="required">*</span></label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($participant['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number: <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($participant['phone']); ?>" pattern="[0-9]{10,11}" required>
                </div>

                <div class="form-group">
                    <label for="family_members">Number of Family Members: <span class="required">*</span></label>
                    <input type="number" id="family_members" name="family_members" value="<?php echo htmlspecialchars($participant['family_members']); ?>" min="1" max="10" required>
                </div>

                <div class="form-group">
                    <label for="camping_date">Preferred Camping Date: <span class="required">*</span></label>
                    <input type="date" id="camping_date" name="camping_date" value="<?php echo htmlspecialchars($participant['camping_date']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Current Photo:</label>
                    <?php if (file_exists('uploads/' . $participant['photo'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($participant['photo']); ?>" alt="Current Photo" style="max-width: 200px; display: block; margin: 10px 0;">
                    <?php endif; ?>
                    <label for="photo">Update Photo (optional):</label>
                    <input type="file" id="photo" name="photo" accept="image/*">
                    <small>Leave empty to keep current photo</small>
                </div>

                <div class="button-group">
                    <button type="submit" class="submit-btn">Update Participant</button>
                    <a href="view_participants.php" class="cancel-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
