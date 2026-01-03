<?php
// display_reviews.php - Read and display reviews from text file

$filename = 'reviews.txt';

// Check if file exists
if (file_exists($filename)) {
    // Open file for reading using fopen
    $file = fopen($filename, 'r');
    
    if ($file) {
        // Get file size
        $fileSize = filesize($filename);
        
        if ($fileSize > 0) {
            // Read entire file content using fread
            $content = fread($file, $fileSize);
            fclose($file);
            
            // Split content into lines
            $lines = explode("\n", trim($content));
            
            if (count($lines) > 0 && !empty($lines[0])) {
                echo '<div class="reviews-list">';
                
                // Process each review
                foreach ($lines as $line) {
                    if (!empty($line)) {
                        // Split line by delimiter
                        $reviewData = explode('|||', $line);
                        
                        if (count($reviewData) >= 5) {
                            $name = htmlspecialchars($reviewData[0]);
                            $email = htmlspecialchars($reviewData[1]);
                            $review = htmlspecialchars($reviewData[2]);
                            $image = htmlspecialchars($reviewData[3]);
                            $datetime = htmlspecialchars($reviewData[4]);
                            
                            echo '<div class="review-card">';
                            echo '<div class="review-image">';
                            echo '<img src="' . $image . '" alt="Review Image">';
                            echo '</div>';
                            echo '<div class="review-content">';
                            echo '<h3>' . $name . '</h3>';
                            echo '<p class="review-email"><strong>Email:</strong> ' . $email . '</p>';
                            echo '<p class="review-text">' . nl2br($review) . '</p>';
                            echo '<p class="review-date"><small>Posted on: ' . $datetime . '</small></p>';
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                }
                
                echo '</div>';
            } else {
                echo '<p class="no-reviews">No reviews yet. Be the first to submit a review!</p>';
            }
        } else {
            echo '<p class="no-reviews">No reviews yet. Be the first to submit a review!</p>';
        }
    } else {
        echo '<p class="error">Unable to read reviews file.</p>';
    }
} else {
    echo '<p class="no-reviews">No reviews yet. Be the first to submit a review!</p>';
}
?>
