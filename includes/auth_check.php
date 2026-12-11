<?php
require_once __DIR__ . '/../config/db.php';
define('BASE_URL', '/HACKATHON-REPO/HACKATHON-REPO/');
if (!isset($_SESSION['user'])) { header('Location: ' . BASE_URL . 'login.php'); exit; }
function require_role($role) {
    if ($_SESSION['user']['role'] !== $role) { header('Location: ' . BASE_URL . 'login.php'); exit; }
}            