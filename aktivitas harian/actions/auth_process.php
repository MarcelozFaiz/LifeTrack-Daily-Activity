<?php
// Memanggil koneksi database (di dalamnya sudah ada session_start())
require_once '../config/database.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// ==========================================
// 1. LOGIKA LOGOUT
// ==========================================
if ($action == 'logout') {
    session_destroy();
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // ==========================================
    // 2. LOGIKA LOGIN
    // ==========================================
    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Mencari user berdasarkan email
        $stmt = $conn->prepare("SELECT id, name, password_hash FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            // Verifikasi password (mencocokkan password input dengan hash di database)
            if (password_verify($password, $row['password_hash'])) {
                // Set sesi jika berhasil login
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['name'];
                
                // Arahkan ke dashboard
                header("Location: ../pages/dashboard.php");
                exit;
            } else {
                echo "<script>alert('Password salah!'); window.location.href='../index.php';</script>";
            }
        } else {
            echo "<script>alert('Email tidak ditemukan!'); window.location.href='../index.php';</script>";
        }
        $stmt->close();
    }

    // ==========================================
    // 3. LOGIKA REGISTER (PENDAFTARAN)
    // ==========================================
    if (isset($_POST['register'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Cek apakah email sudah terdaftar
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            echo "<script>alert('Email sudah digunakan! Silakan gunakan email lain.'); window.location.href='../register.php';</script>";
        } else {
            // Jika email belum ada, hash password dan simpan ke database
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $insert_stmt = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $insert_stmt->bind_param("sss", $name, $email, $hashed_password);

            if ($insert_stmt->execute()) {
                echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location.href='../index.php';</script>";
            } else {
                echo "Error: " . $insert_stmt->error;
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
}
?>