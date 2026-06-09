<?php
session_start();

include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}







$id = $_SESSION['user_id'];

$message = "";

if(isset($_POST['upload'])){

    $filename = $_FILES['image']['name'];

    $tmpname = $_FILES['image']['tmp_name'];

    $folder = "uploads/" . $filename;

    move_uploaded_file($tmpname, $folder);

    $stmt = $conn->prepare("UPDATE users SET profile_pic=? WHERE id=?");

    $stmt->bind_param("si",$folder,$id);

    if($stmt->execute()){
        $message = "Profile Uploaded Successfully";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Profile</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

    <h1>Edit Profile</h1>

    <br>

    <?php

    if($message != ""){
        echo "<p style='color:green;'>$message</p>";
    }

    ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="file" name="image" required>

        <br><br>

        <button type="submit" name="upload">
            Upload
        </button>

    </form>

    <br>

    <a href="../dashboard/dashboard.php">
        Back to Dashboard
    </a>

</div>

</body>
</html>