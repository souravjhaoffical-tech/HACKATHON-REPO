<?php
require_once '../includes/auth_check.php'; require_role('manager');
$rows = mysqli_query($conn, "SELECT c.id,c.template_name,jr.role_name,COUNT(t.id) total
    FROM checklist_templates c JOIN job_roles jr ON jr.id=c.job_role_id
    LEFT JOIN template_tasks t ON t.template_id=c.id GROUP BY c.id");
include '../includes/header.php';
?>
<h3>Checklist Templates</h3>
<a href="create_template.php">+ Create Template</a><br><br>
<table border="1" cellpadding="5">
<tr><th>Template</th><th>Role</th><th>Tasks</th></tr>
<?php while ($r = mysqli_fetch_assoc($rows)): ?>
<tr><td><?= e($r['template_name']) ?></td><td><?= e($r['role_name']) ?></td><td><?= $r['total'] ?></td></tr>
<?php endwhile; ?>
</table>
<?php include '../includes/footer.php'; ?>