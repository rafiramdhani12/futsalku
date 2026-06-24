<?php
// 1. Panggil header dari root via index.php
require 'views/includes/header.php';

// Ambil pesan error dari session jika diset oleh LapanganController
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

// Pastikan data lapangan yang mau diedit itu ada
if (!$lapanganDetail) {
    echo "<div class='container py-5'><div class='alert alert-danger'>Data lapangan tidak ditemukan atau ID tidak valid.</div></div>";
    require 'views/includes/footer.php';
    exit;
}
?>

<div class="container py-5" style="max-width: 600px;">
    <div class="mb-4">
        <a href="index.php?action=lapangan" class="text-decoration-none text-muted fw-semibold">
            <i class="bi bi-arrow-left"></i> Batal & Kembali
        </a>
    </div>

    <div class="card p-4 border-0 shadow-sm rounded-4">
        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Edit Data Lapangan</h3>
            <p class="text-muted small">Perbarui informasi spesifikasi atau ubah status operasional lapangan.</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger py-2 border-0 mb-3" style="border-radius: 10px;">
            <i class="bi bi-exclamation-circle-fill me-2"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=lapangan-edit&id=<?= $lapanganDetail['id_lapangan'] ?>" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Nama Lapangan</label>
                <input type="text" name="nama_lapangan" class="form-control" placeholder="Contoh: Lapangan A" required value="<?= htmlspecialchars($lapanganDetail['nama_lapangan']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Jenis Lapangan</label>
                <select name="jenis_lapangan" class="form-select" required>
                    <option value="Rumput Sintetis" <?= $lapanganDetail['jenis_lapangan'] === 'Rumput Sintetis' ? 'selected' : '' ?>>Rumput Sintetis</option>
                    <option value="Matras Interlock" <?= $lapanganDetail['jenis_lapangan'] === 'Matras Interlock' ? 'selected' : '' ?>>Matras Interlock (Plastik/PP)</option>
                    <option value="Semen/Vinyl" <?= $lapanganDetail['jenis_lapangan'] === 'Semen/Vinyl' ? 'selected' : '' ?>>Semen / Karet Vinyl</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Harga Sewa Per Jam (Rp)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted fw-bold">Rp</span>
                    <input type="number" name="harga_per_jam" class="form-control" placeholder="Contoh: 150000" min="0" required value="<?= htmlspecialchars($lapanganDetail['harga_per_jam']) ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Deskripsi / Fasilitas Tambahan</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi fasilitas..." required><?= htmlspecialchars($lapanganDetail['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Foto Lapangan</label>
                
                <?php 
                $gambarPath = 'public/assets/' . ($lapanganDetail['gambar'] ?? '');
                if (!empty($lapanganDetail['gambar']) && file_exists($gambarPath)): 
                ?>
                    <div class="mb-2" style="width: 120px; height: 80px; overflow: hidden; border-radius: 8px; border: 1px solid #e5e7eb;">
                        <img src="<?= $gambarPath ?>" alt="Preview" style="width:100%; height:100%; object-fit:cover;">
                    </div>
                    <div class="form-text text-muted mb-2" style="font-size: .75rem;">* Biarkan kosong jika tidak ingin mengubah foto saat ini.</div>
                <?php endif; ?>

                <input type="file" name="gambar" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                <div class="form-text" style="font-size: .75rem;">Format yang didukung: PNG, JPG, JPEG, WEBP.</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-dark">Status Operasional</label>
                <select name="status" class="form-select">
                    <option value="tersedia" <?= $lapanganDetail['status'] === 'tersedia' ? 'selected' : '' ?>>Tersedia (Bisa langsung di-booking)</option>
                    <option value="maintenance" <?= $lapanganDetail['status'] === 'maintenance' ? 'selected' : '' ?>>Maintenance (Sedang perbaikan/ditutup)</option>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-warning py-2 fw-bold text-dark shadow-sm" style="border-radius: 10px;">
                    <i class="bi bi-save-fill me-1"></i> Perbarui Data Lapangan
                </button>
            </div>

        </form>
    </div>
</div>

<style>
    .form-control:focus, .form-select:focus {
        border-color: var(--hijau);
        box-shadow: 0 0 0 0.25rem rgba(22, 163, 74, 0.25);
    }
</style>

<?php require 'views/includes/footer.php'; ?>