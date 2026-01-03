<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Function to read all participants
function getParticipants() {
    $data_file = 'participants.txt';
    $participants = [];
    
    if (file_exists($data_file)) {
        $lines = file($data_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $parts = explode('|', $line);
            if (count($parts) === 8) {
                $participants[] = [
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
    
    return $participants;
}

$participants = getParticipants();
$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Participants - Honda Club</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🏕️ Terengganu Honda Club</h1>
            <h2>Registered Participants</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </header>

        <nav>
            <a href="index.php">Register</a>
            <a href="view_participants.php" class="active">View Participants</a>
        </nav>

        <?php if ($success_message): ?>
            <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <div class="participants-container">
            <h3>Total Participants: <?php echo count($participants); ?></h3>
            
            <?php if (empty($participants)): ?>
                <p class="no-data">No participants registered yet.</p>
            <?php else: ?>
                <div class="participants-grid">
                    <?php foreach ($participants as $participant): ?>
                        <div class="participant-card">
                            <div class="participant-photo">
                                <?php if (file_exists('uploads/' . $participant['photo'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($participant['photo']); ?>" 
                                         alt="<?php echo htmlspecialchars($participant['fullname']); ?>">
                                <?php else: ?>
                                    <div class="no-photo">No Photo</div>
                                <?php endif; ?>
                            </div>
                            <div class="participant-info">
                                <h4><?php echo htmlspecialchars($participant['fullname']); ?></h4>
                                <p><strong>ID:</strong> <?php echo htmlspecialchars($participant['id']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($participant['email']); ?></p>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($participant['phone']); ?></p>
                                <p><strong>Family Members:</strong> <?php echo htmlspecialchars($participant['family_members']); ?></p>
                                <p><strong>Camping Date:</strong> <?php echo htmlspecialchars($participant['camping_date']); ?></p>
                                <p><strong>Registered:</strong> <?php echo htmlspecialchars($participant['registered_at']); ?></p>
                                <div class="action-buttons">
                                    <a href="edit_participant.php?id=<?php echo urlencode($participant['id']); ?>" class="btn-edit">Edit</a>
                                    <a href="delete_participant.php?id=<?php echo urlencode($participant['id']); ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Are you sure you want to delete this participant?');">Delete</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
