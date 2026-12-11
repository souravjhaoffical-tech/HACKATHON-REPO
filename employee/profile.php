 
<?php
require_once "../includes/auth_check.php";

include "../includes/header.php";
include "../includes/sidebar.php";

// Logged-in employee details
$user = $_SESSION['user'];
?>

<main class="main-content">

    <section class="dashboard-header">
        <div>
            <h1>My Profile</h1>
            <p>View your personal and employment details.</p>
        </div>
    </section>

    <section class="profile-container">

        <div class="profile-card">

            <div class="profile-avatar">
                <?php
                echo strtoupper(substr($user['name'] ?? 'E', 0, 1));
                ?>
            </div>

            <h2>
                <?php echo htmlspecialchars($user['name'] ?? 'Employee'); ?>
            </h2>

            <p>Employee Account</p>

        </div>

        <div class="profile-details">

            <h2>Personal Information</h2>

            <div class="profile-info">
                <div>
                    <label>Full Name</label>
                    <p>
                        <?php echo htmlspecialchars($user['name'] ?? 'Not Available'); ?>
                    </p>
                </div>

                <div>
                    <label>Email Address</label>
                    <p>
                        <?php echo htmlspecialchars($user['email'] ?? 'Not Available'); ?>
                    </p>
                </div>

                <div>
                    <label>Account Role</label>
                    <p>
                        <?php echo htmlspecialchars($user['role'] ?? 'Employee'); ?>
                    </p>
                </div>

                <div>
                    <label>Account ID</label>
                    <p>
                        <?php echo htmlspecialchars($user['id'] ?? 'Not Available'); ?>
                    </p>
                </div>
            </div>

        </div>

    </section>

</main>

<?php include "../includes/footer.php"; ?>
