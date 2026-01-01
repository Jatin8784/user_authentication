<?php
include "db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container dashboard">
        <h2>Welcome <?= $user['name']; ?></h2>
        <p class="role">Logged in as <b><?= ucfirst($user['role']); ?></b></p>
        <a href="logout.php" class="logout">Logout</a>
    </div>


</body>

</html>