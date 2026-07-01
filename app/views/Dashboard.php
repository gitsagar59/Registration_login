<?php

session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
require_once "../models/User.php";
$user = new User();
$users = $user->getUsers();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2> Welcome <?= $_SESSION['user']['name']; ?></h2>
    <div>
        <a href="../../logout.php">Logout</a>
    </div>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
        </tr>
    <?php
    while($row = $users->fetch(PDO::FETCH_ASSOC)) {
    ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['name']; ?></td>
        <td><?= $row['email']; ?></td>
        <td><?= $row['mobile']; ?></td>
    </tr>

    <?php
    }
    ?>
    </table>
</body>
</html>