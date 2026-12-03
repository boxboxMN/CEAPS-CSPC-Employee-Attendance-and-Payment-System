<?php
require_once __DIR__ . '/../../config/db_conn.php';

// Get the ID from the URL
$id = $_GET['id'] ?? null;

// If ID is set, delete the attendance record
if ($id) {
    $stmt = $conn->prepare("DELETE FROM attendance WHERE id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
}

// Redirect back to attendance page
header("Location: attendance.php?message=Record+deleted+successfully");
exit();
