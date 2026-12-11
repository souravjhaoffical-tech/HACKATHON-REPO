<?php
require_once '../includes/auth_check.php'; require_role('manager');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['role_name'] ?? '') !== '') {
    $s = mysqli_prepare($conn, "INSERT INTO job_roles (role_name) VALUES (?)");
    $name = trim($_POST['role_name']);
    mysqli_stmt_bind_param($s, 's', $name);
    mysqli_stmt_execute($s);
    header('Location: roles.php'); exit;
}
$roles = mysqli_query($conn, "SELECT jr.id,jr.role_name,
    (SELECT COUNT(*) FROM employees e WHERE e.job_role_id=jr.id) emps,
    (SELECT COUNT(*) FROM checklist_templates c WHERE c.job_role_id=jr.id) tpls
    FROM job_roles jr ORDER BY jr.role_name");
include '../includes/manager_header.php';
?>
<div class="page-head">
    <div>
        <h3>Job Roles</h3>
        <p class="page-sub">Roles decide which onboarding checklist a new joiner gets.</p>
    </div>
</div>

<form class="form-card" method="post">
    <label class="field">
        <span>Add a new role</span>
        <div class="inline-form">
            <input type="text" name="role_name" placeholder="e.g. Software Developer" required>
            <button class="btn" type="submit">Add Role</button>
        </div>
    </label>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>Role</th><th>Employees</th><th>Templates</th></tr>
        </thead>
        <tbody>
        <?php $any = false; while ($r = mysqli_fetch_assoc($roles)): $any = true; ?>
            <tr>
                <td class="cell-strong"><?= e($r['role_name']) ?></td>
                <td><?= (int)$r['emps'] ?></td>
                <td><?= (int)$r['tpls'] ?></td>
            </tr>
        <?php endwhile; ?>
        <?php if (!$any): ?>
            <tr><td class="empty" colspan="3">No roles yet. Add your first role above.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/manager_footer.php'; ?>