<?php
// ------------------------------------------------------------
// DATABASE CONFIGURATION
// ------------------------------------------------------------
$db_host = "localhost";
$db_user = "root";
$db_pass = "";        // default XAMPP password is empty
$db_name = "semester_project";

// ------------------------------------------------------------
// CREATE CONNECTION
// ------------------------------------------------------------
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// ------------------------------------------------------------
// CHECK CONNECTION
// ------------------------------------------------------------
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// ------------------------------------------------------------
// SET CHARSET (IMPORTANT)
// ------------------------------------------------------------
$conn->set_charset("utf8mb4");

// ✅ Connection successful
?>
