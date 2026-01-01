<?php
session_start();

$con = mysqli_connect("localhost", "root", "", "auth_db");

if (!$con) {
    die("Database connection failed");
}
?>
