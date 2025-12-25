<?php
session_start();
include("../db/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===== UPLOAD ===== */
if (isset($_POST['upload']) && isset($_FILES['image'])) {
    if ($_FILES['image']['error'] === 0) {
        $name = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/prescriptions/" . $name);

        mysqli_query($conn,
            "INSERT INTO prescriptions (user_id, image)
             VALUES ('$user_id','$name')"
        );

        header("Location: prescription.php");
        exit;
    }
}

/* ===== DELETE ===== */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $q = mysqli_query($conn,
        "SELECT image FROM prescriptions WHERE id='$id' AND user_id='$user_id'"
    );
    if ($r = mysqli_fetch_assoc($q)) {
        $file = "../uploads/prescriptions/" . $r['image'];
        if (file_exists($file)) unlink($file);
    }

    mysqli_query($conn,
        "DELETE FROM prescriptions WHERE id='$id' AND user_id='$user_id'"
    );

    header("Location: prescription.php");
    exit;
}

/* ===== FETCH ===== */
$images = mysqli_query($conn,
    "SELECT * FROM prescriptions WHERE user_id='$user_id' ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prescription Upload</title>
    <link rel="stylesheet" href="../css/style.css">

    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, 120px);
            gap: 15px;
            margin-top: 15px;
        }
        .card img {
            width: 120px;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
        }
        .delete-btn-small {
            background: #ef4444;
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            display: inline-block;
            margin-top: 5px;
            text-decoration: none;
        }

        /* ===== FULL SCREEN IMAGE ===== */
        #imageOverlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.9);
            z-index: 9999;
        }
        #imageOverlay img {
            max-width: 90%;
            max-height: 85%;
            margin: auto;
            display: block;
            margin-top: 60px;
            border-radius: 10px;
        }
        .back-arrow {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #fff;
            color: #000;
            padding: 6px 12px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
        }

        /* ===== CAMERA BOX ===== */
        #cameraBox {
            display: none;
            text-align: center;
            margin-top: 15px;
        }
        video {
            width: 320px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Prescription Upload</h1>
    <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
</div>

<div class="container">

<!-- ===== UPLOAD (PHONE CAMERA / FILE) ===== -->
<div class="form-section">
    <h2>Upload Prescription</h2>

    <form method="post" enctype="multipart/form-data">
        <input
            type="file"
            name="image"
            accept="image/*"
            capture="environment"
            required
        >
        <br><br>
        <button class="submit-btn" name="upload">Upload</button>
    </form>
</div>

<!-- ===== OPEN CAMERA ===== -->
<div class="form-section">
    <h2>Open Camera</h2>

    <button class="submit-btn" onclick="openCamera()">Open Camera</button>

    <div id="cameraBox">
        <video id="video" autoplay></video><br><br>
        <button class="submit-btn" onclick="takePhoto()">Capture</button>
        <button class="back-btn" onclick="closeCamera()">Back</button>
        <canvas id="canvas" style="display:none;"></canvas>
    </div>
</div>

<!-- ===== IMAGE LIST ===== -->
<div class="form-section">
    <h2>Your Prescriptions</h2>

    <div class="grid">
        <?php while ($row = mysqli_fetch_assoc($images)) { ?>
            <div class="card">
                <img src="../uploads/prescriptions/<?= $row['image'] ?>"
                     onclick="openImage(this.src)">
                <br>
                <a href="?delete=<?= $row['id'] ?>"
                   class="delete-btn-small"
                   onclick="return confirm('Delete this image?')">
                   Delete
                </a>
            </div>
        <?php } ?>
    </div>
</div>

</div>

<!-- ===== FULL SCREEN OVERLAY ===== -->
<div id="imageOverlay">
    <div class="back-arrow" onclick="closeImage()">←</div>
    <img id="bigImage">
</div>

<script>
/* ===== FULL SCREEN IMAGE ===== */
function openImage(src) {
    document.getElementById("bigImage").src = src;
    document.getElementById("imageOverlay").style.display = "block";
}
function closeImage() {
    document.getElementById("imageOverlay").style.display = "none";
}

/* ===== CAMERA ===== */
let stream;

function openCamera() {
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(s => {
            stream = s;
            document.getElementById("cameraBox").style.display = "block";
            document.getElementById("video").srcObject = s;
        })
        .catch(() => alert("Camera permission denied or not supported"));
}

function closeCamera() {
    if (stream) stream.getTracks().forEach(t => t.stop());
    document.getElementById("cameraBox").style.display = "none";
}

function takePhoto() {
    let video = document.getElementById("video");
    let canvas = document.getElementById("canvas");

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext("2d").drawImage(video, 0, 0);

    canvas.toBlob(blob => {
        let file = new File([blob], "camera.png", { type: "image/png" });
        let fd = new FormData();
        fd.append("image", file);
        fd.append("upload", 1);

        fetch("prescription.php", { method: "POST", body: fd })
            .then(() => location.reload());
    });
}
</script>

</body>
</html>