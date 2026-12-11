<?php
require_once '../includes/auth_check.php'; require_role('manager');
$roles = [];
$res = mysqli_query($conn, "SELECT * FROM job_roles ORDER BY role_name");
while ($r = mysqli_fetch_assoc($res)) $roles[] = $r;
include '../includes/manager_header.php';
?>
<div class="page-head">
    <div>
        <h3>Create Template</h3>
        <p class="page-sub">Define the tasks a new joiner must complete, who owns each task and when it is due.</p>
    </div>
    <a class="btn btn-ghost" href="templates.php">Back to Templates</a>
</div>

<?php if (!$roles): ?>
    <div class="alert alert-info">Please <a href="roles.php">add a job role</a> first, then create a template for it.</div>
<?php else: ?>
<form class="form-card form-wide" method="post" action="../actions/save_template.php">
    <div class="form-grid">
        <label class="field">
            <span>Template Name</span>
            <input type="text" name="template_name" placeholder="e.g. Developer Onboarding" required>
        </label>
        <label class="field">
            <span>Job Role</span>
            <select name="job_role_id">
                <?php foreach ($roles as $r) echo "<option value='" . (int)$r['id'] . "'>" . e($r['role_name']) . "</option>"; ?>
            </select>
        </label>
    </div>

    <div class="field field-full">
        <span>Tasks</span>
        <div class="task-table">
            <table>
                <thead>
                    <tr><th>Task</th><th>Description</th><th>Owner</th><th>Due (days after joining)</th></tr>
                </thead>
                <tbody>
                <?php for ($i = 0; $i < 6; $i++): ?>
                    <tr>
                        <td><input type="text" name="task_name[]" placeholder="e.g. Laptop setup"></td>
                        <td><input type="text" name="description[]" placeholder="Optional details"></td>
                        <td>
                            <select name="owner[]">
                                <option>Employee</option><option>Manager</option><option>HR</option><option>IT</option>
                            </select>
                        </td>
                        <td><input type="number" name="days[]" value="1" min="0"></td>
                    </tr>
                <?php endfor; ?>
                </tbody>
            </table>
        </div>
        <small>Blank task rows are ignored. The owner is shown as "Blocked By" in reports when a task is overdue.</small>
    </div>

    <div class="form-actions">
        <button class="btn" type="submit">Save Template</button>
        <a class="btn btn-ghost" href="templates.php">Cancel</a>
    </div>
</form>
<?php endif; ?>
<?php include '../includes/manager_footer.php'; ?>