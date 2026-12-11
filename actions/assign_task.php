<?php
require_once '../includes/auth_check.php'; require_role('manager');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../manager/assign_tasks.php'); exit; }

$eid = (int)$_POST['employee_id'];
$tid = (int)$_POST['template_id'];
$emp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT joining_date FROM employees WHERE id=$eid"));
if ($emp) assign_template($conn, $eid, $tid, $emp['joining_date']);
header('Location: ../manager/assign_tasks.php?done=1');