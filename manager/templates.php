
<?php
require_once '../includes/auth_check.php';
require_role('manager');

// Fetch all checklist templates
$sql = "
    SELECT
        c.id,
        c.template_name,
        jr.role_name,
        COUNT(t.id) AS total
    FROM checklist_templates c
    INNER JOIN job_roles jr ON jr.id = c.job_role_id
    LEFT JOIN template_tasks t ON t.template_id = c.id
    GROUP BY c.id, c.template_name, jr.role_name
    ORDER BY c.id DESC
";

$rows = mysqli_query($conn, $sql);

if (!$rows) {
    die('Database Error: ' . e(mysqli_error($conn)));
}

$status = $_GET['status'] ?? '';

include '../includes/manager_header.php';
?>

<div class="page-head">
    <div>
        <h3>Checklist Templates</h3>
        <p class="page-sub">
            Create and manage reusable onboarding checklists for different job roles.
        </p>
    </div>

    <a class="btn" href="create_template.php">
        + Create Template
    </a>
</div>

<!-- Status Messages -->
<?php if ($status === 'success'): ?>
    <div class="alert alert-success">
        Checklist template saved successfully!
    </div>

<?php elseif ($status === 'invalid'): ?>
    <div class="alert alert-error">
        Please enter valid template details and select a valid job role.
    </div>

<?php elseif ($status === 'no_tasks'): ?>
    <div class="alert alert-error">
        Please add at least one task to your checklist.
    </div>

<?php elseif ($status === 'failed'): ?>
    <div class="alert alert-error">
        Something went wrong while saving the template. Please try again.
    </div>
<?php endif; ?>

<!-- Templates Table -->
<div class="table-wrap">

    <table>
        <thead>
            <tr>
                <th>Template Name</th>
                <th>Job Role</th>
                <th>Total Tasks</th>
            </tr>
        </thead>

        <tbody>

        <?php if (mysqli_num_rows($rows) > 0): ?>

            <?php while ($r = mysqli_fetch_assoc($rows)): ?>

                <tr>
                    <td class="cell-strong">
                        <?= e($r['template_name']) ?>
                    </td>

                    <td>
                        <span class="badge">
                            <?= e($r['role_name']) ?>
                        </span>
                    </td>

                    <td>
                        <?= (int)$r['total'] ?> Tasks
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td class="empty" colspan="3">
                    No templates found.
                    Click "+ Create Template" to create your first checklist.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>
    </table>

</div>

<?php include '../includes/manager_footer.php'; ?>
