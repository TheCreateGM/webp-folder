<?php
session_start();
include("conn.php");

// Check if staff_id is passed via URL
if (isset($_GET['delete_id'])) {
    $staff_id = $_GET['delete_id'];
    
    // Prepare the DELETE query
    $delete_query = "DELETE FROM Staff WHERE staff_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $staff_id); // "i" denotes integer type for staff_id
    
    // Execute the DELETE query
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Staff member deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Failed to delete staff member.";
    }
    // Redirect back to staff list page
    header("Location: staff_list.php");
    exit();
} else {
    echo "Invalid request.";
    exit;
}
?>