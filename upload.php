<?php

if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = basename($file['name']);
    $target = "uploads/" . $fileName;

    if (strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) === "pdf") {
        move_uploaded_file($file['tmp_name'], $target);

        echo "<h2>Uploaded PDF</h2>";
        echo "<iframe src='$target' width='800' height='600'></iframe>";
    } else {
        echo "Only PDF files are allowed.";
    }
}
?>