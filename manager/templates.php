<?php
require_once '../includes/auth_check.php'; require_role('manager');
$rows = mysqli_query($conn, "SELECT c.id,c.template_name,jr.role_name,COUNT(t.id) total
    FROM checklist_templates c JOIN job_roles jr ON jr.id=c.job_role_id
    LEFT JOIN template_tasks t ON t.template_id=c.id GROUP BY c.id ORDER BY c.template_name");
include '../includes/manager_header.php';
?>
<div class="page-head">
    <div>
        <h3>Checklist Templates</h3>
        <p class="page-sub">Reusable onboarding checklists, one or more per job role.</p>
    </div>
    <a class="btn" href="create_template.php">+ Create Template</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>Template</th><th>Role</th><th>Tasks</th></tr>
        </thead>
        <tbody>
        <?php $any = false; while ($r = mysqli_fetch_assoc($rows)): $any = true; ?>
            <tr>
                <td class="cell-strong"><?= e($r['template_name']) ?></td>
                <td><span class="badge"><?= e($r['role_name']) ?></span></td>
                <td><?= (int)$r['total'] ?> tasks</td>
            </tr>
        <?php endwhile; ?>
        <?php if (!$any): ?>
            <tr><td class="empty" colspan="3">No templates yet. Click "+ Create Template" to build your first checklist.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/manager_footer.php'; ?>