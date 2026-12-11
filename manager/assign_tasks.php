
<?php
require_once '../includes/auth_check.php';
require_role('manager');

// Fetch employees
$emps = [];

$empQuery = "
    SELECT e.id, u.name
    FROM employees e
    INNER JOIN users u ON u.id = e.user_id
    ORDER BY u.name
";

$empResult = mysqli_query($conn, $empQuery);

if (!$empResult) {
    die('Employee Query Error: ' . e(mysqli_error($conn)));
}

while ($r = mysqli_fetch_assoc($empResult)) {
    $emps[] = $r;
}

// Fetch templates
$tpls = [];

$tplQuery = "
    SELECT c.id, c.template_name, jr.role_name
    FROM checklist_templates c
    INNER JOIN job_roles jr ON jr.id = c.job_role_id
    ORDER BY c.template_name
";

$tplResult = mysqli_query($conn, $tplQuery);

if (!$tplResult) {
    die('Template Query Error: ' . e(mysqli_error($conn)));
}

while ($r = mysqli_fetch_assoc($tplResult)) {
    $tpls[] = $r;
}

$status = $_GET['status'] ?? '';

include '../includes/manager_header.php';
?>

<div class="page-head">
    <div>
        <h3>Assign Template to Employee</h3>

        <p class="page-sub">
            Assign an onboarding checklist to an employee.
            Task due dates are calculated from their joining date.
        </p>
    </div>
</div>

<!-- Status Messages -->

<?php if ($status === 'success'): ?>

    <div class="alert alert-success">
        Tasks assigned successfully!
    </div>

<?php elseif ($status === 'invalid'): ?>

    <div class="alert alert-error">
        Please select a valid employee and template.
    </div>

<?php elseif ($status === 'employee_not_found'): ?>

    <div class="alert alert-error">
        Employee not found or joining date is missing.
    </div>

<?php elseif ($status === 'template_not_found'): ?>

    <div class="alert alert-error">
        Selected checklist template was not found.
    </div>

<?php elseif ($status === 'failed'): ?>

    <div class="alert alert-error">
        Task assignment failed. Please try again.
    </div>

<?php endif; ?>


<?php if (!$emps || !$tpls): ?>

    <div class="alert alert-info">

        <?php if (!$emps && !$tpls): ?>

            Please create at least one employee and one checklist template.

        <?php elseif (!$emps): ?>

            Please <a href="add_employee.php">add an employee</a> first.

        <?php else: ?>

            Please <a href="create_template.php">create a checklist template</a> first.

        <?php endif; ?>

    </div>

<?php else: ?>

    <form
        class="form-card"
        method="POST"
        action="../actions/assign_task.php"
    >

        <div class="form-grid">

            <!-- Employee Selection -->
            <label class="field">

                <span>Select Employee</span>

                <select name="employee_id" required>

                    <option value="">Choose Employee</option>

                    <?php foreach ($emps as $r): ?>

                        <option value="<?= (int)$r['id'] ?>">
                            <?= e($r['name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </label>


            <!-- Template Selection -->
            <label class="field">

                <span>Select Checklist Template</span>

                <select name="template_id" required>

                    <option value="">Choose Template</option>

                    <?php foreach ($tpls as $r): ?>

                        <option value="<?= (int)$r['id'] ?>">
                            <?= e($r['template_name']) ?>
                            (<?= e($r['role_name']) ?>)
                        </option>

                    <?php endforeach; ?>

                </select>

            </label>

        </div>

        <div class="form-actions">

            <button class="btn" type="submit">
                Assign Tasks
            </button>

        </div>

    </form>

<?php endif; ?>

<?php include '../includes/manager_footer.php'; ?>
