<?php
session_start();
include('conn.php');
include('sanitize.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff List</title>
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
        <h2>Registered Staff</h2>
        <?php
            // Display success message after redirect from register_staff.php
            if (!empty($_SESSION['success_message'])) {
                echo '<p class="success">' . htmlspecialchars($_SESSION['success_message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
                unset($_SESSION['success_message']);
            }

            $rows = [];
            $err = '';

            // Fetch staff list from DB
            if (isset($conn) && $conn instanceof mysqli) {
                $sql = "SELECT staff_id, staff_name, staff_email, staff_role FROM staff ORDER BY staff_id DESC";
                if ($stmt = $conn->prepare($sql)) {
                    if ($stmt->execute()) {
                        $result = $stmt->get_result();
                        if ($result) {
                            while ($r = $result->fetch_assoc()) {
                                $rows[] = $r;
                            }
                            $result->free();
                        } else {
                            $err = 'Failed to fetch staff list.';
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
                <th>Staff ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="5" style="text-align:center;">No staff found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?php echo (int)$row['staff_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['staff_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['staff_email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['staff_role'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                        <td>
                            <a href="edit_staff.php?staff_id=<?php echo $row['staff_id']; ?>" class="btn btn-edit">Edit</a>
                            <a href="delete_staff.php?delete_id=<?php echo $row['staff_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this staff member?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>