<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: pages/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - LifeTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #4e73df;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            width: 100%;
            max-width: 450px;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>

    <div class="card login-card border-0">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">Buat Akun Baru</h3>
                <p class="text-muted">Mulai kelola rutinitasmu hari ini</p>
            </div>

            <!-- Form mengarah ke auth_process.php -->
            <form action="actions/auth_process.php" method="POST">
                <div class="mb-3">
                    <label class="form-label text-secondary">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Muhammad Faiz" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary">Alamat Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email..." required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Buat password..." required>
                </div>
                <button type="submit" name="register" class="btn btn-success w-100 fw-bold py-2 mb-3">
                    Daftar Sekarang
                </button>
            </form>
            
            <div class="text-center">
                <p class="text-muted mb-0">Sudah punya akun? <a href="index.php" class="text-primary text-decoration-none fw-bold">Login di sini</a></p>
            </div>
        </div>
    </div>

</body>
</html>