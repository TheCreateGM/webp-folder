<?php
require_once 'config.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$results = null;
$search = '';

// When search submitted
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    
    // Search in database
    $query = "SELECT * FROM inventory WHERE 
              item_code LIKE '%$search%' OR 
              item_name LIKE '%$search%' OR 
              category LIKE '%$search%' OR 
              location LIKE '%$search%'";
    
    $results = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search - PSMZA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h2>Search Items</h2>
        <a href="index.php" class="btn">Back</a>
        
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search by code, name, category, or location..." 
                   value="<?php echo $search; ?>" required>
            <button type="submit">Search</button>
        </form>
        
        <?php if ($results !== null): ?>
            <p>Found <?php echo mysqli_num_rows($results); ?> item(s) for "<?php echo $search; ?>"</p>
            
            <table>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price (RM)</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
                
                <?php if (mysqli_num_rows($results) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($results)): ?>
                    <tr>
                        <td><?php echo $row['item_code']; ?></td>
                        <td><?php echo $row['item_name']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo number_format($row['unit_price'], 2); ?></td>
                        <td><?php echo $row['location']; ?></td>
                        <td>
                            <a href="edit_inventory.php?id=<?php echo $row['inventory_id']; ?>" class="btn-edit">Edit</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No items found</td>
                    </tr>
                <?php endif; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
