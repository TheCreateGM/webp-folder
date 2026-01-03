<?php
session_start();
include("conn.php");
include("sanitize.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $publisher_id_raw = test_input($_POST['publisher_id'] ?? '');
    $publisher_name = test_input($_POST['publisher_name'] ?? '');
    $publisher_address = test_input($_POST['publisher_address'] ?? '');

    if ($publisher_id_raw === '' || !preg_match('/^\d+$/', $publisher_id_raw)) {
        $error .= "Enter a valid numeric Publisher ID <br>";
    }
    if (empty($publisher_name)) { $error .= "Enter Publisher Name <br>"; }
    if (empty($publisher_address)) { $error .= "Enter Publisher Address <br>"; }

    if (empty($error)) {
        $publisher_id = (int)$publisher_id_raw;
        $sql = "INSERT INTO publisher(publisher_id, publisher_name, publisher_address) VALUES (?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param('iss', $publisher_id, $publisher_name, $publisher_address);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'New publisher registered successfully!';
                header('Location: publisher_list.php');
                exit;
            } else {
                if ($stmt->errno === 1062) {
                    $error = 'Publisher ID already exists. Please use a unique ID.';
                } else {
                    $error = 'Error registering publisher: ' . $stmt->error;
                }
            }
            $stmt->close();
        } else {
            $error = 'Failed to prepare statement.';
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Publisher</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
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

    <div class="content">
        <div class="form-container">
            <h2>Register New Publisher</h2>
            <p class="error"><?php echo $error; ?></p>
            <form action="" method="post">
                <input type="text" name="publisher_id" id="publisher_id" placeholder="Publisher ID (numeric)"><br>
                <input type="text" name="publisher_name" id="publisher_name" placeholder="Publisher Name"><br>
                <input type="text" name="publisher_address" id="publisher_address" placeholder="Publisher Address"><br>
                <button type="submit">Register</button>
            </form>
        </div>
    </div>
</body>
</html>
