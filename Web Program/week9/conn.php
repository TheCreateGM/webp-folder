<?php
$conn = new mysqli("localhost", "root", "", "book_registraton_system");
if ($conn -> connect_error) {
    die("Connection failed: " . $conn -> connect_error);
}
?>
