<?php
require_once '../includes/auth_check.php'; require_role('manager');
$rows = mysqli_query($conn, "SELECT e.id,u.name,u.email,jr.role_name,e.department,e.joining_date,
    COUNT(t.id) total, COALESCE(SUM(t.status='completed'),0) done
    FROM employees e JOIN users u ON u.id=e.user_id JOIN job_roles jr ON jr.id=e.job_role_id
    LEFT JOIN employee_tasks t ON t.employee_id=e.id GROUP BY e.id");
include '../includes/header.php';
?>
<h3>Employees</h3>
<a href="add_employee.php">+ Add Employee</a><br><br>
<table border="1" cellpadding="5">
<tr><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Joining</th><th>Progress</th><th>Action</th></tr>
<?php while ($r = mysqli_fetch_assoc($rows)): ?>
<tr>
    <td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['role_name']) ?></td>
    <td><?= e($r['department']) ?></td><td><?= e($r['joining_date']) ?></td>
    <td><?= $r['done'] ?>/<?= $r['total'] ?></td>
    <td><a href="edit_employee.php?id=<?= $r['id'] ?>">Edit</a></td>
</tr>
<?php endwhile; ?>
</table>
<?php include '../includes/footer.php'; ?>