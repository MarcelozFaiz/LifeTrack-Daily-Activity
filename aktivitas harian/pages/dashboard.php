<?php
session_start();
require_once '../config/database.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// 1. Query Sisa Saldo (Total Pemasukan - Total Pengeluaran)
$saldo = 0;
$stmt_finance = $conn->prepare("SELECT 
    SUM(CASE WHEN transaction_type = 'In' THEN amount ELSE 0 END) as total_in,
    SUM(CASE WHEN transaction_type = 'Out' THEN amount ELSE 0 END) as total_out
    FROM finances WHERE user_id = ?");
$stmt_finance->bind_param("i", $user_id);
$stmt_finance->execute();
$res_finance = $stmt_finance->get_result();
if ($row_finance = $res_finance->fetch_assoc()) {
    $saldo = $row_finance['total_in'] - $row_finance['total_out'];
}
$stmt_finance->close();

// 2. Query Tugas Pending (Status: Belum & Sedang Dikerjakan)
$tugas_pending = 0;
$stmt_task = $conn->prepare("SELECT COUNT(id) as pending_count FROM tasks WHERE user_id = ? AND status != 'Selesai'");
$stmt_task->bind_param("i", $user_id);
$stmt_task->execute();
$res_task = $stmt_task->get_result();
if ($row_task = $res_task->fetch_assoc()) {
    $tugas_pending = $row_task['pending_count'];
}
$stmt_task->close();

// 3. Query Mood Hari Ini dari tabel diaries
$mood_hari_ini = "Belum diisi ✍️";
$stmt_mood = $conn->prepare("SELECT mood FROM diaries WHERE user_id = ? AND diary_date = ? LIMIT 1");
$stmt_mood->bind_param("is", $user_id, $today);
$stmt_mood->execute();
$res_mood = $stmt_mood->get_result();
if ($row_mood = $res_mood->fetch_assoc()) {
    $mood_hari_ini = $row_mood['mood'];
}
$stmt_mood->close();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard</h2>
    <span class="text-muted fw-bold"><?php echo date('d M Y'); ?></span>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card card-custom h-100 border-start border-primary border-4">
            <div class="card-body">
                <div class="text-xs fw-bold text-primary text-uppercase mb-1">Sisa Saldo</div>
                <div class="h5 mb-0 fw-bold text-gray-800">
                    Rp <?php echo number_format($saldo, 0, ',', '.'); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card card-custom h-100 border-start border-warning border-4">
            <div class="card-body">
                <div class="text-xs fw-bold text-warning text-uppercase mb-1">Tugas & Rutinitas Pending</div>
                <div class="h5 mb-0 fw-bold text-gray-800">
                    <?php echo $tugas_pending; ?> Aktivitas
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card card-custom h-100 border-start border-info border-4">
            <div class="card-body">
                <div class="text-xs fw-bold text-info text-uppercase mb-1">Mood Hari Ini</div>
                <div class="h5 mb-0 fw-bold text-gray-800" style="font-size: 1.1rem;">
                    <?php echo htmlspecialchars($mood_hari_ini); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header bg-white fw-bold text-primary">
                <i class="bi bi-clock-history me-1"></i> Aktivitas Terbaru
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php
                    // 4. Query untuk menampilkan 5 aktivitas/tugas terbaru
                    $stmt_recent = $conn->prepare("SELECT title, category, status FROM tasks WHERE user_id = ? ORDER BY id DESC LIMIT 5");
                    $stmt_recent->bind_param("i", $user_id);
                    $stmt_recent->execute();
                    $res_recent = $stmt_recent->get_result();

                    if ($res_recent->num_rows > 0) {
                        while ($row = $res_recent->fetch_assoc()) {
                            $badge_color = 'bg-secondary';
                            if ($row['status'] == 'Belum') $badge_color = 'bg-danger';
                            elseif ($row['status'] == 'Sedang Dikerjakan') $badge_color = 'bg-warning text-dark';
                            elseif ($row['status'] == 'Selesai') $badge_color = 'bg-success';
                            
                            echo "<li class='list-group-item d-flex justify-content-between align-items-center px-0'>";
                            echo "<div><strong>" . htmlspecialchars($row['title']) . "</strong> <br><small class='text-muted'>" . htmlspecialchars($row['category']) . "</small></div>";
                            echo "<span class='badge {$badge_color} rounded-pill'>" . htmlspecialchars($row['status']) . "</span>";
                            echo "</li>";
                        }
                    } else {
                        echo "<p class='text-muted mb-0'>Belum ada aktivitas yang ditambahkan. Yuk, mulai catat rutinitasmu!</p>";
                    }
                    $stmt_recent->close();
                    ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>