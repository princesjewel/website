<?php
include 'db.php';

// SAFE INPUT
$title = mysqli_real_escape_string($conn, $_POST['title']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

$imageName = "";
$videoName = "";

/* =========================
   IMAGE UPLOAD
========================= */
if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

    $imageTmp = $_FILES['image']['tmp_name'];
    $imageOriginal = $_FILES['image']['name'];
    $imageExt = strtolower(pathinfo($imageOriginal, PATHINFO_EXTENSION));

    // Allowed image types
    $allowedImages = ['jpg','jpeg','png','gif'];

    if(in_array($imageExt, $allowedImages)){

        $imageName = time() . "_img." . $imageExt;

        move_uploaded_file(
            $imageTmp,
            "uploads/images/" . $imageName
        );

    } else {
        echo "Invalid image format!";
        exit;
    }
}

/* =========================
   VIDEO UPLOAD (FIXED)
========================= */
if(isset($_FILES['video']) && $_FILES['video']['error'] == 0){

    $videoTmp = $_FILES['video']['tmp_name'];
    $videoOriginal = $_FILES['video']['name'];
    $videoExt = strtolower(pathinfo($videoOriginal, PATHINFO_EXTENSION));
    $videoSize = $_FILES['video']['size'];

    // Allowed video types
    $allowedVideos = ['mp4'];

    if(!in_array($videoExt, $allowedVideos)){
        echo "Only MP4 videos are allowed!";
        exit;
    }

    // Limit size (e.g. 50MB)
    if($videoSize > 50 * 1024 * 1024){
        echo "Video too large! Max 50MB only.";
        exit;
    }

    // Generate unique name
    $videoName = time() . "_vid." . $videoExt;

    if(!move_uploaded_file($videoTmp, "uploads/videos/" . $videoName)){
        echo "Video upload failed!";
        exit;
    }
}

/* =========================
   INSERT TO DATABASE
========================= */
$sql = "INSERT INTO posts(title, description, image, video)
        VALUES('$title', '$description', '$imageName', '$videoName')";

if(mysqli_query($conn, $sql)){
    header("Location: index.php"); // redirect instead of echo
    exit;
}else{
    echo "Database Error: " . mysqli_error($conn);
}
?>