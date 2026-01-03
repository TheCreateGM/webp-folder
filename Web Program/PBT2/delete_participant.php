<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Get participant ID from URL
$participant_id = $_GET['id'] ?? '';

if (empty($participant_id)) {
    die("Invalid participant ID!");
}

// Read all participants
$data_file = 'participants.txt';
if (!file_exists($data_file)) {
    die("No participants found!");
}

$lines = file($data_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$updated_lines = [];
$photo_to_delete = '';

// Find and remove the participant
foreach ($lines as $line) {
    $parts = explode('|', $line);
    if ($parts[0] === $participant_id) {
        // Store photo filename for deletion
        $photo_to_delete = $parts[6] ?? '';
    } else {
        // Keep other participants
        $updated_lines[] = $line;
    }
}

// Delete photo file if exists
if (!empty($photo_to_delete) && file_exists('uploads/' . $photo_to_delete)) {
    unlink('uploads/' . $photo_to_delete);
}

// Save updated data
file_put_contents($data_file, implode(PHP_EOL, $updated_lines) . PHP_EOL);

$_SESSION['success_message'] = "Participant deleted successfully!";
header('Location: view_participants.php');
exit();
?>
