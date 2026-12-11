<?php
/**
 * delete_task.php
 * Deletes a task from MySQL using a prepared statement.
 */

require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_tasks.php');
    exit;
}

$taskId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$taskId || $taskId <= 0) {
    $conn->close();
    header('Location: view_tasks.php?msg=error');
    exit;
}

$sql  = 'DELETE FROM tasks WHERE id = ?';
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param('i', $taskId);
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();

    if ($ok) {
        header('Location: view_tasks.php?msg=deleted');
        exit;
    }
} else {
    $conn->close();
}

header('Location: view_tasks.php?msg=error');
exit;
?>
