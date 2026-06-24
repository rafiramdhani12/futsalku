<?php
// 1. Panggil header dari root via index.php
require 'views/includes/header.php';

// Ambil pesan error dari session jika diset oleh LapanganController
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>

<div class="container py-5" style="max-width: 600px;">
    <div class="mb-4">
        <a href="index.php?action=lapangan" class="text-decoration-none text-muted fw-semibold">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Lapangan
        </a>
    </div>

    <div class="card p-4 border-0 shadow-sm rounded-4">
        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Tambah Lapangan Baru</h3>
            <p class="text-muted small">Masukkan informasi spesifikasi lapangan futsal baru ke dalam sistem.</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger py-2 border-0 mb-3" style="border-radius: 10px;">
            <i class="bi bi-exclamation-circle-fill me-2"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=lapangan-create" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Nama Lapangan</label>
                <input type="text" name="nama_lapangan" class="form-control" placeholder="Contoh: Lapangan A (Sintetis)" required value="<?= htmlspecialchars($_POST['nama_lapangan'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Jenis Lapangan</label>
                <select name="jenis_lapangan" class="form-select" required>
                    <option value="" disabled selected>-- Pilih Jenis Matras --</option>
                    <option value="Rumput Sintetis" <?= (isset($_POST['jenis_lapangan']) && $_POST['jenis_lapangan'] === 'Rumput Sintetis') ? 'selected' : '' ?>>Rumput Sintetis</option>
                    <option value="Matras Interlock" <?= (isset($_POST['jenis_lapangan']) && $_POST['jenis_lapangan'] === 'Matras Interlock') ? 'selected' : '' ?>>Matras Interlock (Plastik/PP)</option>
                    <option value="Semen/Vinyl" <?= (isset($_POST['jenis_lapangan']) && $_POST['jenis_lapangan'] === 'Semen/Vinyl') ? 'selected' : '' ?>>Semen / Karet Vinyl</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Harga Sewa Per Jam (Rp)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted fw-bold">Rp</span>
                    <input type="number" name="harga_per_jam" class="form-control" placeholder="Contoh: 150000" min="0" required value="<?= htmlspecialchars($_POST['harga_per_jam'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Deskripsi / Fasilitas Tambahan</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Contoh: Dekat pintu masuk, sirkulasi udara bagus, free air mineral 1 botol." required><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-dark">Foto Lapangan <span class="text-muted fw-normal">(Opsional)</span></label>
                <input type="file" name="gambar" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                <div class="form-text" style="font-size: .75rem;">Format yang didukung: PNG, JPG, JPEG, WEBP.</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-dark">Status Awal</label>
                <select name="status" class="form-select">
                    <option value="tersedia" selected>Tersedia (Bisa langsung di-booking)</option>
                    <option value="maintenance">Maintenance (Sedang perbaikan)</option>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-hijau py-2 fw-bold shadow-sm" style="border-radius: 10px;">
                    <i class="bi bi-plus-circle-fill me-1"></i> Simpan Data Lapangan
                </button>
            </div>

        </form>
    </div>
</div>

<style>
    /* Mengikuti standar styling input global */
    .form-control:focus, .form-select:focus {
        border-color: var(--hijau);
        box-shadow: 0 0 0 0.25rem rgba(22, 163, 74, 0.25);
    }
</style>

<?php require 'views/includes/footer.php'; ?>