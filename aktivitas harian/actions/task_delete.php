<?php
session_start();
require_once '../config/database.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Cek apakah ada ID tugas yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Hapus tugas hanya jika milik user yang sedang login
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    
    if ($stmt->execute()) {
        header("Location: ../pages/tasks.php?status=deleted");
    } else {
        echo "Gagal menghapus data: " . $conn->error;
    }
    
    $stmt->close();
} else {
    header("Location: ../pages/tasks.php");
}

$conn->close();
?>