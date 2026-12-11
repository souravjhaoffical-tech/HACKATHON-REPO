
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', '/HACKATHON-REPO/HACKATHON-REPO/');

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect(
    'localhost',
    'root',
    '',
    'joinflow_db'
);

if (!$conn) {
    die('Database Connection Error: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

// Safe HTML output
function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}


// Assign template tasks to an employee
function assign_template($conn, $employee_id, $template_id, $joining_date) {

    // Fetch template tasks
    $sql = "
        SELECT task_name, description, days_after_joining
        FROM template_tasks
        WHERE template_id = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        error_log('Template Select Error: ' . mysqli_error($conn));
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'i', $template_id);

    if (!mysqli_stmt_execute($stmt)) {
        error_log('Template Execute Error: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        mysqli_stmt_close($stmt);
        return false;
    }

    // Prepare employee task insertion
    $insertSql = "
        INSERT INTO employee_tasks
        (employee_id, task_name, description, due_date)
        VALUES (?, ?, ?, ?)
    ";

    $insertStmt = mysqli_prepare($conn, $insertSql);

    if (!$insertStmt) {
        error_log('Employee Task Insert Error: ' . mysqli_error($conn));
        mysqli_stmt_close($stmt);
        return false;
    }

    // Calculate due dates and insert tasks
    while ($task = mysqli_fetch_assoc($result)) {

        $taskName = $task['task_name'];
        $description = $task['description'] ?? '';

        $days = (int)$task['days_after_joining'];

        $date = new DateTime($joining_date);
        $date->modify('+' . $days . ' days');

        $dueDate = $date->format('Y-m-d');

        mysqli_stmt_bind_param(
            $insertStmt,
            'isss',
            $employee_id,
            $taskName,
            $description,
            $dueDate
        );

        if (!mysqli_stmt_execute($insertStmt)) {

            error_log(
                'Employee Task Error: ' .
                mysqli_stmt_error($insertStmt)
            );

            mysqli_stmt_close($insertStmt);
            mysqli_stmt_close($stmt);

            return false;
        }
    }

    mysqli_stmt_close($insertStmt);
    mysqli_stmt_close($stmt);

    return true;
}

?>
