<?php
session_start();

include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$result = $conn->query("SELECT * FROM users");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

    <h1>Manage Users</h1>

    <br>

    <table>

        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){ ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['username']; ?></td>

            <td><?php echo $row['email']; ?></td>

            <td><?php echo $row['role']; ?></td>

            <td>

                <a href="edit_user.php?id=<?php echo $row['id']; ?>">
                    Edit
                </a>

                <a href="delete_user.php?id=<?php echo $row['id']; ?>"
                onclick="return confirm('Are you sure?')">
                    Delete
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="../dashboard/dashboard.php">
        Back to Dashboard
    </a>
    <a href="add_user.php">
    Add User
</a>

</div>

</body>
</html>