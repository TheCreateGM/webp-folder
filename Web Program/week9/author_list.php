<?php
session_start();
include('conn.php');
include('sanitize.php');
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Author List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- navbar -->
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
        <h2>Registered Authors</h2>
        <?php
            if (!empty($_SESSION['success_message'])) {
                echo '<p class="success">' . htmlspecialchars($_SESSION['success_message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                unset($_SESSION['success_message']);
            }

            $rows = [];
            $err = '';

            if (isset($conn) && $conn instanceof mysqli) {
                $sql = "SELECT author_id, author_name, author_bio FROM author ORDER BY author_id DESC";
                if ($stmt = $conn->prepare($sql)) {
                    if ($stmt->execute()) {
                        $result = $stmt->get_result();
                        if ($result) {
                            while ($r = $result->fetch_assoc()) {
                                $rows[] = $r;
                            }
                            $result->free();
                        } else {
                            $err = 'Failed to fetch author list.';
                        }
                    } else {
                        $err = 'Failed to execute query.';
                    }
                    $stmt->close();
                } else {
                    $err = 'Failed to prepare statement.';
                }
            } else {
                $err = 'Database connection not available.';
            }
        ?>

        <?php if (!empty($err)): ?>
            <p class="error"><?php echo htmlspecialchars($err, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
        <?php endif; ?>

        <table>
            <tr>
                <th>Author ID</th>
                <th>Name</th>
                <th>Bio</th>
            </tr>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="3" style="text-align:center;">No authors found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['author_id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['author_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['author_bio'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
