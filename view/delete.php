<?php
require_once '../koneksi/connection.php';
session_start();
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $query = $conn->prepare("DELETE FROM tugas WHERE id = ?");
        $query->bind_param("i", $id);
        
        if($query->execute()){
            header("location: task.php?message=Data berhasil dihapus");
        } else {
            echo "Error: " . $query->error;
        }
    } else {
        echo "error";
    }
?>