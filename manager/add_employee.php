
<?php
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
