 <?php
require_once '../includes/auth_check.php'; require_role('employee');
$uid = (int)$_SESSION['user']['id'];
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT u.name,u.email,jr.role_name,e.department,e.joining_date
    FROM employees e JOIN users u ON u.id=e.user_id JOIN job_roles jr ON jr.id=e.job_role_id WHERE u.id=$uid"));
include '../includes/header.php';
?>
<h3>My Profile</h3>
<p>Name: <?= e($p['name']) ?></p>
<p>Email: <?= e($p['email']) ?></p>
<p>Role: <?= e($p['role_name']) ?></p>
<p>Department: <?= e($p['department']) ?></p>
<p>Joining Date: <?= e($p['joining_date']) ?></p>
<?php include '../includes/footer.php'; ?>