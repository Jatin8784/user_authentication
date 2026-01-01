<?php
include "db.php";
$msg = "";
$registered = false;

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($con, "SELECT id FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $msg = "Email already registered";
    } else {
        mysqli_query(
            $con,
            "INSERT INTO users (name, email, password, role)
             VALUES ('$name', '$email', '$password', 'user')"
        );
        $msg = "Registration successful. You can login now.";
        $registered = true;
    }
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Register</h2>

        <?php if ($msg): ?><p class="error"><?= $msg ?></p><?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="register">Register</button>
        </form>

        <p style="text-align:center;margin-top:10px;">
            <?php if ($registered): ?>
                <a href="login.php"><button class="login">Login</button></a>
            <?php else: ?>
                <a href="login.php" style="color:#4e73df;">Already have an account?</a>
            <?php endif; ?>
        </p>
    </div>

</body>

</html>