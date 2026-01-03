<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Create necessary directories if they don't exist
$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Initialize response
$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $family_members = intval($_POST['family_members'] ?? 0);
    $camping_date = trim($_POST['camping_date'] ?? '');
    
    // Validate required fields
    if (empty($fullname) || empty($email) || empty($phone) || empty($camping_date)) {
        die("Error: All fields are required!");
    }
    
    // Handle file upload
    $photo_name = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['photo']['tmp_name'];
        $file_name = $_FILES['photo']['name'];
        $file_size = $_FILES['photo']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Validate file type
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_ext, $allowed_extensions)) {
            die("Error: Only JPG, PNG, and GIF files are allowed!");
        }
        
        // Validate file size (5MB max)
        if ($file_size > 5 * 1024 * 1024) {
            die("Error: File size must be less than 5MB!");
        }
        
        // Generate unique filename
        $photo_name = uniqid() . '_' . time() . '.' . $file_ext;
        $photo_path = $upload_dir . $photo_name;
        
        // Move uploaded file
        if (!move_uploaded_file($file_tmp, $photo_path)) {
            die("Error: Failed to upload photo!");
        }
    } else {
        die("Error: Photo is required!");
    }
    
    // Generate unique ID for participant
    $participant_id = uniqid('CAMP_');
    
    // Prepare data to save
    $data = [
        'id' => $participant_id,
        'fullname' => $fullname,
        'email' => $email,
        'phone' => $phone,
        'family_members' => $family_members,
        'camping_date' => $camping_date,
        'photo' => $photo_name,
        'registered_at' => date('Y-m-d H:i:s')
    ];
    
    // Save to text file
    $data_file = 'participants.txt';
    $data_line = implode('|', $data) . PHP_EOL;
    
    if (file_put_contents($data_file, $data_line, FILE_APPEND | LOCK_EX)) {
        $_SESSION['success_message'] = "Registration successful! Participant ID: " . $participant_id;
        header('Location: view_participants.php');
        exit();
    } else {
        die("Error: Failed to save registration data!");
    }
} else {
    header('Location: index.php');
    exit();
}
?>
