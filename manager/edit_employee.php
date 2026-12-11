<?php
require_once '../includes/auth_check.php'; require_role('manager');

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$s = mysqli_prepare($conn, "SELECT e.id,e.user_id,e.job_role_id,e.department,e.joining_date,u.name,u.email
    FROM employees e JOIN users u ON u.id=e.user_id WHERE e.id=?");
mysqli_stmt_bind_param($s, 'i', $id);
mysqli_stmt_execute($s);
$emp = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$emp) { header('Location: employees.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emp['name']         = trim($_POST['name'] ?? '');
    $emp['email']        = trim($_POST['email'] ?? '');
    $emp['job_role_id']  = (int)($_POST['job_role_id'] ?? 0);
    $emp['department']   = trim($_POST['department'] ?? '');
    $emp['joining_date'] = $_POST['joining_date'] ?? '';
    $pass                = $_POST['password'] ?? '';

    if ($emp['name'] === '' || $emp['email'] === '' || !$emp['job_role_id'] || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $emp['joining_date'])) {
        $error = 'Please fill in all required fields.';
    } else {
        $c = mysqli_prepare($conn, "SELECT id FROM users WHERE email=? AND id<>?");
        mysqli_stmt_bind_param($c, 'si', $emp['email'], $emp['user_id']);
        mysqli_stmt_execute($c);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($c))) {
            $error = 'Another user already uses this email.';
        }
    }

    if ($error === '') {
        if ($pass !== '') {
            $u = mysqli_prepare($conn, "UPDATE users SET name=?,email=?,password=? WHERE id=?");
            mysqli_stmt_bind_param($u, 'sssi', $emp['name'], $emp['email'], $pass, $emp['user_id']);
        } else {
            $u = mysqli_prepare($conn, "UPDATE users SET name=?,email=? WHERE id=?");
            mysqli_stmt_bind_param($u, 'ssi', $emp['name'], $emp['email'], $emp['user_id']);
        }
        mysqli_stmt_execute($u);

        $p = mysqli_prepare($conn, "UPDATE employees SET job_role_id=?,department=?,joining_date=? WHERE id=?");
        mysqli_stmt_bind_param($p, 'issi', $emp['job_role_id'], $emp['department'], $emp['joining_date'], $id);
        mysqli_stmt_execute($p);

        header('Location: employees.php?updated=1'); exit;
    }
}

$roles = [];
$res = mysqli_query($conn, "SELECT * FROM job_roles ORDER BY role_name");
while ($r = mysqli_fetch_assoc($res)) $roles[] = $r;
include '../includes/manager_header.php';
?>
<div class="page-head">
    <div>
        <h3>Edit Employee</h3>
        <p class="page-sub">Update the details of <?= e($emp['name']) ?>.</p>
    </div>
    <a class="btn btn-ghost" href="employees.php">Back to Employees</a>
</div>

<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<form class="form-card" method="post">
    <input type="hidden" name="id" value="<?= (int)$emp['id'] ?>">
    <div class="form-grid">
        <label class="field">
            <span>Full Name</span>
            <input type="text" name="name" value="<?= e($emp['name']) ?>" required>
        </label>
        <label class="field">
            <span>Email</span>
            <input type="email" name="email" value="<?= e($emp['email']) ?>" required>
        </label>
        <label class="field">
            <span>New Password</span>
            <input type="text" name="password" placeholder="Leave blank to keep current">
        </label>
        <label class="field">
            <span>Job Role</span>
            <select name="job_role_id" required>
                <?php foreach ($roles as $r): ?>
                    <option value="<?= (int)$r['id'] ?>"<?= (int)$r['id'] === (int)$emp['job_role_id'] ? ' selected' : '' ?>><?= e($r['role_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="field">
            <span>Department</span>
            <input type="text" name="department" value="<?= e($emp['department']) ?>">
        </label>
        <label class="field">
            <span>Joining Date</span>
            <input type="date" name="joining_date" value="<?= e($emp['joining_date']) ?>" required>
            <small>Changing this does not move due dates of tasks that are already assigned.</small>
        </label>
    </div>
    <div class="form-actions">
        <button class="btn" type="submit">Save Changes</button>
        <a class="btn btn-ghost" href="employees.php">Cancel</a>
    </div>
</form>
<?php include '../includes/manager_footer.php'; ?>