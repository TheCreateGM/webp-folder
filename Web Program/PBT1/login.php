<?php
session_start();

// Login Page
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $username = $_POST['username'];
    $password = $_POST['password'];
    $fullname = $_POST['fullname'];
    $phoneNo = $_POST['phoneNo'];
    $icNo = $_POST['icNo'];
    
    // Check if all fields are filled
    if (empty($username) || empty($password) || empty($fullname) || empty($phoneNo) || empty($icNo)) {
        $error = 'All fields are required!';
    }
    // Check phone number
    elseif (strlen($phoneNo) < 10 || strlen($phoneNo) > 11 || !is_numeric($phoneNo)) {
        $error = 'Invalid phone number! Must be 10-11 digits.';
    }
    // Check IC number
    elseif (strlen($icNo) < 12) {
        $error = 'Invalid IC number! Must be at least 12 digits.';
    }
    // Check username and password
    elseif ($username == 'admin' && $password == '12345') {
        
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['fullname'] = $fullname;
        $_SESSION['phoneNo'] = $phoneNo;
        $_SESSION['icNo'] = $icNo;
        
        header('Location: shopping.php');
        exit();
    } 
    else {
        $error = 'Wrong username or password!';
    }
}
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hajra Mobile Store - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Hajra Mobile Store</h1>
            <p>Dungun Branch - Login to Shop</p>
        </div>
        
        <?php 
        if ($error != '') {
            echo '<div class="error">' . $error . '</div>';
        }
        ?>
        
        <form method="POST" action="" novalidate>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" 
                       placeholder="Enter your username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" 
                       placeholder="Enter your password" required>
            </div>
            
            <div class="form-group">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" 
                       placeholder="Enter your full name" required>
            </div>
            
            <div class="form-group">
                <label for="phoneNo">Phone Number:</label>
                <input type="text" id="phoneNo" name="phoneNo" 
                       placeholder="e.g., 0123456789" required>
            </div>
            
            <div class="form-group">
                <label for="icNo">IC Number:</label>
                <input type="text" id="icNo" name="icNo" 
                       placeholder="e.g., 990101-01-1234" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        
        <div class="info-box">
            <strong>Test Credentials:</strong><br>
            Username: admin<br>
            Password: 12345
        </div>
    </div>
</body>
</html>
