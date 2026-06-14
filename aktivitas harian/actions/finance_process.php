<?php
session_start();
require_once '../config/database.php';

// Mencegah akses langsung ke file ini jika pengguna belum login
if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak. Anda harus login terlebih dahulu.");
}

// Mengambil ID pengguna dari sesi yang sedang aktif
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Menangkap data dari form di finances.php
    $transaction_type = $_POST['transaction_type'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $transaction_date = $_POST['transaction_date'];

    // Validasi dasar: Nominal tidak boleh 0 atau minus
    if ($amount <= 0) {
        die("Nominal transaksi harus lebih besar dari Rp 0.");
    }

    // Menggunakan Prepared Statement untuk keamanan database
    $stmt = $conn->prepare("INSERT INTO finances (user_id, transaction_type, amount, description, transaction_date) VALUES (?, ?, ?, ?, ?)");
    
    // "isiss" berarti: Integer (user_id), String (type), Integer (amount), String (description), String (date)
    $stmt->bind_param("isiss", $user_id, $transaction_type, $amount, $description, $transaction_date);
    
    if ($stmt->execute()) {
        // Jika berhasil disimpan, arahkan kembali ke halaman Keuangan
        header("Location: ../pages/finances.php?status=success");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
} else {
    // Jika file diakses tidak menggunakan metode POST
    header("Location: ../pages/finances.php");
    exit;
}
?>