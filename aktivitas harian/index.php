<?php
session_start();

// Jika pengguna sudah login sebelumnya, langsung arahkan ke Dashboard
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
    <title>Login - LifeTrack</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #4e73df; /* Warna utama LifeTrack */
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>

    <div class="card login-card border-0">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">LifeTrack</h3>
                <p class="text-muted">Kelola rutinitas dan keuanganmu</p>
            </div>

            <!-- Form mengarah ke auth_process.php -->
            <form action="actions/auth_process.php" method="POST">
                <div class="mb-3">
                    <label class="form-label text-secondary">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email..." required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 fw-bold py-2">
                    Masuk ke Dashboard
                </button>
            </form>
            
            <div class="text-center mt-4">
                <small class="text-muted">Proyek Portofolio daily activity &copy; 2026 Muhammad Faiz</small>
            </div>
        </div>
    </div>

</body>
</html>