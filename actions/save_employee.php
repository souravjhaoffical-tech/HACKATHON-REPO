<?php
// Manager "Create Template" form yahan submit hota hai.
// Pehle template banta hai, phir har non-blank task row template_tasks mein save hoti hai.
require_once '../includes/auth_check.php'; require_role('manager');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../manager/templates.php'); exit; }

$name = trim($_POST['template_name'] ?? '');
$role = (int)($_POST['job_role_id'] ?? 0);
if ($name === '' || !$role) { header('Location: ../manager/create_template.php'); exit; }

$s = mysqli_prepare($conn, "INSERT INTO checklist_templates (template_name,job_role_id) VALUES (?,?)");
mysqli_stmt_bind_param($s, 'si', $name, $role);
mysqli_stmt_execute($s);
$tid = mysqli_insert_id($conn);

$allowed = ['Employee', 'Manager', 'HR', 'IT'];
$tasks   = $_POST['task_name'] ?? [];

$ins = mysqli_prepare($conn, "INSERT INTO template_tasks (template_id,task_name,description,owner,days_after_joining) VALUES (?,?,?,?,?)");
foreach ($tasks as $i => $task) {
    $task = trim($task);
    if ($task === '') continue;                       // khaali row ignore
    $desc  = trim($_POST['description'][$i] ?? '');
    $owner = $_POST['owner'][$i] ?? 'Employee';
    if (!in_array($owner, $allowed, true)) $owner = 'Employee';
    $days  = max(0, (int)($_POST['days'][$i] ?? 1));
    mysqli_stmt_bind_param($ins, 'isssi', $tid, $task, $desc, $owner, $days);
    mysqli_stmt_execute($ins);
}
header('Location: ../manager/templates.php');
exit;