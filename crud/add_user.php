<?php

session_start();

include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

if($_SESSION['role'] != 'admin'){
    die("Access Denied");
}

$message = "";

if(isset($_POST['add_user'])){

    $username = trim($_POST['username']);
    $username = htmlspecialchars($username);

    $email = trim($_POST['email']);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $password = trim($_POST['password']);

    $role = $_POST['role'];

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $message = "Invalid Email";

    } else {

        $check = $conn->prepare("SELECT * FROM users WHERE email=?");

        $check->bind_param("s",$email);

        $check->execute();

        $result = $check->get_result();

        if($result->num_rows > 0){

            $message = "Email already exists";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users(username,email,password,role)
            VALUES(?,?,?,?)");

            $stmt->bind_param("ssss",
            $username,
            $email,
            $hashed_password,
            $role);

            if($stmt->execute()){

                header("refresh:1;url=view_users.php");

                $message = "User Added Successfully";

            } else {

                $message = "Failed to Add User";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Add User</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

    <form method="POST">

        <h2>Add User</h2>

        <?php

        if($message != ""){
            echo "<p>$message</p>";
        }

        ?>

        <input type="text"
        name="username"
        placeholder="Enter Username"
        required>

        <input type="email"
        name="email"
        placeholder="Enter Email"
        required>

        <input type="password"
        name="password"
        placeholder="Enter Password"
        required>

        <select name="role" required>

            <option value="">Select Role</option>

            <option value="user">User</option>

            <option value="admin">Admin</option>

        </select>

        <button type="submit" name="add_user">
            Add User
        </button>

        <br><br>

        <a href="view_users.php">
            Back
        </a>

    </form>

</div>

</body>
</html>