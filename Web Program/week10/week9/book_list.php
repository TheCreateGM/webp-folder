<?php
session_start();
include("conn.php");
include("sanitize.php");

// Fetch all book details along with publisher using GROUP BY
$stmt = $conn->prepare("
    SELECT 
        b.book_id,
        b.book_title,
        b.book_published_date,
        p.publisher_name
    FROM 
        book b
    INNER JOIN 
        publisher p ON b.publisher_id = p.publisher_id");
$stmt->execute();
$result = $stmt->get_result();

$i = 1;
?>

<!DOCTYPE html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Books Details</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<!-- Sidebar Navigation -->
<div class="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="register_book.php">Register Book</a>
    <a href="staff_list.php">Staff List</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <h2>All Book Details</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Book Title</th>
                <th>Publisher</th>
                <th>Published Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($book = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo htmlspecialchars($book['book_title']); ?></td>
                    <td><?php echo htmlspecialchars($book['publisher_name']); ?></td>
                    <td><?php echo htmlspecialchars($book['book_published_date']); ?></td>
                </tr>
            <?php
                $i=$i+1;
            } ?>
        </tbody>
    </table>
</div>

</body>
</html>