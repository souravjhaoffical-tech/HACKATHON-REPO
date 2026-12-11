
<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';
$selectedRole = $_POST['role'] ?? '';

if (
    $email === '' ||
    $pass === '' ||
    !in_array($selectedRole, ['manager', 'employee'], true)
) {
    header('Location: ../login.php?error=1');
    exit;
}

// Find user by email
$sql = "SELECT id, name, email, password, role
        FROM users
        WHERE email = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

$passwordValid = false;

if ($user) {

    // Support existing plain-text password temporarily
    if (password_verify($pass, $user['password'])) {
        $passwordValid = true;
    } elseif (hash_equals($user['password'], $pass)) {
        $passwordValid = true;

        // Upgrade old plain-text password to secure hash
        $newHash = password_hash($pass, PASSWORD_DEFAULT);

        $update = mysqli_prepare(
            $conn,
            "UPDATE users SET password = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($update, "si", $newHash, $user['id']);
        mysqli_stmt_execute($update);
        mysqli_stmt_close($update);
    }
}

// Verify credentials and selected role
if (
    $user &&
    $passwordValid &&
    $user['role'] === $selectedRole
) {
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role']
    ];

    if ($user['role'] === 'manager') {
        header('Location: ../manager/dashboard.php');
    } else {
        header('Location: ../employee/dashboard.php');
    }

    exit;
}

header('Location: ../login.php?error=1&role=' . urlencode($selectedRole));
exit;
