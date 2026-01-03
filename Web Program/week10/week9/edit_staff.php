<?php
session_start();
include("conn.php");
include("sanitize.php");
$error="";

// Update staff details if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get updated data from the form
    $staff_id = $_GET['staff_id'];
    $staff_name = test_input($_POST['staff_name']);
    $staff_email = test_input($_POST['staff_email']);
    $staff_role = test_input($_POST['staff_role']);
    
    // Update staff in the database using prepared statement
    $update_query = "UPDATE Staff SET staff_name = ?, staff_email = ?, staff_role = ? WHERE staff_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("sssi", $staff_name, $staff_email, $staff_role, $staff_id); // "sssi" denotes string types, "i" for integer
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Staff details updated successfully.";
        header("Location: staff_list.php");
        exit();
    } else {
        $error = "Failed to update staff details.";
    }
}

// Check if staff_id is passed via URL
if (isset($_GET['staff_id'])) {
    $staff_id = $_GET['staff_id'];
    
    // Fetch staff details based on staff_id using prepared statement
    $stmt = $conn->prepare("SELECT * FROM Staff WHERE staff_id = ?");
    $stmt->bind_param("i", $staff_id); // "i" denotes the type (integer)
    $stmt->execute();
    $result = $stmt->get_result();
    $staff = $result->fetch_assoc();
    
    if (!$staff) {
        echo "Staff not found!";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Staff</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="register_staff.php">Register Staff</a>
        <a href="staff_list.php">Staff List</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="content">
        <h2>Edit Staff</h2>
        <p class="error"><?php echo $error; ?></p>
        <form action="edit_staff.php?staff_id=<?php echo $staff_id; ?>" method="post">
            <label for="staff_name">Name:</label>
            <input type="text" name="staff_name" id="staff_name" value="<?php echo htmlspecialchars($staff['staff_name']); ?>" required>
            <label for="staff_email">Email:</label>
            <input type="email" name="staff_email" id="staff_email" value="<?php echo htmlspecialchars($staff['staff_email']); ?>" required>
            <label for="staff_role">Role:</label>
            <input type="text" name="staff_role" id="staff_role" value="<?php echo htmlspecialchars($staff['staff_role']); ?>" required>
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>