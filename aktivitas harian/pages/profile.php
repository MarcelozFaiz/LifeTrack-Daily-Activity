<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// --- MENGHITUNG STATISTIK ALA INSTAGRAM ---
$task_count = $conn->query("SELECT COUNT(*) FROM tasks WHERE user_id = $user_id")->fetch_row()[0];
$finance_count = $conn->query("SELECT COUNT(*) FROM finances WHERE user_id = $user_id")->fetch_row()[0];
$diary_count = $conn->query("SELECT COUNT(*) FROM diaries WHERE user_id = $user_id")->fetch_row()[0];

// Tentukan path foto profil
$profile_pic = !empty($user['profile_pic']) ? $user['profile_pic'] : 'default.png';
$foto_path = "../uploads/" . $profile_pic;

if (!file_exists($foto_path) || $profile_pic == 'default.png') {
    $foto_path = "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=4e73df&color=fff&size=150";
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="container-fluid py-4">
    
    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm w-75 mx-auto" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> Profil berhasil diperbarui!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card card-custom border-0 shadow-sm w-75 mx-auto mb-5">
        <div class="card-body p-5">
            <div class="row align-items-center">
                
                <div class="col-md-4 text-center mb-4 mb-md-0">
                    <img src="<?php echo $foto_path; ?>" alt="Foto Profil" class="rounded-circle border border-2 shadow-sm" style="width: 160px; height: 160px; object-fit: cover; padding: 4px; border-color: #dee2e6;">
                </div>
                
                <div class="col-md-8">
                    <div class="d-flex align-items-center mb-3">
                        <h3 class="fw-bold mb-0 me-4 text-dark"><?php echo htmlspecialchars($user['name']); ?></h3>
                        <button class="btn btn-light border border-secondary fw-bold px-3 py-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            Edit Profil
                        </button>
                    </div>
                    
                    <div class="d-flex mb-4">
                        <div class="me-4"><span class="fw-bold fs-5 text-dark"><?php echo $task_count; ?></span> <span class="text-secondary">Tugas</span></div>
                        <div class="me-4"><span class="fw-bold fs-5 text-dark"><?php echo $finance_count; ?></span> <span class="text-secondary">Transaksi</span></div>
                        <div><span class="fw-bold fs-5 text-dark"><?php echo $diary_count; ?></span> <span class="text-secondary">Jurnal</span></div>
                    </div>
                    
                    <div>
                        <p class="mb-1 fw-bold text-dark">
                            <?php echo htmlspecialchars($user['email']); ?> 
                            <?php if(!empty($user['gender'])): ?>
                                <span class="badge bg-secondary ms-1 fw-normal"><?php echo htmlspecialchars($user['gender']); ?></span>
                            <?php endif; ?>
                        </p>
                        <p class="mb-2 text-dark" style="white-space: pre-wrap; font-size: 0.95rem;"><?php echo htmlspecialchars($user['bio'] ?? 'Belum ada bio. Tulis sesuatu tentang dirimu...'); ?></p>
                        
                        <?php if(!empty($user['goals'])): ?>
                            <p class="mb-0 text-primary fw-semibold" style="white-space: pre-wrap; font-size: 0.95rem;"><i class="bi bi-bullseye me-1"></i> Goals: <?php echo htmlspecialchars($user['goals']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            
            <div class="modal-header bg-light border-bottom-0">
                <h5 class="modal-title fw-bold text-dark" id="editProfileModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <form action="../actions/profile_process.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="text-center mb-4">
                        <img id="previewFoto" src="<?php echo $foto_path; ?>" class="rounded-circle mb-3 border shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                        <div>
                            <label for="uploadFoto" class="form-label text-primary fw-bold" style="cursor: pointer; text-decoration: underline;">
                                Ubah Foto Profil
                            </label>
                            <input type="file" name="profile_pic" accept="image/png, image/jpeg, image/jpg" id="uploadFoto" style="display: none;" onchange="previewImage(event)">
                            <br><small class="text-muted" id="fileNameText">Abaikan jika tidak ingin mengubah foto (Maks 2MB).</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fw-semibold">Email</label>
                            <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Jenis Kelamin</label>
                        <select name="gender" class="form-select">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" <?php if(($user['gender'] ?? '') == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                            <option value="Perempuan" <?php if(($user['gender'] ?? '') == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Bio Deskripsi Singkat</label>
                        <textarea name="bio" class="form-control" rows="3" placeholder="Tuliskan bio singkatmu..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary fw-semibold">Goals Pribadi</label>
                        <textarea name="goals" class="form-control" rows="2" placeholder="Apa target terbesarmu saat ini?"><?php echo htmlspecialchars($user['goals'] ?? ''); ?></textarea>
                    </div>

                    <div class="text-end border-top pt-3 mt-4">
                        <button type="button" class="btn btn-light me-2 fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('previewFoto');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
        
        // Memberikan notifikasi kecil bahwa foto sudah berhasil dipilih
        document.getElementById('fileNameText').innerHTML = "<span class='text-success fw-bold'><i class='bi bi-check-circle'></i> Foto siap disimpan!</span>";
    }
</script>

<?php include '../includes/footer.php'; ?>