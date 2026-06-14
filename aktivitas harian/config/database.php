<?php
// Mengecek apakah sesi sudah aktif. Jika belum, baru panggil session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root"; // Default Laragon
$pass = "";     // Default Laragon
$db   = "lifetrack"; // Pastikan nama database sudah sesuai

// Membuat koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>