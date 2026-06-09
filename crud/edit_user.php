<?php

session_start();

include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");

$stmt->bind_param("i",$id);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$message = "";

if(isset($_POST['update'])){

    $username = trim($_POST['username']);
    $username = htmlspecialchars($username);

    $email = trim($_POST['email']);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $update = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");

    $update->bind_param("ssi",$username,$email,$id);

    if($update->execute()){

        header("refresh:1;url=view_users.php");

        $message = "User Updated Successfully";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit User</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

    <form method="POST">

        <h2>Edit User</h2>

        <?php

        if($message != ""){
            echo "<p style='color:green;'>$message</p>";
        }

        ?>

        <input type="text"
        name="username"
        value="<?php echo $user['username']; ?>"
        required>

        <input type="email"
        name="email"
        value="<?php echo $user['email']; ?>"
        required>

        <button type="submit" name="update">
            Update User
        </button>

        <br><br>

        <a href="view_users.php">
            Back
        </a>

    </form>

</div>

</body>
</html>