<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $employee_id = trim($_POST['employee_id']); 
    if (empty($employee_id)) {
        die("No employee_id passed.");
    }

    try {
        require_once __DIR__ . '/../config/db_conn.php';
        $employee_id = $_POST['employee_id'];
        $date = $_POST['date'];
        
        // Convert time inputs to 24-hour format for database storage
        $time_in = !empty($_POST['time_in']) ? date("H:i:s", strtotime($_POST['time_in'])) : null;
        $time_out = !empty($_POST['time_out']) ? date("H:i:s", strtotime($_POST['time_out'])) : null;
        
        $status = $_POST['status'];

        $stmt = $conn->prepare("INSERT INTO attendance (employee_id, date, time_in, time_out, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $employee_id, $date, $time_in, $time_out, $status);
        $stmt->execute();

        header("Location: attendance.php?success=Attendance record added successfully!");
        exit();
    } catch (mysqli_sql_exception $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: attendance.php");
    exit();
}
?>