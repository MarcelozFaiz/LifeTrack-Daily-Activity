<?php
session_start();
require_once '../config/database.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<h2 class="mb-4 fw-bold text-dark">Diary & Evaluasi Harian</h2>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card card-custom shadow-sm">
            <div class="card-body p-4">
                <form action="../actions/diary_process.php" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold">Tanggal</label>
                            <input type="date" name="diary_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold">Bagaimana mood-mu hari ini?</label>
                            <select name="mood" class="form-select">
                                <option value="Produktivitas Tinggi 🔥">Produktivitas Tinggi 🔥</option>
                                <option value="Biasa Saja 😐">Biasa Saja 😐</option>
                                <option value="Sangat Lelah 😴">Sangat Lelah 😴</option>
                                <option value="Senang 😊">Senang 😊</option>
                                <option value="Galau 😔">Galau 😔</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Cerita / Evaluasi Hari Ini</label>
                        <textarea name="content" class="form-control" rows="4" placeholder="Tulis keluh kesah, progress belajar, atau pencapaianmu hari ini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-info text-white fw-bold px-4 py-2">Simpan Jurnal</button>
                </form>
            </div>
        </div>
    </div>
</div>

<h4 class="mb-3 mt-2 fw-bold text-primary">Jurnal Sebelumnya</h4>
<div class="row">
    <?php
    // Query untuk mengambil data diary berdasarkan user_id, diurutkan dari yang terbaru
    $stmt = $conn->prepare("SELECT * FROM diaries WHERE user_id = ? ORDER BY diary_date DESC, id DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika belum ada jurnal yang ditulis
    if ($result->num_rows == 0) {
        echo "<div class='col-12'><p class='text-muted py-3'>Belum ada jurnal yang ditulis. Yuk, mulai ceritakan harimu!</p></div>";
    }

    // Looping data jurnal dari database
    while ($row = $result->fetch_assoc()) {
        $mood = htmlspecialchars($row['mood']);
        
        // Logika warna badge berdasarkan mood
        $badge_class = 'bg-light text-dark border'; // Default
        if (strpos($mood, 'Tinggi') !== false) $badge_class = 'bg-success text-white';
        else if (strpos($mood, 'Senang') !== false) $badge_class = 'bg-info text-white';
        else if (strpos($mood, 'Lelah') !== false) $badge_class = 'bg-secondary text-white';
        else if (strpos($mood, 'Galau') !== false) $badge_class = 'bg-danger text-white';
        else if (strpos($mood, 'Biasa') !== false) $badge_class = 'bg-warning text-dark';
        ?>
        
        <div class="col-md-6 mb-4">
            <div class="card card-custom h-100 shadow-sm border-0 border-top border-info border-4">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="text-primary fw-bold mb-0">
                            <i class="bi bi-calendar-event me-1"></i> 
                            <?php echo date('d F Y', strtotime($row['diary_date'])); ?>
                        </h6>
                        <span class="badge <?php echo $badge_class; ?> px-2 py-1"><?php echo $mood; ?></span>
                    </div>
                    <hr class="mt-2 mb-3 text-muted">
                    
                    <p class="card-text text-secondary" style="white-space: pre-wrap; flex-grow: 1;"><?php echo htmlspecialchars($row['content']); ?></p>
                    
                    <div class="text-end mt-3 pt-2 border-top">
                        <a href="../actions/diary_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus lembar jurnal ini?');">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </div>

                </div>
            </div>
        </div>
        
    <?php 
    } 
    $stmt->close();
    ?>
</div>

<?php
include '../includes/footer.php';
?>