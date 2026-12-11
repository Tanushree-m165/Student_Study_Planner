<?php
/**
 * db_connect.php
 * Connects PHP to the MySQL database using MySQLi.
 */

$db_host = 'localhost';
$db_user = 'root';      // Default XAMPP MySQL user
$db_pass = '';          // Default XAMPP MySQL password (blank)
$db_name = 'student_study_planner';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die(
        'Database connection failed: ' . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8') .
        '. Make sure MySQL is started in XAMPP and database.sql is imported.'
    );
}

$conn->set_charset('utf8mb4');
?>
