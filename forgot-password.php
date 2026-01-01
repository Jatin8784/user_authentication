<?php
include "db.php";
$msg = "";

if (isset($_POST['submit'])) {
    $email = $_POST['email'];

    $result = mysqli_query($con, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($result) == 1) {
        header("Location: reset-password.php?email=$email");
        exit;
    } else {
        $msg = "Email not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Forgot Password</h2>

    <?php if ($msg): ?><p class="error"><?= $msg ?></p><?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter registered email" required>
        <button name="submit">Next</button>
    </form>

    <p style="text-align:center;margin-top:10px;">
        <a href="login.php">Back to Login</a>
    </p>
</div>

</body>
</html>
