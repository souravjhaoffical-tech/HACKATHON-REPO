<?php
require_once '../includes/auth_check.php'; require_role('manager');
$roles = mysqli_query($conn, "SELECT * FROM job_roles");
include '../includes/header.php';
?>
<h3>Create Template</h3>
<form method="post" action="../actions/save_template.php">
    Template Name: <input type="text" name="template_name" required><br><br>
    Job Role: <select name="job_role_id">
        <?php while ($r = mysqli_fetch_assoc($roles)) echo "<option value='{$r['id']}'>" . e($r['role_name']) . "</option>"; ?>
    </select><br><br>
    <table border="1" cellpadding="5">
        <tr><th>Task</th><th>Description</th><th>Owner</th><th>Due (days after joining)</th></tr>
        <?php for ($i = 0; $i < 6; $i++): ?>
        <tr>
            <td><input type="text" name="task_name[]"></td>
            <td><input type="text" name="description[]"></td>
            <td><select name="owner[]">
                <option>Employee</option><option>Manager</option><option>HR</option><option>IT</option>
            </select></td>
            <td><input type="number" name="days[]" value="1" min="0"></td>
        </tr>
        <?php endfor; ?>
    </table><br>
    <button type="submit">Save Template</button>
</form>
<p>Blank task rows ignore ho jayengi.</p>
<?php include '../includes/footer.php'; ?>