<?php
require_once 'config/database.php';

$name = "Faiz";
$email = "faiz@mahasiswa.com";
$password = "rahasia123"; // Ini password yang akan kamu gunakan untuk login
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    echo "<h1>Akun berhasil dibuat!</h1>";
    echo "<p>Silakan login menggunakan email: <b>$email</b> dan password: <b>$password</b></p>";
    echo "<a href='index.php'>Klik di sini untuk menuju halaman Login</a>";
} else {
    echo "Gagal membuat akun: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>