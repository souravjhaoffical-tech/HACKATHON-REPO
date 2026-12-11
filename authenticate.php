<?php
require_once '../config/db.php';
$email = $_POST['email'] ?? '';
$pass  = $_POST['password'] ?? '';
$s = mysqli_prepare($conn, "SELECT id,name,email,role FROM users WHERE email=? AND password=?");
mysqli_stmt_bind_param($s, 'ss', $email, $pass);
mysqli_stmt_execute($s);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if ($user) {
    $_SESSION['user'] = $user;
    header('Location: ../index.php');
} else {
    header('Location: ../login.php?error=1');
}