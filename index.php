<?php
require_once 'config/db.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
header('Location: ' . ($_SESSION['user']['role'] === 'manager' ? 'manager/dashboard.php' : 'employee/dashboard.php'));
exit();  