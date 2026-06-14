<?php
session_start();
require_once '../config/database.php';

// Jika belum login, tendang kembali ke halaman depan
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">AKTIVITAS HARIAN</h2>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card card-custom">
            <div class="card-body p-4">
                <h5 class="card-title mb-4 fw-bold text-primary">Tambah Aktivitas</h5>
                
                <form action="../actions/tasks_process.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Judul Aktivitas</label>
                        <input type="text" name="title" class="form-control" placeholder="Cth: Lari pagi & pull-up" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="Tugas Kuliah">Tugas Kuliah</option>
                            <option value="Organisasi">Organisasi</option>
                            <option value="Persiapan Fisik">Persiapan Fisik</option>
                            <option value="Hal yang ingin dikerjakan">Hal yang ingin dikerjakan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-secondary fw-semibold">Deadline / Tanggal</label>
                        <input type="date" name="deadline" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Simpan Aktivitas</button>
                </form>

            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-custom h-100">
            <div class="card-body p-4">
                <h5 class="card-title mb-4 fw-bold text-primary">Daftar Aktivitas Saat Ini</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-secondary">Judul</th>
                                <th class="text-secondary">Kategori</th>
                                <th class="text-secondary">Tanggal</th>
                                <th class="text-secondary">Status</th>
                                <th class="text-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $user_id = $_SESSION['user_id'];
                            
                            // Mengambil data khusus untuk user yang sedang login
                            $stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY deadline ASC");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            // Jika data kosong
                            if ($result->num_rows == 0) {
                                echo "<tr><td colspan='5' class='text-center text-muted py-4'>Belum ada tugas atau rutinitas yang dicatat.</td></tr>";
                            }

                            // Looping data jika ada
                            while ($row = $result->fetch_assoc()) {
                                $status_class = '';
                                if ($row['status'] == 'Belum') $status_class = 'bg-danger';
                                else if ($row['status'] == 'Sedang Dikerjakan') $status_class = 'bg-warning text-dark';
                                else $status_class = 'bg-success';
                                ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><span class="badge bg-light text-secondary border"><?php echo htmlspecialchars($row['category']); ?></span></td>
                                    <td><?php echo date('d M Y', strtotime($row['deadline'])); ?></td>
                                    <td><span class="badge <?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                                    <td>
                                        <a href="../actions/task_complete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-success" title="Tandai Selesai">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                        
                                        <a href="../actions/task_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus aktivitas ini?');" title="Hapus">
                                            <i class="bi bi-trash"></i>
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
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>