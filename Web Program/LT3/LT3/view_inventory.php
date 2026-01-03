<?php
require_once 'config.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Delete item
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM inventory WHERE inventory_id = $id";
    mysqli_query($conn, $query);
}

// Get all items
$query = "SELECT * FROM inventory ORDER BY last_updated DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Items - PSMZA</title>
    <link rel="stylesheet" href="style.css">
    <script>
        // Confirm before delete
        function confirmDelete(name) {
            return confirm('Delete "' + name + '"?');
        }
    </script>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h2>All Items</h2>
        <a href="index.php" class="btn">Back</a>
        
        <table>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Price (RM)</th>
                <th>Location</th>
                <th>Updated</th>
                <th>Actions</th>
            </tr>
            
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['item_code']; ?></td>
                <td><?php echo $row['item_name']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo number_format($row['unit_price'], 2); ?></td>
                <td><?php echo $row['location']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['last_updated'])); ?></td>
                <td>
                    <a href="edit_inventory.php?id=<?php echo $row['inventory_id']; ?>" class="btn-edit">Edit</a>
                    <a href="?delete=<?php echo $row['inventory_id']; ?>" 
                       class="btn-delete" 
                       onclick="return confirmDelete('<?php echo $row['item_name']; ?>')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
