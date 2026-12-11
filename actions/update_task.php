<?php
require_once '../includes/auth_check.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../index.php'); exit; }

$tid    = (int)$_POST['task_id'];
$status = $_POST['status'] === 'completed' ? 'completed' : 'pending';
$uid    = (int)$_SESSION['user']['id'];

// employee sirf apna task update kar sakta hai
if ($_SESSION['user']['role'] === 'employee') {
    $ok = mysqli_fetch_row(mysqli_query($conn, "SELECT t.id FROM employee_tasks t JOIN employees e ON e.id=t.employee_id WHERE t.id=$tid AND e.user_id=$uid"));
    if (!$ok) die('Not allowed');
}
$done_at = $status === 'completed' ? date('Y-m-d H:i:s') : null;
$s = mysqli_prepare($conn, "UPDATE employee_tasks SET status=?,completed_at=? WHERE id=?");
mysqli_stmt_bind_param($s, 'ssi', $status, $done_at, $tid);
mysqli_stmt_execute($s);
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));