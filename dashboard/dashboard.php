<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
include("../config/db.php");

$id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");

$stmt->bind_param("i",$id);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="dashboard">

    <div class="topbar">

        <h2>User Management System</h2>

        <a href="../auth/logout.php">
            Logout
        </a>

    </div>

    <div class="welcome-section">
        <div class="profile-image">

    <img src="../profile/<?php echo $user['profile_pic']; ?>">

</div>

        <h1>
            Welcome, <?php echo $_SESSION['username']; ?>
        </h1>

        <p>
            Manage users and profile settings easily.
        </p>

    </div>

    <div class="card-container">

        <?php if($_SESSION['role'] == 'admin'){ ?>

<div class="card">

    <h3>Manage Users</h3>

    <p>
        View, edit and delete users.
    </p>

    <a href="../crud/view_users.php">
        Open
    </a>

</div>

<?php } ?>

        <div class="card">

            <h3>Edit Profile</h3>

            <p>
                Upload and update profile picture.
            </p>

            <a href="../profile/edit_profile.php">
                Open
            </a>
            

        </div>

        <?php

        if($_SESSION['role'] == 'admin'){

        ?>

      

        <?php } ?>

    </div>

</div>

</body>
</html>