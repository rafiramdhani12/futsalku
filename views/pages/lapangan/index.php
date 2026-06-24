<?php 
// 1. Panggil header dari root via index.php
require 'views/includes/header.php'; 

// Fungsi pembantu format rupiah (jika belum ada secara global)
if (!function_exists('formatRupiah')) {
    function formatRupiah($angka) {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}
?>

<div class="container py-5">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Pilih Lapangan</div>
            <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Daftar Lapangan Futsal</h2>
        </div>
        
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="index.php?action=lapangan-create" class="btn btn-success fw-bold px-3 py-2 shadow-sm" style="border-radius: 8px;">
            <i class="bi bi-plus-lg"></i> Tambah Lapangan
        </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php if (!empty($lapangan)): ?>
            <?php foreach ($lapangan as $l): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0" style="border-radius: 14px; overflow: hidden;">
                    
                    <div style="height: 180px; overflow: hidden; position: relative; background: #f3f4f6;">
                        <?php if (!empty($l['gambar']) && file_exists('public/assets/' . $l['gambar'])): ?>
                            <img src="public/assets/<?= htmlspecialchars($l['gambar']) ?>" 
                                 alt="<?= htmlspecialchars($l['nama_lapangan']) ?>" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div style="background: linear-gradient(135deg, <?= $l['status'] === 'tersedia' ? '#dcfce7, #bbf7d0' : '#fee2e2, #fecaca' ?>); height:100%; display:flex; align-items:center; justify-content:center; font-size:3.5rem;">
                                ⚽
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="mb-0 text-dark" style="font-weight:700;"><?= htmlspecialchars($l['nama_lapangan']) ?></h5>
                                <span class="badge bg-<?= $l['status'] === 'tersedia' ? 'success' : 'danger' ?>-subtle text-<?= $l['status'] === 'tersedia' ? 'success' : 'danger' ?> px-2 py-1 rounded fw-bold text-uppercase" style="font-size: 0.7rem;">
                                    <?= $l['status'] === 'tersedia' ? 'Tersedia' : 'Maintenance' ?>
                                </span>
                            </div>
                            <div class="mb-2" style="font-size:.85rem; color:var(--teks-soft);">
                                <i class="bi bi-grid-3x3-gap me-1"></i><?= htmlspecialchars($l['jenis_lapangan']) ?>
                            </div>
                            <p style="font-size:.88rem; color:var(--teks-soft); min-height:42px;"><?= htmlspecialchars($l['deskripsi'] ?? 'Lapangan futsal berkualitas.') ?></p>
                        </div>
                        
                        <div>
                            <hr style="border-color:var(--border);">
                            
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span style="font-size:1.15rem; font-weight:800; color:var(--hijau);"><?= formatRupiah($l['harga_per_jam']) ?><span style="font-size:.75rem; color:var(--teks-soft); font-weight: normal;">/jam</span></span>
                                    <div class="btn-group">
                                        <a href="index.php?action=lapangan-edit&id=<?= $l['id_lapangan'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil-square"></i></a>
                                        <a href="index.php?action=lapangan-delete&id=<?= $l['id_lapangan'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus lapangan ini?')"><i class="bi bi-trash"></i></a>
                                    </div>
                                </div>
                                
                            <?php else: ?>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span style="font-size:1.25rem; font-weight:800; color:var(--hijau);"><?= formatRupiah($l['harga_per_jam']) ?></span>
                                        <span style="font-size:.8rem; color:var(--teks-soft);">/jam</span>
                                    </div>
                                    <?php if ($l['status'] === 'tersedia'): ?>
                                        <?php if (isset($_SESSION['id_user'])): ?>
                                        <a href="index.php?action=booking-create&id_lapangan=<?= $l['id_lapangan'] ?>" class="btn btn-hijau btn-sm px-3 shadow-sm" style="border-radius: 8px;">Booking</a>
                                        <?php else: ?>
                                        <a href="index.php?action=login" class="btn btn-outline-hijau btn-sm px-3" style="border-radius: 8px;">Login Dulu</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-secondary px-3" style="border-radius: 8px;" disabled>Maintenance</button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada data lapangan yang terdaftar.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require 'views/includes/footer.php'; ?>