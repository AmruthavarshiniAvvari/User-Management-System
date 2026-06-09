<?php

session_start();

include("../config/db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");

    $stmt->bind_param("s",$email);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password,$user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin'){

    $message = "Please use Admin Login";

} else {

    $_SESSION['user_id'] = $user['id'];

    $_SESSION['username'] = $user['username'];

    $_SESSION['role'] = $user['role'];

    header("Location: ../dashboard/dashboard.php");
}

        } else {
            echo "Invalid Password";
        }

    } else {
        echo "User Not Found";
    }
}
?>

<form method="POST">

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login">
        Login
    </button>

</form>
<link rel="stylesheet" href="../css/style.css">