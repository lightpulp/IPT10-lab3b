<?php

if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = basename($file['name']);
    $target = "uploads/" . $fileName;

    if (str_starts_with($file['type'], 'image/')) {
        move_uploaded_file($file['tmp_name'], $target);

        echo "<h2>Uploaded Image</h2>";
        echo "<img src='$target' width='500'>";
    } else {
        echo "Only image files are allowed.";
    }
}
?>