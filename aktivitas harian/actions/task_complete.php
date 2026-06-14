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
    $status_selesai = 'Selesai';

    // Update status menjadi 'Selesai' hanya untuk tugas milik user ini
    $stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $status_selesai, $id, $user_id);
    
    if ($stmt->execute()) {
        header("Location: ../pages/tasks.php?status=completed");
    } else {
        echo "Gagal mengubah status: " . $conn->error;
    }
    
    $stmt->close();
} else {
    header("Location: ../pages/tasks.php");
}

$conn->close();
?>