<?php
// submit_review.php - Handle form submission and save to text file

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $review = isset($_POST['review']) ? trim($_POST['review']) : '';
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($review)) {
        header('Location: index.php?error=All fields are required');
        exit();
    }
    
    // Handle image upload
    $uploadDir = 'uploads/';
    
    // Create uploads directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $imagePath = '';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $fileType = $_FILES['image']['type'];
        
        if (in_array($fileType, $allowedTypes)) {
            $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid() . '_' . time() . '.' . $fileExtension;
            $targetPath = $uploadDir . $newFileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = $targetPath;
            } else {
                header('Location: index.php?error=Failed to upload image');
                exit();
            }
        } else {
            header('Location: index.php?error=Invalid image type. Only JPG, PNG, and GIF allowed');
            exit();
        }
    } else {
        header('Location: index.php?error=Please upload an image');
        exit();
    }
    
    // Get current date and time
    $dateTime = date('Y-m-d H:i:s');
    
    // Prepare data to save
    $reviewData = [
        'name' => $name,
        'email' => $email,
        'review' => $review,
        'image' => $imagePath,
        'datetime' => $dateTime
    ];
    
    // Convert to string format with delimiter
    $dataString = implode('|||', $reviewData) . "\n";
    
    // Save to text file using fopen, fwrite
    $filename = 'reviews.txt';
    $file = fopen($filename, 'a'); // Open file in append mode
    
    if ($file) {
        fwrite($file, $dataString);
        fclose($file);
        header('Location: index.php?success=1');
        exit();
    } else {
        header('Location: index.php?error=Failed to save review');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>
