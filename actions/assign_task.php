
<?php

require_once '../includes/auth_check.php';
require_role('manager');

// Only POST requests allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../manager/assign_tasks.php');
    exit;
}

// Get form values
$employee_id = (int)($_POST['employee_id'] ?? 0);
$template_id = (int)($_POST['template_id'] ?? 0);

function assign_redirect($status) {
    header(
        'Location: ../manager/assign_tasks.php?status=' .
        urlencode($status)
    );
    exit;
}

// Validate IDs
if ($employee_id <= 0 || $template_id <= 0) {
    assign_redirect('invalid');
}

// Get employee joining date
$employeeStmt = mysqli_prepare(
    $conn,
    "SELECT joining_date FROM employees WHERE id = ?"
);

if (!$employeeStmt) {
    error_log(mysqli_error($conn));
    assign_redirect('failed');
}

mysqli_stmt_bind_param(
    $employeeStmt,
    "i",
    $employee_id
);

mysqli_stmt_execute($employeeStmt);

$employeeResult = mysqli_stmt_get_result($employeeStmt);
$employee = mysqli_fetch_assoc($employeeResult);

mysqli_stmt_close($employeeStmt);

if (!$employee || empty($employee['joining_date'])) {
    assign_redirect('employee_not_found');
}

// Check template exists
$templateStmt = mysqli_prepare(
    $conn,
    "SELECT id FROM checklist_templates WHERE id = ?"
);

if (!$templateStmt) {
    error_log(mysqli_error($conn));
    assign_redirect('failed');
}

mysqli_stmt_bind_param(
    $templateStmt,
    "i",
    $template_id
);

mysqli_stmt_execute($templateStmt);

$templateResult = mysqli_stmt_get_result($templateStmt);
$template = mysqli_fetch_assoc($templateResult);

mysqli_stmt_close($templateStmt);

if (!$template) {
    assign_redirect('template_not_found');
}

// Assign template tasks
mysqli_begin_transaction($conn);

try {

    $success = assign_template(
        $conn,
        $employee_id,
        $template_id,
        $employee['joining_date']
    );

    if (!$success) {
        throw new Exception('Task assignment failed');
    }

    mysqli_commit($conn);

    assign_redirect('success');

} catch (Throwable $e) {

    mysqli_rollback($conn);

    error_log('Assign Task Error: ' . $e->getMessage());

    assign_redirect('failed');
}

?>
