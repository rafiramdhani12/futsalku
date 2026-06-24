<?php
require 'views/includes/header.php';

$roleUser = $_SESSION['role'] ?? 'pelanggan';
$successMsg = $_SESSION['success'] ?? null;
$errorMsg = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

if (!function_exists('formatRupiah')) {
    function formatRupiah($angka) {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Manajemen Keuangan</div>
            <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">
                <?= $roleUser === 'admin' ? 'Semua Transaksi Pembayaran' : 'Riwayat Pembayaran Kamu' ?>
            </h2>
        </div>
        
        <!-- <?php if ($roleUser === 'admin'): ?>
        <a href="index.php?action=pembayaran-create" class="btn btn-hijau fw-bold px-3 py-2 shadow-sm" style="border-radius: 8px;">
            <i class="bi bi-plus-circle-fill me-1"></i> Input Pembayaran Baru
        </a>
        <?php endif; ?> -->
    </div>

    <?php if ($successMsg): ?>
    <div class="alert alert-success border-0 shadow-sm py-2 mb-3" style="border-radius: 10px;">
        <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($successMsg) ?>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-dark fw-bold">
                    <tr>
                        <th class="ps-4 py-3">No</th>
                        <th class="py-3">Info Booking</th>
                        <?php if ($roleUser === 'admin'): ?>
                        <th class="py-3">Pelanggan</th>
                        <?php endif; ?>
                        <th class="py-3">Jumlah Bayar</th>
                        <th class="py-3">Metode</th>
                        <th class="py-3">Status</th>
                        <th class="pe-4 py-3">Tgl Bayar</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($payments)): ?>
                    <?php $no = 1; foreach ($payments as $p): ?>
                    <tr>
                        <td class="ps-4 text-muted fw-semibold"><?= $no++ ?></td>
                        <td>
                            <div class="fw-bold text-dark mb-0">#<?= $p['id_booking'] ?> - <?= htmlspecialchars($p['nama_lapangan']) ?></div>
                            <div class="small text-muted" style="font-size: .75rem;">
    <i class="bi bi-calendar-event me-1"></i> 
    Main: <?= isset($p['tanggal']) ? date('d/m/Y', strtotime($p['tanggal'])) : '-' ?>
</div>
                        </td>
                        <?php if ($roleUser === 'admin'): ?>
                        <td class="fw-medium text-dark"><?= htmlspecialchars($p['nama_user'] ?? 'Guest') ?></td>
                        <?php endif; ?>
                        <td class="fw-bold text-success"><?= formatRupiah($p['jumlah_bayar']) ?></td>
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1 text-uppercase fw-bold" style="font-size: 0.7rem;">
                                <?= htmlspecialchars($p['metode_bayar']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($p['status_bayar'] === 'lunas'): ?>
                                <span class="badge bg-success-subtle text-success px-2.5 py-1.5 rounded-pill fw-bold text-uppercase" style="font-size: 0.70rem;"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                            <?php elseif ($p['status_bayar'] === 'menunggu'): ?>
                                <span class="badge bg-warning-subtle text-warning px-2.5 py-1.5 rounded-pill fw-bold text-uppercase" style="font-size: 0.70rem;"><i class="bi bi-hourglass-split"></i> Menunggu</span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger px-2.5 py-1.5 rounded-pill fw-bold text-uppercase" style="font-size: 0.70rem;"><i class="bi bi-x-circle-fill"></i> Gagal</span>
                            <?php endif; ?>
                        </td>
                        <td class="pe-4 text-muted small" style="font-size: .8rem;">
                            <?= date('d/m/Y H:i', strtotime($p['tanggal_bayar'])) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= $roleUser === 'admin' ? '7' : '6' ?>" class="text-center py-5 text-muted shadow-none">
                            <div class="fs-2 mb-2">💸</div>
                            Belum ada catatan riwayat transaksi pembayaran.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'views/includes/footer.php'; ?>