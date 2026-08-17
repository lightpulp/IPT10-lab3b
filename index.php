<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #2</title>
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

        .content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            align-items: start;
        }

        .upload-section {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
        }

        .upload-section h2 {
            margin-top: 0;
            text-align: center;
        }

        .upload-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .upload-card {
            background-color: #f8f8f8;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
        }

        .upload-card h3 {
            margin-top: 0;
        }

        .upload-card input {
            width: 100%;
            box-sizing: border-box;
            margin-top: 10px;
        }

        .upload-button {
            margin-top: 20px;
            text-align: center;
        }

        .upload-button button {
            padding: 10px 30px;
            cursor: pointer;
        }

        .mascot {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .mascot img {
            max-width: 100%;
            height: auto;
        }

        @media (max-width: 800px) {
            .content {
                grid-template-columns: 1fr;
            }

            .upload-grid {
                grid-template-columns: 1fr;
            }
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

    <div class="content">

        <div class="upload-section">
            <h2>File Upload</h2>

            <form action="upload.php" method="POST" enctype="multipart/form-data">

                <div class="upload-grid">

                    <div class="upload-card">
                        <h3>PDF File</h3>
                        <p>Upload a PDF document.</p>
                        <input
                            type="file"
                            name="file"
                            accept=".pdf"
                        >
                    </div>

                    <div class="upload-card">
                        <h3>Audio File</h3>
                        <p>Upload an MP3 audio file.</p>
                        <input
                            type="file"
                            name="file"
                            accept=".mp3"
                        >
                    </div>

                    <div class="upload-card">
                        <h3>Image File</h3>
                        <p>Upload an image file.</p>
                        <input
                            type="file"
                            name="file"
                            accept="image/*"
                        >
                    </div>

                    <div class="upload-card">
                        <h3>Video File</h3>
                        <p>Upload an MP4 video file.</p>
                        <input
                            type="file"
                            name="file"
                            accept=".mp4"
                        >
                    </div>

                </div>

                <div class="upload-button">
                    <button type="submit">
                        Upload File
                    </button>
                </div>

            </form>
        </div>

        <div class="mascot">
            <img
                src="https://www.auf.edu.ph/home/images/mascot/CCS.png"
                alt="College of Computing Studies"
            >
        </div>

    </div>

</div>

</body>
</html>