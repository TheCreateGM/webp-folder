<!-- PHP -->
<?php
session_start();
include("conn.php");
include("sanitize.php");

$error = "";
// check form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_name = test_input($_POST['staff_name']);
    $staff_email = test_input($_POST['staff_email']);
    $staff_role = test_input($_POST['staff_role']);
    $staff_password = '1234';

    if (empty($staff_name)) {
        $error .= 'Enter Name <br>';
    }
    if (empty($staff_email)) {
        $error .= 'Enter Email <br>';
    }
    if (empty($staff_role)) {
        $error .= 'Enter Role <br>';
    }
    if (!filter_var($staff_email, FILTER_VALIDATE_EMAIL)) {
        $error .= "Invalid Email Format!";
    }
    if (empty($error)) {
        // prepare, insert data
        $stmt = $conn -> prepare("INSERT INTO staff(staff_name, staff_password, staff_email, staff_role) VALUES(?, ?, ?, ?)");
        $stmt -> bind_param('ssss', $staff_name, $staff_password, $staff_email, $staff_role);
        if ($stmt -> execute()) {
            // redirect to list
            $_SESSION['success_message'] = 'New staff registered successfully!';
            header("Location: staff_list.php");
            exit;
        }
        else {
            $error = 'Error registering staff: ' . $stmt -> error;
        }
        $stmt -> close();
    }
}
$conn -> close();
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register New Staff</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="register_staff.php">Register Staff</a>
        <a href="staff_list.php">Staff List</a>
        <a href="register_author.php">Register Author</a>
        <a href="author_list.php">Author List</a>
        <a href="register_publisher.php">Register Publisher</a>
        <a href="publisher_list.php">Publisher List</a>
        <a href="logout.php">Logout</a>
    </div>
    <!-- Main Box -->
    <div class="content">
        <div class="form-container">
            <h2>Register New Staff</h2>
            <p class="error"><?php echo $error; ?></p>
            <form action="" method="post">
                <input type="text" name="staff_name" id="staff_name" placeholder="Staff Name"><br>
                <input type="email" name="staff_email" id="staff_email" placeholder="Staff Email"><br>
                <select name="staff_role" id="staff_role">
                    <option value="">Choose Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Staff">Staff</option>
                </select>
                <button type="submit">Register</button>
            </form>
        </div>
    </div>
</body>
</html>