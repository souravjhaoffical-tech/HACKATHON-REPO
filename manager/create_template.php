
<?php
require_once '../includes/auth_check.php';
require_role('manager');

// Fetch job roles
$roles = [];

$res = mysqli_query(
    $conn,
    "SELECT id, role_name FROM job_roles ORDER BY role_name"
);

if (!$res) {
    die('Database Error: ' . e(mysqli_error($conn)));
}

while ($r = mysqli_fetch_assoc($res)) {
    $roles[] = $r;
}

include '../includes/manager_header.php';
?>

<div class="page-head">
    <div>
        <h3>Create Template</h3>
        <p class="page-sub">
            Create reusable onboarding tasks for a specific job role.
        </p>
    </div>

    <a class="btn btn-ghost" href="templates.php">
        Back to Templates
    </a>
</div>

<?php if (!$roles): ?>

    <div class="alert alert-info">
        Please <a href="roles.php">add a job role</a> first.
    </div>

<?php else: ?>

<form class="form-card form-wide"
      method="POST"
      action="../actions/save_templates.php">

    <!-- Template Details -->
    <div class="form-grid">

        <label class="field">
            <span>Template Name</span>

            <input
                type="text"
                name="template_name"
                placeholder="e.g. Developer Onboarding"
                maxlength="100"
                required
            >
        </label>

        <label class="field">
            <span>Job Role</span>

            <select name="job_role_id" required>

                <option value="">Select Job Role</option>

                <?php foreach ($roles as $r): ?>

                    <option value="<?= (int)$r['id'] ?>">
                        <?= e($r['role_name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </label>

    </div>

    <!-- Tasks -->
    <div class="field field-full">

        <span>Onboarding Tasks</span>

        <div class="task-table">

            <table>
                <thead>
                    <tr>
                        <th>Task Name</th>
                        <th>Description</th>
                        <th>Due After Joining (Days)</th>
                    </tr>
                </thead>

                <tbody>

                    <?php for ($i = 0; $i < 6; $i++): ?>

                    <tr>

                        <td>
                            <input
                                type="text"
                                name="task_name[]"
                                placeholder="e.g. Laptop setup"
                            >
                        </td>

                        <td>
                            <input
                                type="text"
                                name="description[]"
                                placeholder="Optional details"
                            >
                        </td>

                        <td>
                            <input
                                type="number"
                                name="days_after_joining[]"
                                value="1"
                                min="0"
                            >
                        </td>

                    </tr>

                    <?php endfor; ?>

                </tbody>
            </table>

        </div>

        <small>
            Blank task rows will be ignored.
            Add at least one task before saving.
        </small>

    </div>

    <!-- Buttons -->
    <div class="form-actions">

        <button class="btn" type="submit">
            Save Template
        </button>

        <a class="btn btn-ghost" href="templates.php">
            Cancel
        </a>

    </div>

</form>

<?php endif; ?>

<?php include '../includes/manager_footer.php'; ?>
