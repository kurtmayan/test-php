<?php
$uploadDir = "uploads/";

// Handle file upload
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["file"])) {
    $fileName = basename($_FILES["file"]["name"]);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
        $message = "File uploaded successfully!";
    } else {
        $message = "File upload failed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple PHP File Upload</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; }
        ul { padding-left: 20px; }
        li { margin: 6px 0; }
    </style>
</head>
<body>

<h2>Upload a File</h2>

<?php if (!empty($message)) : ?>
    <p><strong><?= htmlspecialchars($message) ?></strong></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button type="submit">Upload</button>
</form>

<hr>

<h2>Uploaded Files</h2>

<ul>
    <?php
    if (is_dir($uploadDir)) {
        $files = scandir($uploadDir);
        foreach ($files as $file) {
            if ($file !== "." && $file !== "..") {
                echo "<li><a href='$uploadDir$file' target='_blank'>$file</a></li>";
            }
        }
    }
    ?>
</ul>

</body>
</html>
