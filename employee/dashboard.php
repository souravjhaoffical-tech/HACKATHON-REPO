
<?php
require_once "../includes/auth_check.php";

// Only employees can access this page
require_role('employee');

$user_id = $_SESSION['user']['id'];
$user_name = $_SESSION['user']['name'];

// Default values
$total_tasks = 0;
$completed_tasks = 0;
$pending_tasks = 0;
$overdue_tasks = 0;

// Fetch employee task statistics
$sql = "SELECT
            COUNT(et.id) AS total_tasks,
            SUM(CASE WHEN et.status = 'completed' THEN 1 ELSE 0 END) AS completed_tasks,
            SUM(CASE WHEN et.status = 'pending' THEN 1 ELSE 0 END) AS pending_tasks,
            SUM(CASE WHEN et.status = 'pending'
                AND et.due_date < CURDATE() THEN 1 ELSE 0 END) AS overdue_tasks
        FROM employees e
        LEFT JOIN employee_tasks et ON et.employee_id = e.id
        WHERE e.user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $stats = mysqli_fetch_assoc($result);

    if ($stats) {
        $total_tasks = (int)$stats['total_tasks'];
        $completed_tasks = (int)$stats['completed_tasks'];
        $pending_tasks = (int)$stats['pending_tasks'];
        $overdue_tasks = (int)$stats['overdue_tasks'];
    }

    mysqli_stmt_close($stmt);
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">

    <section class="dashboard-header">
        <div>
            <h1>
                Welcome, <?php echo e($user_name); ?>!
            </h1>
            <p>Here's your employee onboarding overview.</p>
        </div>

        <span class="status-badge">Employee Portal</span>
    </section>

    <section class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Total Tasks</h3>
            <h2><?php echo $total_tasks; ?></h2>
            <p>All assigned tasks</p>
        </div>

        <div class="dashboard-card">
            <h3>Completed Tasks</h3>
            <h2><?php echo $completed_tasks; ?></h2>
            <p>Successfully completed</p>
        </div>

        <div class="dashboard-card">
            <h3>Pending Tasks</h3>
            <h2><?php echo $pending_tasks; ?></h2>
            <p>Waiting for completion</p>
        </div>

        <div class="dashboard-card">
            <h3>Overdue Tasks</h3>
            <h2><?php echo $overdue_tasks; ?></h2>
            <p>Past their due date</p>
        </div>

    </section>

    <section class="dashboard-section">
        <h2>Your Onboarding Progress</h2>

        <?php
        $progress = ($total_tasks > 0)
            ? round(($completed_tasks / $total_tasks) * 100)
            : 0;
        ?>

        <h3><?php echo $progress; ?>% Completed</h3>

        <p>
            <?php echo $completed_tasks; ?> out of
            <?php echo $total_tasks; ?> tasks completed.
        </p>

        <a href="my_tasks.php">View My Tasks</a>
    </section>

</main>

<?php include "../includes/footer.php"; ?>
