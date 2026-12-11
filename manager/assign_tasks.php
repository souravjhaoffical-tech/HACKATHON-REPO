<?php
require_once '../includes/auth_check.php'; require_role('manager');
$emps = [];
$res = mysqli_query($conn, "SELECT e.id,u.name FROM employees e JOIN users u ON u.id=e.user_id ORDER BY u.name");
while ($r = mysqli_fetch_assoc($res)) $emps[] = $r;
$tpls = [];
$res = mysqli_query($conn, "SELECT c.id,c.template_name,jr.role_name FROM checklist_templates c JOIN job_roles jr ON jr.id=c.job_role_id ORDER BY c.template_name");
while ($r = mysqli_fetch_assoc($res)) $tpls[] = $r;
include '../includes/manager_header.php';
?>
<div class="page-head">
    <div>
        <h3>Assign Template to Employee</h3>
        <p class="page-sub">Copy a checklist to an employee. Due dates are calculated from their joining date.</p>
    </div>
</div>

<?php if (isset($_GET['done'])): ?><div class="alert alert-success">Tasks assigned successfully!</div><?php endif; ?>

<?php if (!$emps || !$tpls): ?>
    <div class="alert alert-info">
        You need at least one <a href="employees.php">employee</a> and one <a href="templates.php">template</a> before assigning tasks.
    </div>
<?php else: ?>
<form class="form-card" method="post" action="../actions/assign_task.php">
    <div class="form-grid">
        <label class="field">
            <span>Employee</span>
            <select name="employee_id">
                <?php foreach ($emps as $r) echo "<option value='" . (int)$r['id'] . "'>" . e($r['name']) . "</option>"; ?>
            </select>
        </label>
        <label class="field">
            <span>Template</span>
            <select name="template_id">
                <?php foreach ($tpls as $r) echo "<option value='" . (int)$r['id'] . "'>" . e($r['template_name']) . " (" . e($r['role_name']) . ")</option>"; ?>
            </select>
        </label>
    </div>
    <div class="form-actions">
        <button class="btn" type="submit">Assign Tasks</button>
    </div>
</form>
<?php endif; ?>
<?php include '../includes/manager_footer.php'; ?>