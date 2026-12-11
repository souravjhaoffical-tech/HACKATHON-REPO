
<?php
require_once 'config/db.php';

$error = isset($_GET['error']);
$selectedRole = $_GET['role'] ?? 'employee';

if (!in_array($selectedRole, ['manager', 'employee'], true)) {
    $selectedRole = 'employee';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoinFlow | Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            background: #fff;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand h1 {
            color: #4f46e5;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .brand p {
            color: #64748b;
            font-size: 14px;
        }

        .role-switch {
            display: flex;
            gap: 10px;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .role-switch a {
            flex: 1;
            text-align: center;
            text-decoration: none;
            padding: 12px 5px;
            border-radius: 8px;
            color: #64748b;
            font-weight: bold;
            font-size: 14px;
        }

        .role-switch a.active {
            background: #4f46e5;
            color: white;
        }

        .login-heading {
            margin-bottom: 22px;
        }

        .login-heading h2 {
            color: #1e293b;
            font-size: 22px;
            margin-bottom: 7px;
        }

        .login-heading p {
            color: #64748b;
            font-size: 14px;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
        }

        .login-btn:hover {
            background: #4338ca;
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="brand">
        <h1>JoinFlow</h1>
        <p>Employee Onboarding Management System</p>
    </div>

    <div class="role-switch">
        <a href="login.php?role=manager"
           class="<?php echo $selectedRole === 'manager' ? 'active' : ''; ?>">
            Manager
        </a>

        <a href="login.php?role=employee"
           class="<?php echo $selectedRole === 'employee' ? 'active' : ''; ?>">
            Employee
        </a>
    </div>

    <div class="login-heading">
        <h2>
            <?php echo $selectedRole === 'manager'
                ? 'Manager Login'
                : 'Employee Login'; ?>
        </h2>

        <p>
            <?php echo $selectedRole === 'manager'
                ? 'Access your manager dashboard.'
                : 'Access your employee portal.'; ?>
        </p>
    </div>

    <?php if ($error): ?>
        <div class="error">
            Invalid email or password. Please try again.
        </div>
    <?php endif; ?>

    <form method="POST" action="auth/authenticate.php">

        <input type="hidden" name="role"
               value="<?php echo htmlspecialchars($selectedRole); ?>">

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Enter your password" required>
        </div>

        <button type="submit" class="login-btn">
            Login to <?php echo ucfirst($selectedRole); ?> Portal
        </button>

    </form>

    <div class="footer-text">
        &copy; <?php echo date('Y'); ?> JoinFlow. All Rights Reserved.
    </div>

</div>

</body>
</html>
