<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Picture Upload</title>

    <style>
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

    <h1>Profile Picture Upload</h1>

    <?php
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $userName = trim($_POST['username']);
            $file = $_FILES['profile_picture'];

            // Validate Username
            if (empty($userName) || strlen($userName) < 3) {
                $errors[] = "User Name is required and must be at least 3 characters.";
            }

            // Validate file upload
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = "File upload error. Please try again.";
            } else {
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

                if (!in_array($file['type'], $allowedTypes)) {
                    $errors[] = "Invalid file type. Only JPG, PNG, GIF allowed.";
                }

                if ($file['size'] > 2 * 1024 * 1024) {
                    $errors[] = "File size exceeds 2MB limit.";
                }
            }

            // If no errors → process upload
            if (empty($errors)) {

                $uploadDir = "uploads/";

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $filePath = $uploadDir . basename($file['name']);

                if (move_uploaded_file($file['tmp_name'], $filePath)) {

                    echo "<div class='success'><h2>Profile Picture Uploaded Successfully!</h2></div>";
                    echo "<p><strong>User Name:</strong> " . htmlspecialchars($userName) . "</p>";

                    echo "<h3>File Information:</h3>";
                    echo "<p><strong>File Name:</strong> " . htmlspecialchars($file['name']) . "</p>";
                    echo "<p><strong>File Size:</strong> " . round($file['size'] / 1024, 2) . " KB</p>";
                    echo "<p><strong>File Type:</strong> " . htmlspecialchars($file['type']) . "</p>";
                    echo "<p><strong>Saved Location:</strong> " . htmlspecialchars($filePath) . "</p>";

                    echo "<img src='" . htmlspecialchars($filePath) . "' width='200' alt='Profile Picture'>";
                } 
                else {
                    $errors[] = "Failed to move uploaded file.";
                }
            }
        }

        // Display errors if any
        if (!empty($errors)) {
            echo "<div class='error'><h2>Upload Errors:</h2><ul>";
            foreach ($errors as $error) {
                echo "<li>" . htmlspecialchars($error) . "</li>";
            }
            echo "</ul></div>";
        }
    ?>

    <form method="post" action="" enctype="multipart/form-data">
        <label for="username">User Name:</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="profile_picture">Profile Picture:</label><br>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*" required><br><br>

        <input type="submit" value="Upload">
    </form>

</body>
</html>
