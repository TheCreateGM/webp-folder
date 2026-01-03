<?php
session_start();
include("conn.php");
include("sanitize.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author_id = test_input($_POST['author_id'] ?? '');
    $author_name = test_input($_POST['author_name'] ?? '');
    $author_bio = test_input($_POST['author_bio'] ?? '');
    $author_pass = '12345'; // default password

    if (empty($author_id)) { $error .= "Enter Author ID <br>"; }
    if (empty($author_name)) { $error .= "Enter Author Name <br>"; }
    if (empty($author_bio)) { $error .= "Enter Author Bio <br>"; }

    if (empty($error)) {
        $sql = "INSERT INTO author(author_id, author_name, author_pass, author_bio) VALUES(?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param('ssss', $author_id, $author_name, $author_pass, $author_bio);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'New author registered successfully!';
                header('Location: author_list.php');
                exit;
            } else {
                if ($stmt->errno === 1062) {
                    $error = 'Author ID already exists. Please use a unique ID.';
                } else {
                    $error = 'Error registering author: ' . $stmt->error;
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
    <title>Register Author</title>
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
            <h2>Register New Author</h2>
            <p class="error"><?php echo $error; ?></p>
            <form action="" method="post">
                <input type="text" name="author_id" id="author_id" placeholder="Author ID (e.g., A1005)"><br>
                <input type="text" name="author_name" id="author_name" placeholder="Author Name"><br>
                <textarea name="author_bio" id="author_bio" rows="4" placeholder="Short Bio"></textarea><br>
                <button type="submit">Register</button>
            </form>
        </div>
    </div>
</body>
</html>
