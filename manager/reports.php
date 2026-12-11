<?php
require_once '../includes/auth_check.php'; require_role('manager');
$progress = mysqli_query($conn, "SELECT u.name,jr.role_name,COUNT(t.id) total,
    COALESCE(SUM(t.status='completed'),0) done,
    COALESCE(SUM(t.status='pending' AND t.due_date<CURDATE()),0) overdue
    FROM employees e JOIN users u ON u.id=e.user_id JOIN job_roles jr ON jr.id=e.job_role_id
    LEFT JOIN employee_tasks t ON t.employee_id=e.id GROUP BY e.id ORDER BY u.name");
$overdue = mysqli_query($conn, "SELECT u.name,t.task_name,t.owner,t.due_date,DATEDIFF(CURDATE(),t.due_date) late
    FROM employee_tasks t JOIN employees e ON e.id=t.employee_id JOIN users u ON u.id=e.user_id
    WHERE t.status='pending' AND t.due_date<CURDATE() ORDER BY late DESC");
include '../includes/manager_header.php';
?>
<div class="page-head">
    <div>
        <h3>Progress</h3>
        <p class="page-sub">How far each employee has come with their onboarding checklist.</p>
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>Employee</th><th>Role</th><th>Done</th><th>Total</th><th>Progress</th><th>Overdue</th></tr>
        </thead>
        <tbody>
        <?php $any = false; while ($r = mysqli_fetch_assoc($progress)): $any = true;
            $pct = $r['total'] ? round($r['done'] / $r['total'] * 100) : 0; ?>
            <tr>
                <td class="cell-strong"><?= e($r['name']) ?></td>
                <td><span class="badge"><?= e($r['role_name']) ?></span></td>
                <td><?= (int)$r['done'] ?></td>
                <td><?= (int)$r['total'] ?></td>
                <td>
                    <div class="progress-cell">
                        <progress<?= $pct >= 100 ? ' class="is-complete"' : '' ?> value="<?= $pct ?>" max="100"></progress>
                        <small><?= $pct ?>%</small>
                    </div>
                </td>
                <td><?= $r['overdue'] > 0 ? '<span class="badge badge-danger">' . (int)$r['overdue'] . ' overdue</span>' : '<span class="badge badge-ok">On track</span>' ?></td>
            </tr>
        <?php endwhile; ?>
        <?php if (!$any): ?>
            <tr><td class="empty" colspan="6">No employees to report on yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="page-head">
    <div>
        <h3>Overdue Tasks (Blocked By)</h3>
        <p class="page-sub">Pending tasks past their due date, and the owner who needs to act.</p>
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>Employee</th><th>Task</th><th>Due</th><th>Days Late</th><th>Blocked By (Owner)</th></tr>
        </thead>
        <tbody>
        <?php $any = false; while ($r = mysqli_fetch_assoc($overdue)): $any = true; ?>
            <tr>
                <td class="cell-strong"><?= e($r['name']) ?></td>
                <td><?= e($r['task_name']) ?></td>
                <td><?= e(fmt_date($r['due_date'])) ?></td>
                <td><span class="badge badge-danger"><?= (int)$r['late'] ?> days</span></td>
                <td><span class="badge badge-owner-<?= e(strtolower($r['owner'])) ?>"><?= e($r['owner']) ?></span></td>
            </tr>
        <?php endwhile; ?>
        <?php if (!$any): ?>
            <tr><td class="empty" colspan="5">No overdue tasks. Everything is on track.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/manager_footer.php'; ?>