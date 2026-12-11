<?php
require_once '../includes/auth_check.php'; require_role('manager');
$roles = mysqli_query($conn, "SELECT * FROM job_roles");
include '../includes/header.php';
?>
<h3>Add Employee</h3>
<?php if (isset($_GET['error'])) echo '<p>Error: email already exists</p>'; ?>
<form method="post" action="../actions/save_employee.php">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="text" name="password" required><br><br>
    Job Role: <select name="job_role_id" required>
        <?php while ($r = mysqli_fetch_assoc($roles)) echo "<option value='{$r['id']}'>" . e($r['role_name']) . "</option>"; ?>
    </select><br><br>
    Department: <input type="text" name="department"><br><br>
    Joining Date: <input type="date" name="joining_date" value="<?= date('Y-m-d') ?>" required><br><br>
    <button type="submit">Save</button>
</form>
<?php include '../includes/footer.php'; ?>