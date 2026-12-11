<?php
if (session_status() === PHP_SESSION_NONE) session_start();
define('BASE_URL', '/HACKATHON-REPO/HACKATHON-REPO/');
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect('localhost', 'root', '', 'joinflow_db');
if (!$conn) die('DB error: ' . mysqli_connect_error());
mysqli_set_charset($conn, 'utf8mb4');

function e($s) { return htmlspecialchars((string)$s); }

// template ke tasks employee ko copy karta hai
function assign_template($conn, $employee_id, $template_id, $joining_date) {
    $s = mysqli_prepare($conn, "SELECT task_name,description,owner,days_after_joining FROM template_tasks WHERE template_id=?");
    mysqli_stmt_bind_param($s, 'i', $template_id);
    mysqli_stmt_execute($s);
    $res = mysqli_stmt_get_result($s);
    $ins = mysqli_prepare($conn, "INSERT INTO employee_tasks (employee_id,task_name,description,owner,due_date) VALUES (?,?,?,?,DATE_ADD(?, INTERVAL ? DAY))");
    while ($t = mysqli_fetch_assoc($res)) {
        mysqli_stmt_bind_param($ins, 'issssi', $employee_id, $t['task_name'], $t['description'], $t['owner'], $joining_date, $t['days_after_joining']);
        mysqli_stmt_execute($ins);
    }
}