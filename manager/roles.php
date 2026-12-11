<?php
require_once '../includes/auth_check.php'; require_role('manager');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['role_name'] ?? '') !== '') {
    $s = mysqli_prepare($conn, "INSERT INTO job_roles (role_name) VALUES (?)");
    mysqli_stmt_bind_param($s, 's', $_POST['role_name']);
    mysqli_stmt_execute($s);
    header('Location: roles.php'); exit;
}
$roles = mysqli_query($conn, "SELECT * FROM job_roles");
include '../includes/header.php';
?>
<h3>Job Roles</h3>
<form method="post">
    <input type="text" name="role_name" placeholder="New role" required>
    <button type="submit">Add</button>
</form>
<ul>
<?php while ($r = mysqli_fetch_assoc($roles)) echo '<li>' . e($r['role_name']) . '</li>'; ?>
</ul>
<?php include '../includes/footer.php'; ?>