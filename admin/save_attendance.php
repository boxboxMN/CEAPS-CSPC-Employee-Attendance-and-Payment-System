<?php
echo '<pre>'; print_r($_POST); echo '</pre>';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect POST data
    $id = $_POST['id'];
    $status = $_POST['status'];

    // Convert AM/PM time to 24-hour format with seconds (HH:MM:SS)
    $time_in = date("H:i:s", strtotime($_POST['time_in']));
    $time_out = date("H:i:s", strtotime($_POST['time_out']));

    try {
        require_once __DIR__ . '/../config/db_conn.php';
        // Prepare and execute update
        $stmt = $conn->prepare("
            UPDATE attendance 
            SET time_in = ?,
                time_out = ?,
                status = ?
            WHERE id = ?
        ");
        $stmt->bind_param("ssss", $time_in, $time_out, $status, $id);
        $stmt->execute();

        // Redirect back to attendance page with success message
        header("Location: attendance.php?edit=success");
exit();

    } catch (mysqli_sql_exception $e) {
        die("Error updating record: " . $e->getMessage());
    }
} else {
    // Redirect back if not POST
    header("Location: attendance.php");
    exit();
}