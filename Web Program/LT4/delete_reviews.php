<?php
// delete_reviews.php - Delete all reviews and uploaded images

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $filename = 'reviews.txt';
    $uploadDir = 'uploads/';
    
    // Read file content before deleting to get image paths
    if (file_exists($filename)) {
        $file = fopen($filename, 'r');
        
        if ($file) {
            $fileSize = filesize($filename);
            
            if ($fileSize > 0) {
                $content = fread($file, $fileSize);
                fclose($file);
                
                // Split content into lines
                $lines = explode("\n", trim($content));
                
                // Delete all uploaded images
                foreach ($lines as $line) {
                    if (!empty($line)) {
                        $reviewData = explode('|||', $line);
                        if (count($reviewData) >= 4) {
                            $imagePath = $reviewData[3];
                            if (file_exists($imagePath)) {
                                unlink($imagePath); // Delete image file
                            }
                        }
                    }
                }
            }
        }
        
        // Delete the reviews text file using unlink
        if (unlink($filename)) {
            header('Location: index.php?deleted=1');
            exit();
        } else {
            header('Location: index.php?error=Failed to delete reviews');
            exit();
        }
    } else {
        header('Location: index.php?error=No reviews to delete');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>
