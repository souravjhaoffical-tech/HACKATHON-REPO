<?php
// Manager "Assign Tasks" form yahan submit hota hai.
// Template ke saare tasks employee ko copy hote hain (due date = joining date + days).
require_once '../includes/auth_check.php'; require_role('manager');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../manager/assign_tasks.php'); exit; }

$eid = (int)($_POST['employee_id'] ?? 0);
$tid = (int)($_POST['template_id'] ?? 0);

// employee ki joining date nikalo
$s = mysqli_prepare($conn, "SELECT joining_date FROM employees WHERE id=?");
mysqli_stmt_bind_param($s, 'i', $eid);
mysqli_stmt_execute($s);
$emp = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

// template sach mein exist karta hai?
$c = mysqli_prepare($conn, "SELECT id FROM checklist_templates WHERE id=?");
mysqli_stmt_bind_param($c, 'i', $tid);
mysqli_stmt_execute($c);
$tpl = mysqli_fetch_assoc(mysqli_stmt_get_result($c));

if ($emp && $tpl) {
    assign_template($conn, $eid, $tid, $emp['joining_date']);
    header('Location: ../manager/assign_tasks.php?done=1');
} else {
    header('Location: ../manager/assign_tasks.php');
}
exit;