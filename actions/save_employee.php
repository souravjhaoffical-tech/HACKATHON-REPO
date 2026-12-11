
<?php
<<<<<<< HEAD
// Manager "Create Template" form yahan submit hota hai.
// Pehle template banta hai, phir har non-blank task row template_tasks mein save hoti hai.
require_once '../includes/auth_check.php'; require_role('manager');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../manager/templates.php'); exit; }

$name = trim($_POST['template_name'] ?? '');
$role = (int)($_POST['job_role_id'] ?? 0);
if ($name === '' || !$role) { header('Location: ../manager/create_template.php'); exit; }

$s = mysqli_prepare($conn, "INSERT INTO checklist_templates (template_name,job_role_id) VALUES (?,?)");
mysqli_stmt_bind_param($s, 'si', $name, $role);
mysqli_stmt_execute($s);
$tid = mysqli_insert_id($conn);

$allowed = ['Employee', 'Manager', 'HR', 'IT'];
$tasks   = $_POST['task_name'] ?? [];

$ins = mysqli_prepare($conn, "INSERT INTO template_tasks (template_id,task_name,description,owner,days_after_joining) VALUES (?,?,?,?,?)");
foreach ($tasks as $i => $task) {
    $task = trim($task);
    if ($task === '') continue;                       // khaali row ignore
    $desc  = trim($_POST['description'][$i] ?? '');
    $owner = $_POST['owner'][$i] ?? 'Employee';
    if (!in_array($owner, $allowed, true)) $owner = 'Employee';
    $days  = max(0, (int)($_POST['days'][$i] ?? 1));
    mysqli_stmt_bind_param($ins, 'isssi', $tid, $task, $desc, $owner, $days);
    mysqli_stmt_execute($ins);
}
header('Location: ../manager/templates.php');
exit;
=======

require_once '../includes/auth_check.php';

require_role('manager');

// Only POST requests allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

// Get form values
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$job_role_id = (int)($_POST['job_role_id'] ?? 0);
$department = trim($_POST['department'] ?? '');
$joining_date = trim($_POST['joining_date'] ?? '');

// Redirect helper
function redirect_error($error) {
    header('Location: ../manager/add_employee.php?error=' . urlencode($error));
    exit;
}

// Validate required fields
if (
    $name === '' ||
    $email === '' ||
    $password === '' ||
    $job_role_id <= 0 ||
    $joining_date === ''
) {
    redirect_error('invalid');
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_error('invalid');
}

// Validate password
if (strlen($password) < 8) {
    redirect_error('password');
}

// Validate date
$date = DateTime::createFromFormat('Y-m-d', $joining_date);

if (!$date || $date->format('Y-m-d') !== $joining_date) {
    redirect_error('invalid');
}

// Check if email already exists
$check = mysqli_prepare(
    $conn,
    "SELECT id FROM users WHERE email = ?"
);

mysqli_stmt_bind_param($check, "s", $email);
mysqli_stmt_execute($check);

$checkResult = mysqli_stmt_get_result($check);
$emailExists = mysqli_num_rows($checkResult) > 0;

mysqli_stmt_close($check);

if ($emailExists) {
    redirect_error('exists');
}

// Check whether job role exists
$roleCheck = mysqli_prepare(
    $conn,
    "SELECT id FROM job_roles WHERE id = ?"
);

mysqli_stmt_bind_param($roleCheck, "i", $job_role_id);
mysqli_stmt_execute($roleCheck);

$roleResult = mysqli_stmt_get_result($roleCheck);
$validRole = mysqli_fetch_assoc($roleResult);

mysqli_stmt_close($roleCheck);

if (!$validRole) {
    redirect_error('invalid');
}

// Hash password securely
$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

if ($hashedPassword === false) {
    redirect_error('failed');
}

// Start database transaction
mysqli_begin_transaction($conn);

try {

    // Step 1: Create user account
    $userSql = "
        INSERT INTO users
        (name, email, password, role)
        VALUES (?, ?, ?, 'employee')
    ";

    $userStmt = mysqli_prepare($conn, $userSql);

    if (!$userStmt) {
        throw new Exception('User query preparation failed.');
    }

    mysqli_stmt_bind_param(
        $userStmt,
        "sss",
        $name,
        $email,
        $hashedPassword
    );

    if (!mysqli_stmt_execute($userStmt)) {
        throw new Exception('User account creation failed.');
    }

    $user_id = mysqli_insert_id($conn);

    mysqli_stmt_close($userStmt);


    // Step 2: Create employee profile
    $employeeSql = "
        INSERT INTO employees
        (user_id, job_role_id, department, joining_date)
        VALUES (?, ?, ?, ?)
    ";

    $employeeStmt = mysqli_prepare($conn, $employeeSql);

    if (!$employeeStmt) {
        throw new Exception('Employee query preparation failed.');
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
        throw new Exception('Employee profile creation failed.');
    }

    mysqli_stmt_close($employeeStmt);


    // Step 3: Commit transaction
    mysqli_commit($conn);

    header('Location: ../manager/add_employee.php?success=1');
    exit;

} catch (Throwable $e) {

    mysqli_rollback($conn);

    error_log($e->getMessage());

    // Handle duplicate email safely
    if (mysqli_errno($conn) == 1062) {
        redirect_error('exists');
    }

    redirect_error('failed');
}
>>>>>>> 1373be4044f5b559d63443de94c2ba292ef21de0
