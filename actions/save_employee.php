
<?php
require_once '../includes/auth_check.php';
require_role('manager');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../manager/add_employee.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$job_role_id = (int)($_POST['job_role_id'] ?? 0);
$department = trim($_POST['department'] ?? '');
$joining_date = trim($_POST['joining_date'] ?? '');

function employee_redirect($status) {
    header('Location: ../manager/add_employee.php?error=' . urlencode($status));
    exit;
}

// Validate fields
if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 8 ||
    $job_role_id <= 0 ||
    $joining_date === ''
) {
    employee_redirect('invalid');
}

// Validate date
$date = DateTime::createFromFormat('!Y-m-d', $joining_date);

if (!$date || $date->format('Y-m-d') !== $joining_date) {
    employee_redirect('invalid');
}

// Check job role
$roleStmt = mysqli_prepare(
    $conn,
    "SELECT id FROM job_roles WHERE id = ?"
);

if (!$roleStmt) {
    employee_redirect('failed');
}

mysqli_stmt_bind_param($roleStmt, "i", $job_role_id);
mysqli_stmt_execute($roleStmt);

$roleResult = mysqli_stmt_get_result($roleStmt);
$validRole = mysqli_fetch_assoc($roleResult);
mysqli_stmt_close($roleStmt);

if (!$validRole) {
    employee_redirect('invalid');
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

if (!$hashedPassword) {
    employee_redirect('failed');
}

// Start transaction
mysqli_begin_transaction($conn);

try {

    // Check duplicate email
    $check = mysqli_prepare(
        $conn,
        "SELECT id FROM users WHERE email = ?"
    );

    if (!$check) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);

    $result = mysqli_stmt_get_result($check);
    $exists = mysqli_num_rows($result) > 0;

    mysqli_stmt_close($check);

    if ($exists) {
        throw new Exception('EMAIL_EXISTS');
    }

    // Insert user account
    $userStmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (name, email, password, role)
         VALUES (?, ?, ?, 'employee')"
    );

    if (!$userStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $userStmt,
        "sss",
        $name,
        $email,
        $hashedPassword
    );

    if (!mysqli_stmt_execute($userStmt)) {
        throw new Exception(mysqli_stmt_error($userStmt));
    }

    $user_id = mysqli_insert_id($conn);
    mysqli_stmt_close($userStmt);

    // Insert employee profile
    $employeeStmt = mysqli_prepare(
        $conn,
        "INSERT INTO employees
        (user_id, job_role_id, department, joining_date)
        VALUES (?, ?, ?, ?)"
    );

    if (!$employeeStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $employeeStmt,
        "iiss",
        $user_id,
        $job_role_id,
        $department,
        $joining_date
    );

    if (!mysqli_stmt_execute($employeeStmt)) {
        throw new Exception(mysqli_stmt_error($employeeStmt));
    }

    mysqli_stmt_close($employeeStmt);

    // Commit both records
    mysqli_commit($conn);

    header('Location: ../manager/add_employee.php?success=1');
    exit;

} catch (Throwable $e) {

    $errorCode = mysqli_errno($conn);
    mysqli_rollback($conn);

    error_log('Employee Save Error: ' . $e->getMessage());

    if ($e->getMessage() === 'EMAIL_EXISTS' || $errorCode === 1062) {
        employee_redirect('exists');
    }

    employee_redirect('failed');
}
