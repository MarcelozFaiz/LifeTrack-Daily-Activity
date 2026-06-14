<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// --- LOGIKA MENGHITUNG TOTAL HARI INI ---
$stmt_today = $conn->prepare("SELECT 
    SUM(CASE WHEN transaction_type = 'In' THEN amount ELSE 0 END) as total_in,
    SUM(CASE WHEN transaction_type = 'Out' THEN amount ELSE 0 END) as total_out
    FROM finances WHERE user_id = ? AND transaction_date = ?");
$stmt_today->bind_param("is", $user_id, $today);
$stmt_today->execute();
$res_today = $stmt_today->get_result();
$row_today = $res_today->fetch_assoc();

// Gunakan 'null coalescing' (??) agar jika kosong nilainya tetap 0
$today_in = $row_today['total_in'] ?? 0;
$today_out = $row_today['total_out'] ?? 0;
$stmt_today->close();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<style>
@media print {
    /* Sembunyikan sidebar, navbar, form tambah, dan tombol aksi */
    .sidebar, .navbar, .form-tambah, .btn-cetak, .kolom-aksi, .btn-aksi {
        display: none !important;
    }
    /* Buat tabel laporan menjadi lebar penuh */
    .col-md-8 {
        width: 100% !important;
        flex: 0 0 100% !important;
        max-width: 100% !important;
    }
    /* Hilangkan bayangan (shadow) agar lebih rapi di kertas/PDF */
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
    }
    body {
        background-color: #fff !important;
    }
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 fw-bold text-dark">Catatan Keuangan</h2>
    <button onclick="window.print()" class="btn btn-outline-danger fw-bold btn-cetak shadow-sm">
        <i class="bi bi-filetype-pdf"></i> Download PDF
    </button>
</div>

<div class="row">
    <div class="col-md-4 mb-4 form-tambah">
        <div class="card card-custom shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title mb-4 text-primary fw-bold">Tambah Transaksi</h5>
                <form action="../actions/finance_process.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Jenis Transaksi</label>
                        <select name="transaction_type" class="form-select">
                            <option value="Out">Pengeluaran</option>
                            <option value="In">Pemasukan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Nominal (Rp)</label>
                        <input type="number" name="amount" class="form-control" placeholder="Contoh: 50000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Keterangan</label>
                        <input type="text" name="description" class="form-control" placeholder="Contoh: Beli kuota / Makan siang" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-secondary fw-semibold">Tanggal</label>
                        <input type="date" name="transaction_date" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">Catat Keuangan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-custom shadow-sm h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-3 text-primary fw-bold">Riwayat Transaksi Terakhir</h5>
                
                <div class="table-responsive flex-grow-1">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th class="kolom-aksi">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->prepare("SELECT * FROM finances WHERE user_id = ? ORDER BY transaction_date DESC, id DESC");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows == 0) {
                                echo "<tr><td colspan='5' class='text-center text-muted py-4'>Belum ada transaksi dicatat.</td></tr>";
                            }

                            while ($row = $result->fetch_assoc()) {
                                $badge_class = ($row['transaction_type'] == 'In') ? 'bg-success' : 'bg-danger';
                                $type_text = ($row['transaction_type'] == 'In') ? 'Masuk' : 'Keluar';
                                $amount_formatted = 'Rp ' . number_format($row['amount'], 0, ',', '.');
                                ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($row['transaction_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td><span class="badge <?php echo $badge_class; ?>"><?php echo $type_text; ?></span></td>
                                    <td class="fw-semibold"><?php echo $amount_formatted; ?></td>
                                    <td class="kolom-aksi">
                                        <a href="../actions/finance_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger btn-aksi" onclick="return confirm('Yakin ingin menghapus transaksi ini?');">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                            } 
                            $stmt->close();
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 border-top pt-3 d-flex justify-content-between align-items-center bg-light p-3 rounded">
                    <div class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i> Total kalkulasi khusus untuk hari ini (<strong><?php echo date('d M Y'); ?></strong>)
                    </div>
                    <div class="text-end">
                        <div class="mb-1" style="font-size: 0.95rem;">
                            <span class="text-secondary fw-semibold me-3">Pemasukan:</span> 
                            <span class="text-success fw-bold">+ Rp <?php echo number_format($today_in, 0, ',', '.'); ?></span>
                        </div>
                        <div style="font-size: 0.95rem;">
                            <span class="text-secondary fw-semibold me-3">Pengeluaran:</span> 
                            <span class="text-danger fw-bold">- Rp <?php echo number_format($today_out, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>