<?php
session_start();
include("conn.php");
include("sanitize.php");

$error = "";

// Fetch publishers for the dropdown
$publishers_result = $conn->query("SELECT publisher_id, publisher_name FROM publisher");

// Fetch authors for the checkboxes
$authors_result = $conn->query("SELECT author_id, author_name FROM author");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_title = test_input($_POST['book_title']);
    $publisher_id = $_POST['publisher_id'];
    $author_ids = $_POST['author_ids']; // array of selected author IDs
    $book_published_date = $_POST['book_published_date']; // capture the published date
    
    if (empty($book_title))
        $error = "Enter Book Title <br>";
    if (empty($publisher_id))
        $error = "Select Publisher <br>";
    if (empty($author_ids))
        $error = "Select at least one author <br>";
    if (empty($book_published_date))
        $error = "Enter Book Published Date <br>";
    
    if (empty($error)) {
        // Insert book into the books table
        $stmt = $conn->prepare("INSERT INTO book (book_title, publisher_id, book_published_date) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $book_title, $publisher_id, $book_published_date);
        
        if ($stmt->execute()) {
            $book_id = $stmt->insert_id;
            
            // Insert selected authors into the book_authors table
            foreach ($author_ids as $author_id) {
                $stmt = $conn->prepare("INSERT INTO book_author (book_id, author_id) VALUES (?, ?)");
                $stmt->bind_param("ii", $book_id, $author_id);
                $stmt->execute();
            }
            
            $_SESSION['success_message'] = "Book successfully registered!";
            header("Location: register_book.php");
            exit();
        } else {
            $error = "Failed to register the book.";
        }
    }
}
?>

<!DOCTYPE html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Book</title>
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
    <h2>Register New Book</h2>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <p class="success"><?php echo $_SESSION['success_message']; ?></p>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
    
    <p class="error"><?php echo $error; ?></p>
    
    <form method="POST" action="register_book.php">
        <label for="book_title">Book Title:</label>
        <input type="text" id="book_title" name="book_title" required><br><br>
        
        <label for="publisher_id">Publisher:</label>
        <select id="publisher_id" name="publisher_id" required>
            <?php while ($publisher = $publishers_result->fetch_assoc()): ?>
                <option value="<?php echo $publisher['publisher_id']; ?>"><?php echo $publisher['publisher_name']; ?></option>
            <?php endwhile; ?>
        </select><br><br>
        
        <label>Authors:</label><br>
        <?php while ($author = $authors_result->fetch_assoc()): ?>
            <input type="checkbox" name="author_ids[]" value="<?php echo $author['author_id']; ?>">
            <?php echo $author['author_name']; ?><br>
        <?php endwhile; ?>
        
        <label for="book_published_date">Published Date:</label>
        <input type="date" id="book_published_date" name="book_published_date" required><br><br>
        
        <br><button type="submit">Register Book</button>
    </form>
</div>

</body>
</html>