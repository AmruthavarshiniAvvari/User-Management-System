<?php

session_start();

include("../config/db.php");

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);

    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");

    $stmt->bind_param("s",$email);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password,$user['password'])){

            if($user['role'] != 'admin'){

                $message = "Only Admin Can Login Here";

            } else {

                $_SESSION['user_id'] = $user['id'];

                $_SESSION['username'] = $user['username'];

                $_SESSION['role'] = $user['role'];

                header("Location: ../dashboard/dashboard.php");
            }

        } else {

            $message = "Invalid Password";
        }

    } else {

        $message = "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Admin Login</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

<form method="POST">

    <h2>Admin Login</h2>

    <?php

    if($message != ""){
        echo "<p>$message</p>";
    }

    ?>

    <input type="email"
    name="email"
    placeholder="Enter Admin Email"
    required>

    <input type="password"
    name="password"
    placeholder="Enter Password"
    required>

    <button type="submit" name="login">
        Login
    </button>

</form>

</div>

</body>
</html>