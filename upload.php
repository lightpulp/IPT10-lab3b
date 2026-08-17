<?php

if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = basename($file['name']);
    $target = "uploads/" . $fileName;

    if (strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) === "pdf") {
        move_uploaded_file($file['tmp_name'], $target);

        echo "<h2>Uploaded PDF</h2>";
        echo "<iframe src='$target' width='800' height='600'></iframe>";
    } elseif (strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) === "mp3") {
        move_uploaded_file($file['tmp_name'], $target);

        echo "<h2>Uploaded Audio</h2>";
        echo "<audio controls>";
        echo "<source src='$target' type='audio/mpeg'>";
        echo "Your browser does not support audio playback.";
        echo "</audio>";
    } elseif (str_starts_with($file['type'], 'image/')) {
        move_uploaded_file($file['tmp_name'], $target);

        echo "<h2>Uploaded Image</h2>";
        echo "<img src='$target' width='500'>";
    } else {
        echo "Only PDF, MP3, or image files are allowed.";
    }
}
?>