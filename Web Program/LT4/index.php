<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSMZA Infrastructure Review System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <img src="images/psmza-logo.jpg" alt="PSMZA Logo" class="logo">
            <h1>PSMZA Infrastructure Review System</h1>
            <p class="subtitle">Share Your Experience with PSMZA Facilities</p>
        </header>

        <?php
        // Display success or error messages
        if (isset($_GET['success'])) {
            echo '<div class="alert alert-success">Review submitted successfully!</div>';
        }
        if (isset($_GET['deleted'])) {
            echo '<div class="alert alert-success">All reviews have been deleted!</div>';
        }
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-error">' . htmlspecialchars($_GET['error']) . '</div>';
        }
        ?>

        <!-- Review Form -->
        <div class="form-section">
            <h2>Submit Your Review</h2>
            <form action="submit_review.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="image">Upload Image:</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>

                <div class="form-group">
                    <label for="review">Your Review:</label>
                    <textarea id="review" name="review" rows="5" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Submit Review</button>
            </form>
        </div>

        <!-- Display Reviews -->
        <div class="reviews-section">
            <div class="reviews-header">
                <h2>All Reviews</h2>
                <form action="delete_reviews.php" method="POST" style="display: inline;">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete all reviews?')">Delete All Reviews</button>
                </form>
            </div>

            <?php include 'display_reviews.php'; ?>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> PSMZA Infrastructure Review System</p>
    </footer>
</body>
</html>
