<?php
require_once '../includes/auth_check.php'; require_role('manager');
$emp  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM employees"))[0];
$tpl  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM checklist_templates"))[0];
$pend = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM employee_tasks WHERE status='pending'"))[0];
$over = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM employee_tasks WHERE status='pending' AND due_date<CURDATE()"))[0];
include '../includes/header.php';
?>
<h3>Manager Dashboard</h3>
<ul>
    <li>Total Employees: <?= $emp ?></li>
    <li>Templates: <?= $tpl ?></li>
    <li>Pending Tasks: <?= $pend ?></li>
    <li><b>Overdue Tasks: <?= $over ?></b></li>
</ul>
<?php include '../includes/footer.php'; ?>