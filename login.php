<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>JoinFlow Login</title></head>
<body>
<h2>JoinFlow Login</h2>
<?php if (isset($_GET['error'])) echo '<p>Wrong email or password</p>'; ?>
<form method="post" action="auth/authenticate.php">
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>
</body></html>