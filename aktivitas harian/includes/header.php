<?php
// Pastikan session sudah berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengambil data foto profil dari database untuk ditampilkan di header
$header_name = 'User';
$header_foto_path = "https://ui-avatars.com/api/?name=User&background=4e73df&color=fff";

if (isset($_SESSION['user_id']) && isset($conn)) {
    $uid = $_SESSION['user_id'];
    $stmt_h = $conn->prepare("SELECT name, profile_pic FROM users WHERE id = ?");
    $stmt_h->bind_param("i", $uid);
    $stmt_h->execute();
    $res_h = $stmt_h->get_result();
    
    if ($row_h = $res_h->fetch_assoc()) {
        $header_name = $row_h['name'];
        $pic = $row_h['profile_pic'] ?? 'default.png';
        $path = "../uploads/" . $pic;
        
        // Cek apakah file foto fisiknya benar-benar ada di folder uploads
        if (file_exists($path) && $pic != 'default.png') {
            $header_foto_path = $path;
        } else {
            // Jika tidak ada foto, tampilkan inisial nama
            $header_foto_path = "https://ui-avatars.com/api/?name=" . urlencode($header_name) . "&background=4e73df&color=fff";
        }
    }
    $stmt_h->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeTrack - Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        .card-custom {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .topbar {
            background-color: #ffffff;
            height: 4.375rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 2rem;
            margin-bottom: 1.5rem;
        }

        /* Hover efek pada menu dropdown profil */
        .profile-link:hover {
            background-color: #f8f9fa;
            border-radius: 50px;
            padding: 2px 10px;
            margin: -2px -10px;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>

    <nav class="topbar w-100">
        
        <div class="dropdown">
            <a href="#" class="profile-link d-flex align-items-center text-decoration-none text-dark dropdown-toggle" id="dropdownProfile" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="fw-bold me-3" style="font-size: 1rem;">
                    Halo, <?php echo htmlspecialchars($header_name); ?>!
                </span>
                <img src="<?php echo $header_foto_path; ?>" alt="Foto Profil" class="rounded-circle shadow-sm" style="width: 45px; height: 45px; object-fit: cover; border: 2px solid #4e73df;">
            </a>
            
            <ul class="dropdown-menu dropdown-menu-end shadow mt-3 border-0" aria-labelledby="dropdownProfile">
                <li>
                    <a class="dropdown-item d-flex align-items-center py-2 fw-semibold text-secondary" href="../pages/profile.php">
                        <i class="bi bi-person-circle me-2 text-primary fs-5"></i> Profil Saya & Edit
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item d-flex align-items-center py-2 fw-semibold text-danger" href="../actions/auth_process.php?action=logout">
                        <i class="bi bi-box-arrow-right me-2 fs-5"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
        
    </nav>

    <div class="d-flex" style="margin-top: -24px;">