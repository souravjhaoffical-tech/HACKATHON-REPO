<?php
// Manager pages ka common layout: <head> + sidebar + content start.
// Har manager page header.php ki jagah isko include karta hai.
include __DIR__ . '/header.php';

if (!function_exists('fmt_date')) {
    function fmt_date($d) { return $d ? date('d M Y', strtotime($d)) : '-'; }
}

$mgr_nav = [
    'dashboard.php'    => 'Dashboard',
    'employees.php'    => 'Employees',
    'roles.php'        => 'Job Roles',
    'templates.php'    => 'Templates',
    'assign_tasks.php' => 'Assign Tasks',
    'reports.php'      => 'Reports',
];
// Sub-pages apne parent menu ko highlight karte hain
$mgr_parent = [
    'add_employee.php'    => 'employees.php',
    'edit_employee.php'   => 'employees.php',
    'create_template.php' => 'templates.php',
];
$mgr_page   = basename($_SERVER['SCRIPT_NAME']);
$mgr_active = $mgr_parent[$mgr_page] ?? $mgr_page;
?>
<div class="mgr-layout">
    <aside class="mgr-sidebar">
        <a class="mgr-brand" href="dashboard.php">Join<span>Flow</span></a>
        <p class="mgr-brand-sub">Manager Portal</p>

        <nav class="mgr-nav">
            <?php foreach ($mgr_nav as $file => $label): ?>
                <a href="<?= $file ?>"<?= $file === $mgr_active ? ' class="is-active" aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="mgr-user">
            <strong><?= e($_SESSION['user']['name'] ?? 'Manager') ?></strong>
            <small>Manager</small>
            <a href="../logout.php">Logout</a>
        </div>
    </aside>

    <main class="mgr-main">
        <div class="mgr-content">