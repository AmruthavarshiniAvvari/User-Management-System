<?php

include("../config/db.php");

$message = "";

if(isset($_POST['register'])){

    $username = trim($_POST['username']);
    $username = htmlspecialchars($username);

    $email = trim($_POST['email']);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $password = trim($_POST['password']);

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "Invalid Email";
    }
    else{

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $check = $conn->prepare("SELECT * FROM users WHERE email=?");

        $check->bind_param("s",$email);

        $check->execute();

        $result = $check->get_result();

        if($result->num_rows > 0){

            $message = "Email already exists";

        } else {

            $stmt = $conn->prepare("INSERT INTO users(username,email,password)
            VALUES(?,?,?)");

            $stmt->bind_param("sss",$username,$email,$hashed_password);

            if($stmt->execute()){

                header("refresh:2;url=login.php");

                $message = "Registration Successful! Redirecting to Login...";

            } else {

                $message = "Registration Failed";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Register</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

    <form method="POST">

        <h2>Register</h2>

        <?php

        if($message != ""){
            echo "<p style='color:green;'>$message</p>";
        }

        ?>

        <input type="text"
        name="username"
        placeholder="Username"
        required>

        <input type="email"
        name="email"
        placeholder="Email"
        required>

        <input type="password"
        name="password"
        placeholder="Password"
        required>

        <button type="submit" name="register">
            Register
        </button>

        <br><br>

        <a href="login.php">
            Already have an account? Login
        </a>

    </form>

</div>

</body>
</html>