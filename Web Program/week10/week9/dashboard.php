<?php
session_start();
?>

<!DOCTYPE html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<!-- Sidebar Navigation -->
<div class="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="register_staff.php">Register Staff</a>
    <a href="staff_list.php">Staff List</a>
    <a href="register_publisher.php">Register Publisher</a>
    <a href="publisher_list.php">Publisher List</a>
    <a href="register_author.php">Register Author</a>
    <a href="author_list.php">Author List</a>
    <a href="register_book.php">Register Book</a>
    <a href="book_list.php">Book List</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <h1>Library Management Dashboard</h1>
    <p>Welcome to the Library Management System. Use the navigation menu to manage staff, publishers, authors, and books.</p>
    
    <div class="dashboard-cards">
        <div class="card">
            <h3>Staff Management</h3>
            <p>Register new staff members and manage existing ones.</p>
            <a href="register_staff.php">Register Staff</a> | 
            <a href="staff_list.php">View Staff</a>
        </div>
        
        <div class="card">
            <h3>Publisher Management</h3>
            <p>Manage book publishers in the system.</p>
            <a href="register_publisher.php">Register Publisher</a> | 
            <a href="publisher_list.php">View Publishers</a>
        </div>
        
        <div class="card">
            <h3>Author Management</h3>
            <p>Manage book authors in the system.</p>
            <a href="register_author.php">Register Author</a> | 
            <a href="author_list.php">View Authors</a>
        </div>
        
        <div class="card">
            <h3>Book Management</h3>
            <p>Register new books and view the collection.</p>
            <a href="register_book.php">Register Book</a> | 
            <a href="book_list.php">View Books</a>
        </div>
    </div>
</div>

</body>
</html>