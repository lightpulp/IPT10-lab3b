<?php

if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = basename($file['name']);
    $target = "uploads/" . $fileName;

    if (strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) === "mp4") {
        move_uploaded_file($file['tmp_name'], $target);

        echo "<h2>Uploaded Video</h2>";
        echo "<video width='800' controls>";
        echo "<source src='$target' type='video/mp4'>";
        echo "Your browser does not support video playback.";
        echo "</video>";
    } else {
        echo "Only MP4 files are allowed.";
    }
}
?>