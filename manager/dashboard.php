<?php
require_once '../includes/auth_check.php'; require_role('manager');
$rows = mysqli_query($conn, "SELECT e.id,u.name,u.email,jr.role_name,e.department,e.joining_date,
    COUNT(t.id) total, COALESCE(SUM(t.status='completed'),0) done
    FROM employees e JOIN users u ON u.id=e.user_id JOIN job_roles jr ON jr.id=e.job_role_id
    LEFT JOIN employee_tasks t ON t.employee_id=e.id GROUP BY e.id ORDER BY u.name");
include '../includes/manager_header.php';
?>
<div class="page-head">
    <div>
        <h3>Employees</h3>
        <p class="page-sub">Everyone in onboarding, with their checklist progress.</p>
    </div>
    <a class="btn" href="add_employee.php">+ Add Employee</a>
</div>

<?php if (isset($_GET['added'])): ?><div class="alert alert-success">Employee added. Checklist tasks for their role were assigned automatically.</div><?php endif; ?>
<?php if (isset($_GET['updated'])): ?><div class="alert alert-success">Employee details updated.</div><?php endif; ?>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Joining</th><th>Progress</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php $any = false; while ($r = mysqli_fetch_assoc($rows)): $any = true;
            $pct = $r['total'] ? round($r['done'] / $r['total'] * 100) : 0; ?>
            <tr>
                <td class="cell-strong"><?= e($r['name']) ?></td>
                <td class="cell-muted"><?= e($r['email']) ?></td>
                <td><span class="badge"><?= e($r['role_name']) ?></span></td>
                <td><?= e($r['department']) ?: '-' ?></td>
                <td><?= e(fmt_date($r['joining_date'])) ?></td>
                <td>
                    <div class="progress-cell">
                        <progress<?= $pct >= 100 ? ' class="is-complete"' : '' ?> value="<?= $pct ?>" max="100"></progress>
                        <small><?= (int)$r['done'] ?>/<?= (int)$r['total'] ?></small>
                    </div>
                </td>
                <td><a class="btn btn-ghost btn-sm" href="edit_employee.php?id=<?= (int)$r['id'] ?>">Edit</a></td>
            </tr>
        <?php endwhile; ?>
        <?php if (!$any): ?>
            <tr><td class="empty" colspan="7">No employees yet. Click "+ Add Employee" to get started.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/manager_footer.php'; ?>