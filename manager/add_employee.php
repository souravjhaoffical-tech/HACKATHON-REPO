
<?php
<<<<<<< HEAD
require_once '../includes/auth_check.php'; require_role('manager');
$roles = [];
$res = mysqli_query($conn, "SELECT * FROM job_roles ORDER BY role_name");
while ($r = mysqli_fetch_assoc($res)) $roles[] = $r;
include '../includes/manager_header.php';
?>
<div class="page-head">
    <div>
        <h3>Add Employee</h3>
        <p class="page-sub">Create a login for the new joiner. Their role's checklist is assigned automatically.</p>
    </div>
    <a class="btn btn-ghost" href="employees.php">Back to Employees</a>
</div>
 
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error">Could not save the employee. Please check that the email is not already in use and all required fields are filled.</div>
<?php endif; ?>
 
<?php if (!$roles): ?>
    <div class="alert alert-info">Please <a href="roles.php">add a job role</a> first, then come back to add an employee.</div>
<?php else: ?>
<form class="form-card" method="post" action="../actions/save_employee.php">
    <div class="form-grid">
        <label class="field">
            <span>Full Name</span>
            <input type="text" name="name" required>
        </label>
        <label class="field">
            <span>Email</span>
            <input type="email" name="email" required>
        </label>
        <label class="field">
            <span>Password</span>
            <input type="text" name="password" required>
            <small>Share this with the employee for their first login.</small>
        </label>
        <label class="field">
            <span>Job Role</span>
            <select name="job_role_id" required>
                <?php foreach ($roles as $r) echo "<option value='" . (int)$r['id'] . "'>" . e($r['role_name']) . "</option>"; ?>
            </select>
        </label>
        <label class="field">
            <span>Department</span>
            <input type="text" name="department">
        </label>
        <label class="field">
            <span>Joining Date</span>
            <input type="date" name="joining_date" value="<?= date('Y-m-d') ?>" required>
            <small>Task due dates are counted from this date.</small>
        </label>
    </div>
    <div class="form-actions">
        <button class="btn" type="submit">Save Employee</button>
        <a class="btn btn-ghost" href="employees.php">Cancel</a>
    </div>
</form>
<?php endif; ?>
<?php include '../includes/manager_footer.php'; ?>
 
=======
require_once '../includes/auth_check.php';
require_role('manager');

$roles = mysqli_query($conn, "SELECT id, role_name FROM job_roles ORDER BY role_name");

include '../includes/header.php';
?>

<main class="main-content">

    <section class="dashboard-header">
        <div>
            <h1>Add New Employee</h1>
            <p>Create an employee account for JoinFlow.</p>
        </div>
    </section>

    <?php if (isset($_GET['success'])): ?>
        <p style="color:green; margin-bottom:15px;">
            Employee account created successfully!
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p style="color:red; margin-bottom:15px;">
            <?php
            switch ($_GET['error']) {
                case 'exists':
                    echo 'This email is already registered.';
                    break;

                case 'password':
                    echo 'Password must contain at least 8 characters.';
                    break;

                case 'invalid':
                    echo 'Please enter valid employee details.';
                    break;

                default:
                    echo 'Unable to create employee. Please try again.';
            }
            ?>
        </p>
    <?php endif; ?>

    <section class="dashboard-section">

        <form method="POST" action="../actions/save_employee.php">

            <div class="form-group">
                <label>Employee Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Temporary Password</label>
                <input type="password" name="password"
                       minlength="8" required>
            </div>

            <div class="form-group">
                <label>Job Role</label>
                <select name="job_role_id" required>
                    <option value="">Select Job Role</option>

                    <?php while ($r = mysqli_fetch_assoc($roles)): ?>
                        <option value="<?= (int)$r['id'] ?>">
                            <?= e($r['role_name']) ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Department</label>
                <input type="text" name="department">
            </div>

            <div class="form-group">
                <label>Joining Date</label>
                <input type="date" name="joining_date"
                       value="<?= date('Y-m-d') ?>" required>
            </div>

            <button type="submit" class="login-btn">
                Create Employee Account
            </button>

        </form>

    </section>

</main>

<?php include '../includes/footer.php'; ?>
>>>>>>> 1373be4044f5b559d63443de94c2ba292ef21de0
