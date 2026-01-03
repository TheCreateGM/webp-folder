<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$staff_name = $_SESSION['full_name'];
$login_date = date('d/m/Y H:i:s', strtotime($_SESSION['login_time']));
$success = '';
$error = '';

// Ticket prices array
$ticket_prices = [
    'Toddler (2-3 years)' => 50.00,
    'Child (4-17 years) - Weekday' => 85.00,
    'Child (4-17 years) - Weekend' => 95.00,
    'Adult (18+ years)' => 50.00,
    'Senior (60+ years)' => 40.00
];

// Get sale ID
$sale_id = intval($_GET['id'] ?? 0);

if ($sale_id <= 0) {
    header('Location: view_sales.php');
    exit();
}

// Fetch sale data
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM sales WHERE id = ?");
$stmt->bind_param("i", $sale_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: view_sales.php');
    exit();
}

$sale = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $ticket_type = $_POST['ticket_type'] ?? '';
    $quantity = intval($_POST['quantity'] ?? 0);
    $payment_method = $_POST['payment_method'] ?? '';
    $sale_date = $_POST['sale_date'] ?? '';
    
    // Validation
    if (empty($customer_name)) {
        $error = 'Customer name is required';
    } elseif (empty($ticket_type) || !isset($ticket_prices[$ticket_type])) {
        $error = 'Please select a valid ticket type';
    } elseif ($quantity <= 0) {
        $error = 'Quantity must be greater than 0';
    } elseif (empty($payment_method)) {
        $error = 'Please select a payment method';
    } elseif (empty($sale_date)) {
        $error = 'Sale date is required';
    } else {
        // Calculate total price
        $unit_price = $ticket_prices[$ticket_type];
        $total_price = $unit_price * $quantity;
        
        // Update database
        $stmt = $conn->prepare("UPDATE sales SET customer_name = ?, ticket_type = ?, quantity = ?, unit_price = ?, total_price = ?, payment_method = ?, sale_date = ? WHERE id = ?");
        $stmt->bind_param("ssiddssi", $customer_name, $ticket_type, $quantity, $unit_price, $total_price, $payment_method, $sale_date, $sale_id);
        
        if ($stmt->execute()) {
            $success = 'Sale updated successfully!';
            // Refresh sale data
            $sale['customer_name'] = $customer_name;
            $sale['ticket_type'] = $ticket_type;
            $sale['quantity'] = $quantity;
            $sale['unit_price'] = $unit_price;
            $sale['total_price'] = $total_price;
            $sale['payment_method'] = $payment_method;
            $sale['sale_date'] = $sale_date;
        } else {
            $error = 'Error updating sale: ' . $conn->error;
        }
        
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sale - KidZania</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        
        .header {
            background: #667eea;
            color: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-info {
            text-align: right;
        }
        
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .nav-menu {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .nav-menu a {
            display: inline-block;
            padding: 10px 20px;
            margin-right: 10px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        
        .content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .btn {
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        
        .btn:hover {
            background: #5568d3;
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .price-display {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #667eea;
        }
    </style>
    <script>
        function calculatePrice() {
            const prices = <?php echo json_encode($ticket_prices); ?>;
            const ticketType = document.getElementById('ticket_type').value;
            const quantity = parseInt(document.getElementById('quantity').value) || 0;
            
            if (ticketType && quantity > 0) {
                const unitPrice = prices[ticketType];
                const total = unitPrice * quantity;
                document.getElementById('price_display').innerHTML = 
                    'Unit Price: RM ' + unitPrice.toFixed(2) + ' × ' + quantity + ' = <strong>RM ' + total.toFixed(2) + '</strong>';
            } else {
                document.getElementById('price_display').innerHTML = 'Select ticket type and quantity';
            }
        }
        
        window.onload = function() {
            calculatePrice();
        };
    </script>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>KidZania Sales System</h1>
            <div class="user-info">
                <strong><?php echo htmlspecialchars($staff_name); ?></strong><br>
                <small>Logged in: <?php echo $login_date; ?></small>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="sales_form.php">New Sale</a>
            <a href="view_sales.php">View Sales</a>
            <a href="logout.php">Logout</a>
        </div>
        
        <div class="content">
            <h2>Edit Sale #<?php echo $sale_id; ?></h2>
            
            <?php if ($success): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="customer_name">Customer Name:</label>
                    <input type="text" id="customer_name" name="customer_name" required 
                           value="<?php echo htmlspecialchars($sale['customer_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="ticket_type">Ticket Type:</label>
                    <select id="ticket_type" name="ticket_type" required onchange="calculatePrice()">
                        <option value="">-- Select Ticket Type --</option>
                        <?php foreach ($ticket_prices as $type => $price): ?>
                            <option value="<?php echo htmlspecialchars($type); ?>" 
                                    <?php echo ($sale['ticket_type'] === $type) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($type); ?> - RM <?php echo number_format($price, 2); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" min="1" required 
                           value="<?php echo $sale['quantity']; ?>"
                           onchange="calculatePrice()">
                </div>
                
                <div class="price-display" id="price_display">
                    Calculating...
                </div>
                
                <div class="form-group">
                    <label for="payment_method">Payment Method:</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">-- Select Payment Method --</option>
                        <option value="Cash" <?php echo ($sale['payment_method'] === 'Cash') ? 'selected' : ''; ?>>Cash</option>
                        <option value="Credit Card" <?php echo ($sale['payment_method'] === 'Credit Card') ? 'selected' : ''; ?>>Credit Card</option>
                        <option value="Debit Card" <?php echo ($sale['payment_method'] === 'Debit Card') ? 'selected' : ''; ?>>Debit Card</option>
                        <option value="E-Wallet" <?php echo ($sale['payment_method'] === 'E-Wallet') ? 'selected' : ''; ?>>E-Wallet</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="sale_date">Sale Date:</label>
                    <input type="date" id="sale_date" name="sale_date" required 
                           value="<?php echo $sale['sale_date']; ?>">
                </div>
                
                <button type="submit" class="btn">Update Sale</button>
                <a href="view_sales.php" class="btn btn-secondary" style="text-decoration: none; display: inline-block;">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
