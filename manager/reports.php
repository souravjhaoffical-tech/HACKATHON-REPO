<?php
require_once '../includes/auth_check.php'; require_role('manager');
$progress = mysqli_query($conn, "SELECT u.name,jr.role_name,COUNT(t.id) total,
    COALESCE(SUM(t.status='completed'),0) done,
    COALESCE(SUM(t.status='pending' AND t.due_date<CURDATE()),0) overdue
    FROM employees e JOIN users u ON u.id=e.user_id JOIN job_roles jr ON jr.id=e.job_role_id
    LEFT JOIN employee_tasks t ON t.employee_id=e.id GROUP BY e.id");
$overdue = mysqli_query($conn, "SELECT u.name,t.task_name,t.owner,t.due_date,DATEDIFF(CURDATE(),t.due_date) late
    FROM employee_tasks t JOIN employees e ON e.id=t.employee_id JOIN users u ON u.id=e.user_id
    WHERE t.status='pending' AND t.due_date<CURDATE() ORDER BY late DESC");
include '../includes/header.php';
?>
<h3>Progress</h3>
<table border="1" cellpadding="5">
<tr><th>Employee</th><th>Role</th><th>Done</th><th>Total</th><th>Progress %</th><th>Overdue</th></tr>
<?php while ($r = mysqli_fetch_assoc($progress)):
    $pct = $r['total'] ? round($r['done'] / $r['total'] * 100) : 0; ?>
<tr><td><?= e($r['name']) ?></td><td><?= e($r['role_name']) ?></td><td><?= $r['done'] ?></td>
    <td><?= $r['total'] ?></td><td><?= $pct ?>%</td><td><?= $r['overdue'] > 0 ? '<b>' . $r['overdue'] . '</b>' : 0 ?></td></tr>
<?php endwhile; ?>
</table>

<h3>Overdue Tasks (Blocked By)</h3>
<table border="1" cellpadding="5">
<tr><th>Employee</th><th>Task</th><th>Due</th><th>Days Late</th><th>Blocked By (Owner)</th></tr>
<?php while ($r = mysqli_fetch_assoc($overdue)): ?>
<tr><td><?= e($r['name']) ?></td><td><b><?= e($r['task_name']) ?></b></td><td><?= e($r['due_date']) ?></td>
    <td><?= $r['late'] ?></td><td><?= e($r['owner']) ?></td></tr>
<?php endwhile; ?>
</table>
<?php include '../includes/footer.php'; ?>