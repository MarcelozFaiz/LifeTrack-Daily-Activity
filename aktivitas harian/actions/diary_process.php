<?php
session_start();
require_once '../config/database.php';

// Mencegah akses jika belum login
if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak. Anda harus login terlebih dahulu.");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $diary_date = $_POST['diary_date'];
    $mood = $_POST['mood'];
    $content = $_POST['content'];

    // Menggunakan Prepared Statement untuk menyimpan jurnal
    $stmt = $conn->prepare("INSERT INTO diaries (user_id, diary_date, mood, content) VALUES (?, ?, ?, ?)");
    
    // "isss" berarti: Integer (user_id), String (date), String (mood), String (content)
    $stmt->bind_param("isss", $user_id, $diary_date, $mood, $content);
    
    if ($stmt->execute()) {
        // Jika berhasil, kembali ke halaman Diary
        header("Location: ../pages/diary.php?status=success");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
} else {
    header("Location: ../pages/diary.php");
    exit;
}
?>