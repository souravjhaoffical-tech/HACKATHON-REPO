<?php
require_once '../includes/auth_check.php'; require_role('manager');
$emps = mysqli_query($conn, "SELECT e.id,u.name FROM employees e JOIN users u ON u.id=e.user_id");
$tpls = mysqli_query($conn, "SELECT c.id,c.template_name,jr.role_name FROM checklist_templates c JOIN job_roles jr ON jr.id=c.job_role_id");
include '../includes/header.php';
?>
<h3>Assign Template to Employee</h3>
<?php if (isset($_GET['done'])) echo '<p>Tasks assigned!</p>'; ?>
<form method="post" action="../actions/assign_task.php">
    Employee: <select name="employee_id">
        <?php while ($r = mysqli_fetch_assoc($emps)) echo "<option value='{$r['id']}'>" . e($r['name']) . "</option>"; ?>
    </select><br><br>
    Template: <select name="template_id">
        <?php while ($r = mysqli_fetch_assoc($tpls)) echo "<option value='{$r['id']}'>" . e($r['template_name']) . " (" . e($r['role_name']) . ")</option>"; ?>
    </select><br><br>
    <button type="submit">Assign</button>
</form>
<?php include '../includes/footer.php'; ?>