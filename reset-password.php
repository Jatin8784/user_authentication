<?php
include "db.php";
$email = $_GET['email'];

if (isset($_POST['reset'])) {
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($con,
        "UPDATE users SET password='$newPassword' WHERE email='$email'");

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Reset Password</h2>

    <form method="POST">
        <input type="password" name="password" placeholder="New Password" required>
        <button name="reset">Update Password</button>
    </form>
</div>

</body>
</html>
