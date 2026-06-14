<?php
session_start();
require_once '../config/database.php';

// Jika belum login, kembalikan ke index
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Cek apakah data dikirim dari form POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Tangkap inputan form
    $title = $_POST['title'] ?? '';
    $category = $_POST['category'] ?? '';
    $deadline = $_POST['deadline'] ?? '';
    $status = 'Belum'; 

    // Cegah input kosong
    if (empty($title) || empty($deadline)) {
        header("Location: ../pages/tasks.php");
        exit;
    }

    // Persiapkan query ke database
    $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, category, deadline, status) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $stmt->bind_param("issss", $user_id, $title, $category, $deadline, $status);
        
        // Jika berhasil dieksekusi, langsung kembali ke halaman tasks.php
        if ($stmt->execute()) {
            header("Location: ../pages/tasks.php");
            exit; 
        } else {
            echo "Error database: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error prepare statement: " . $conn->error;
    }
    
    $conn->close();
} else {
    // Jika diakses langsung tanpa lewat form, kembalikan ke tasks.php
    header("Location: ../pages/tasks.php");
    exit;
}
?>