<?php
require_once '../includes/auth_check.php'; require_role('manager');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../manager/templates.php'); exit; }

$name = trim($_POST['template_name']);
$role = (int)$_POST['job_role_id'];
$s = mysqli_prepare($conn, "INSERT INTO checklist_templates (template_name,job_role_id) VALUES (?,?)");
mysqli_stmt_bind_param($s, 'si', $name, $role);
mysqli_stmt_execute($s);
$tid = mysqli_insert_id($conn);

$ins = mysqli_prepare($conn, "INSERT INTO template_tasks (template_id,task_name,description,owner,days_after_joining) VALUES (?,?,?,?,?)");
foreach ($_POST['task_name'] as $i => $task) {
    $task = trim($task);
    if ($task === '') continue;
    $desc  = $_POST['description'][$i];
    $owner = $_POST['owner'][$i];
    $days  = (int)$_POST['days'][$i];
    mysqli_stmt_bind_param($ins, 'isssi', $tid, $task, $desc, $owner, $days);
    mysqli_stmt_execute($ins);
}
header('Location: ../manager/templates.php');