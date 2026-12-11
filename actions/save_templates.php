
<?php
require_once '../includes/auth_check.php';
require_role('manager');

// Only POST request allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../manager/dashboard.php');
    exit;
}

// Get form data
$template_name = trim($_POST['template_name'] ?? '');
$job_role_id = (int)($_POST['job_role_id'] ?? 0);

$task_names = $_POST['task_name'] ?? [];
$descriptions = $_POST['description'] ?? [];
$days = $_POST['days_after_joining'] ?? [];

// Redirect helper
function template_redirect($status) {
    header('Location: ../manager/templates.php?status=' . urlencode($status));
    exit;
}

// Basic validation
if ($template_name === '' || $job_role_id <= 0) {
    template_redirect('invalid');
}

if (!is_array($task_names) || !is_array($descriptions) || !is_array($days)) {
    template_redirect('invalid');
}

// Prepare valid tasks
$tasks = [];

foreach ($task_names as $i => $name) {
    $name = trim((string)$name);

    if ($name === '') {
        continue;
    }

    $description = trim((string)($descriptions[$i] ?? ''));
    $days_after = filter_var(
        $days[$i] ?? 1,
        FILTER_VALIDATE_INT
    );

    if ($days_after === false || $days_after < 0) {
        template_redirect('invalid');
    }

    $tasks[] = [
        'name' => $name,
        'description' => $description,
        'days' => $days_after
    ];
}

// At least one task is required
if (count($tasks) === 0) {
    template_redirect('no_tasks');
}

// Verify job role exists
$roleStmt = mysqli_prepare(
    $conn,
    "SELECT id FROM job_roles WHERE id = ?"
);

if (!$roleStmt) {
    template_redirect('failed');
}

mysqli_stmt_bind_param($roleStmt, "i", $job_role_id);
mysqli_stmt_execute($roleStmt);

$roleResult = mysqli_stmt_get_result($roleStmt);
$role = mysqli_fetch_assoc($roleResult);

mysqli_stmt_close($roleStmt);

if (!$role) {
    template_redirect('invalid');
}

// Start transaction
mysqli_begin_transaction($conn);

try {

    // 1. Insert checklist template
    $templateStmt = mysqli_prepare(
        $conn,
        "INSERT INTO checklist_templates
        (template_name, job_role_id)
        VALUES (?, ?)"
    );

    if (!$templateStmt) {
        throw new Exception('Template query preparation failed');
    }

    mysqli_stmt_bind_param(
        $templateStmt,
        "si",
        $template_name,
        $job_role_id
    );

    if (!mysqli_stmt_execute($templateStmt)) {
        throw new Exception('Template insert failed');
    }

    $template_id = mysqli_insert_id($conn);
    mysqli_stmt_close($templateStmt);

    // 2. Insert all template tasks
    $taskStmt = mysqli_prepare(
        $conn,
        "INSERT INTO template_tasks
        (template_id, task_name, description, days_after_joining)
        VALUES (?, ?, ?, ?)"
    );

    if (!$taskStmt) {
        throw new Exception('Task query preparation failed');
    }

    foreach ($tasks as $task) {

        $task_name = $task['name'];
        $description = $task['description'];
        $days_after = $task['days'];

        mysqli_stmt_bind_param(
            $taskStmt,
            "issi",
            $template_id,
            $task_name,
            $description,
            $days_after
        );

        if (!mysqli_stmt_execute($taskStmt)) {
            throw new Exception('Task insert failed');
        }
    }

    mysqli_stmt_close($taskStmt);

    // Save everything
    mysqli_commit($conn);

    template_redirect('success');

} catch (Throwable $e) {

    mysqli_rollback($conn);

    error_log('Save Template Error: ' . $e->getMessage());

    template_redirect('failed');
}
?>
