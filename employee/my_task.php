
<?php
require_once "../includes/auth_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<main class="main-content">

    <section class="dashboard-header">
        <div>
            <h1>My Tasks</h1>
            <p>View and manage your onboarding tasks.</p>
        </div>
    </section>

    <section class="task-summary">

        <div class="dashboard-card">
            <h3>Total Tasks</h3>
            <h2>0</h2>
        </div>

        <div class="dashboard-card">
            <h3>Completed</h3>
            <h2>0</h2>
        </div>

        <div class="dashboard-card">
            <h3>Pending</h3>
            <h2>0</h2>
        </div>

    </section>

    <section class="dashboard-section">

        <h2>Assigned Tasks</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Task Name</th>
                        <th>Assigned By</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="5">
                            No tasks assigned yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>

</main>

<?php include "../includes/footer.php"; ?>
