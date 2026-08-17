<?php

if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = basename($file['name']);
    $target = "uploads/" . $fileName;

    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $uploaded = move_uploaded_file($file['tmp_name'], $target);
}
?>

<html>
<head>
    <meta charset="utf-8">
    <title>Uploaded File - IPT10 Laboratory Activity #2</title>

    <link rel="icon" href="https://phpsandbox.io/assets/img/brand/phpsandbox.png">
    <link rel="stylesheet" href="https://assets.ubuntu.com/v1/vanilla-framework-version-4.15.0.min.css">

    <style>
        body {
            background-color: pink;
            margin: 0;
            padding: 0;
        }

        .page-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 25px;
        }

        .header {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: center;
        }

        .header img {
            max-width: 350px;
            height: auto;
        }

        .result {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }

        .result h2 {
            margin-top: 0;
        }

        .file-container {
            background-color: #f8f8f8;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
            margin-top: 20px;
        }

        iframe {
            max-width: 100%;
            border: none;
        }

        audio {
            width: 100%;
            max-width: 600px;
        }

        .uploaded-image {
            max-width: 100%;
            max-height: 600px;
            height: auto;
        }

        video {
            max-width: 100%;
            height: auto;
        }

        .back-button {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 25px;
            background-color: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="page-container">

    <div class="header">
        <img
            src="https://www.auf.edu.ph/home/images/logo2.png"
            alt="Angeles University Foundation"
        >
    </div>

    <div class="result">

        <?php if (isset($uploaded) && $uploaded): ?>

            <?php if ($extension === "pdf"): ?>

                <h2>Uploaded PDF</h2>

                <div class="file-container">
                    <iframe
                        src="<?php echo htmlspecialchars($target); ?>"
                        width="800"
                        height="600"
                    ></iframe>
                </div>

            <?php elseif ($extension === "mp3"): ?>

                <h2>Uploaded Audio</h2>

                <div class="file-container">
                    <audio controls>
                        <source
                            src="<?php echo htmlspecialchars($target); ?>"
                            type="audio/mpeg"
                        >
                        Your browser does not support audio playback.
                    </audio>
                </div>

            <?php elseif (str_starts_with($file['type'], 'image/')): ?>

                <h2>Uploaded Image</h2>

                <div class="file-container">
                    <img
                        class="uploaded-image"
                        src="<?php echo htmlspecialchars($target); ?>"
                        alt="Uploaded image"
                    >
                </div>

            <?php elseif ($extension === "mp4"): ?>

                <h2>Uploaded Video</h2>

                <div class="file-container">
                    <video width="800" controls>
                        <source
                            src="<?php echo htmlspecialchars($target); ?>"
                            type="video/mp4"
                        >
                        Your browser does not support video playback.
                    </video>
                </div>

            <?php else: ?>

                <h2>Invalid File</h2>
                <p>Only PDF, MP3, image, or MP4 files are allowed.</p>

            <?php endif; ?>

        <?php else: ?>

            <h2>Upload Failed</h2>
            <p>The file could not be uploaded.</p>

        <?php endif; ?>

        <a class="back-button" href="index.php">
            Back to Upload
        </a>

    </div>

</div>

</body>
</html>