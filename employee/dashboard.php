
<?php
require_once "../includes/auth_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">

    <section class="dashboard-header">
        <div>
            <h1>Welcome to JoinFlow!</h1>
            <p>Here's your employee onboarding overview.</p>
        </div>

        <span class="status-badge">Employee Portal</span>
    </section>

    <section class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Total Tasks</h3>
            <h2>0</h2>
            <p>All assigned tasks</p>
        </div>

        <div class="dashboard-card">
            <h3>Completed Tasks</h3>
            <h2>0</h2>
            <p>Tasks successfully completed</p>
        </div>

        <div class="dashboard-card">
            <h3>Pending Tasks</h3>
            <h2>0</h2>
            <p>Tasks waiting for completion</p>
        </div>

        <div class="dashboard-card">
            <h3>Overdue Tasks</h3>
            <h2>0</h2>
            <p>Tasks past their due date</p>
        </div>

    </section>

    <section class="dashboard-section">
        <h2>Getting Started</h2>
        <p>
            Welcome to your employee onboarding portal.
            You can view your assigned tasks, track your
            progress and manage your profile here.
        </p>

        <a href="my_tasks.php">View My Tasks</a>
    </section>

</main>

<?php include "../includes/footer.php"; ?>
