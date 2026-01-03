<?php
// Simple input sanitizer used in forms
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    // Convert special characters to HTML entities to prevent XSS
    return htmlspecialchars($data, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
