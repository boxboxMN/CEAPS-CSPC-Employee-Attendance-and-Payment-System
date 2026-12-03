<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        require_once __DIR__ . '/../../config/db_conn.php';
        $employee_id = $_POST['employee_id'];
        $date = $_POST['date'];
        $time_in = $_POST['time_in'];
        $time_out = $_POST['time_out'];
        $status = $_POST['status'];

        $stmt = $conn->prepare("INSERT INTO attendance (employee_id, date, time_in, time_out, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $employee_id, $date, $time_in, $time_out, $status);
        $stmt->execute();

        header("Location: attendance.php?success=1");
        exit();
    } catch (mysqli_sql_exception $e) {
        die("Error: " . $e->getMessage());
    }
}
?>
<?php


