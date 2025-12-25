<?php
session_start();
include("../db/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: /meditrack/auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* DELETE USER DATA */
mysqli_query($conn, "DELETE FROM medicines WHERE user_id='$user_id'");
mysqli_query($conn, "DELETE FROM appointments WHERE user_id='$user_id'");
mysqli_query($conn, "DELETE FROM prescriptions WHERE user_id='$user_id'");
mysqli_query($conn, "DELETE FROM users WHERE id='$user_id'");

/* DESTROY SESSION */
session_unset();
session_destroy();

/* 🔥 FINAL REDIRECT — ROOT INDEX */
header("Location: /meditrack/");
exit;