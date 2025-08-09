<?php
require_once '../koneksi/connection.php';
session_start();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Ambil status sekarang
    $result = $conn->query("SELECT status FROM tugas WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        $newStatus = $row['status'] == 1 ? 0 : 1;
        $conn->query("UPDATE tugas SET status = $newStatus WHERE id = $id");
    }
}

header("Location: task.php");
exit;
?>