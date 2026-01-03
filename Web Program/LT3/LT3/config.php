<?php
// Database settings
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'psmza_inventory';

// Connect to database
$conn = mysqli_connect($host, $user, $pass, $db);

// Check if connected
if (!$conn) {
    die("Cannot connect: " . mysqli_connect_error());
}

// Start session for login
session_start();
?>
