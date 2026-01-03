<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$staff_name = $_SESSION['full_name'];
$login_date = date('d/m/Y H:i:s', strtotime($_SESSION['login_time']));

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM sales WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: view_sales.php');
    exit();
}

// Handle search
$search = $_GET['search'] ?? '';
$conn = getDBConnection();

if (!empty($search)) {
    $search_param = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM sales WHERE customer_name LIKE ? OR ticket_type LIKE ? OR payment_method LIKE ? ORDER BY created_at DESC");
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
} else {
    $stmt = $conn->prepare("SELECT * FROM sales ORDER BY created_at DESC");
}

$stmt->execute();
$result = $stmt->get_result();
$sales = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Sales - KidZania</title>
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
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-info {
            text-align: right;
        }
        
        .container {
            max-width: 1400px;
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
        
        .search-box {
            margin-bottom: 20px;
        }
        
        .search-box input {
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .search-box button {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #667eea;
            color: white;
        }
        
        tr:hover {
            background: #f5f5f5;
        }
        
        .action-btn {
            padding: 5px 10px;
            margin-right: 5px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
        }
        
        .edit-btn {
            background: #28a745;
            color: white;
        }
        
        .delete-btn {
            background: #dc3545;
            color: white;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
    <script>
        function confirmDelete(id, customer) {
            if (confirm('Are you sure you want to delete sale for ' + customer + '?')) {
                window.location.href = 'view_sales.php?delete=' + id;
            }
        }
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
            <h2>Sales Records</h2>
            
            <div class="search-box">
                <form method="GET" action="">
                    <input type="text" name="search" placeholder="Search by customer, ticket type, or payment..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit">Search</button>
                    <?php if ($search): ?>
                        <a href="view_sales.php" style="margin-left: 10px;">Clear</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <?php if (count($sales) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Staff</th>
                            <th>Customer</th>
                            <th>Ticket Type</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td><?php echo $sale['id']; ?></td>
                                <td><?php echo htmlspecialchars($sale['staff_name']); ?></td>
                                <td><?php echo htmlspecialchars($sale['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($sale['ticket_type']); ?></td>
                                <td><?php echo $sale['quantity']; ?></td>
                                <td>RM <?php echo number_format($sale['unit_price'], 2); ?></td>
                                <td><strong>RM <?php echo number_format($sale['total_price'], 2); ?></strong></td>
                                <td><?php echo htmlspecialchars($sale['payment_method']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($sale['sale_date'])); ?></td>
                                <td>
                                    <a href="edit_sale.php?id=<?php echo $sale['id']; ?>" class="action-btn edit-btn">Edit</a>
                                    <a href="javascript:void(0)" onclick="confirmDelete(<?php echo $sale['id']; ?>, '<?php echo htmlspecialchars($sale['customer_name']); ?>')" 
                                       class="action-btn delete-btn">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    <?php if ($search): ?>
                        No sales found matching "<?php echo htmlspecialchars($search); ?>"
                    <?php else: ?>
                        No sales records found. <a href="sales_form.php">Add your first sale</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
