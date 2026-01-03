<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload</title>
</head>
<body>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['uploaded_file'])) {
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $target_file = $upload_dir . basename($_FILES['uploaded_file']['name']);
        if (move_uploaded_file($_FILES['uploaded_file']['tmp_name'], $target_file)) {
            echo "The file ". htmlspecialchars(basename($_FILES['uploaded_file']['name'])). " has been uploaded.<br>";
        } else {
            echo "Sorry, there was an error uploading your file.<br>";
        }
    }
    ?>
    <h2>Upload a File</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="uploaded_file">Choose file to upload:</label><br>
        <input type="file" name="uploaded_file" id="uploaded_file"><br><br>
        <input type="submit" value="Upload File">
    </form>
</body>
</html>