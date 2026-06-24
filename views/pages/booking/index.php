<?php
date_default_timezone_set('Asia/Jakarta');
require 'views/includes/header.php';

// Ambil data user dari session
$roleUser = $_SESSION['role'] ?? 'pelanggan';

// Fungsi pembantu format rupiah
if (!function_exists('formatRupiah')) {
    function formatRupiah($angka) {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Data Transaksi</div>
            <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">
                <?= $roleUser === 'admin' ? 'Kelola Semua Booking' : 'Riwayat Booking Kamu' ?>
            </h2>
        </div>
        
        <?php if ($roleUser !== 'admin'): ?>
        <a href="index.php?action=booking-create" class="btn btn-hijau fw-bold px-3 py-2 shadow-sm" style="border-radius: 8px;">
            <i class="bi bi-calendar-plus"></i> Pesan Lapangan
        </a>
        <?php endif; ?>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-dark fw-bold">
                    <tr>
                        <th class="ps-4 py-3">ID</th>
                        <?php if ($roleUser === 'admin'): ?>
                        <th class="py-3">Nama Pelanggan</th>
                        <?php endif; ?>
                        <th class="py-3">Lapangan</th>
                        <th class="py-3">Tanggal Main</th>
                        <th class="py-3">Waktu / Jam</th>
                        <th class="py-3">Total Harga</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Live Timer</th>
                        <th class="pe-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($bookings)): ?>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td class="ps-4 fw-semibold text-muted">#<?= $b['id_booking'] ?></td>
                            
                            <?php if ($roleUser === 'admin'): ?>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($b['nama_user'] ?? 'Guest') ?></td>
                            <?php endif; ?>
                            
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1.5 rounded-3 fw-semibold">
                                    <?= htmlspecialchars($b['nama_lapangan']) ?>
                                </span>
                            </td>
                            
                            <td class="fw-medium text-dark">
                                <?= date('d M Y', strtotime($b['tanggal'])) ?>
                            </td>
                            
                            <td>
                                <i class="bi bi-clock text-muted me-1"></i>
                                <?= date('H:i', strtotime($b['jam_mulai'])) ?> - <?= date('H:i', strtotime($b['jam_selesai'])) ?>
                            </td>
                            
                            <td class="fw-bold text-success">
                                <?= formatRupiah($b['total_harga']) ?>
                            </td>
                            
                            <td>
                                <?php
                                $status = $b['status'];
                                if ($status === 'pending') {
                                    echo '<span class="badge bg-warning-subtle text-warning px-2.5 py-1.5 rounded-pill fw-bold text-uppercase"><i class="bi bi-hourglass-split"></i> Pending</span>';
                                } elseif ($status === 'disetujui') {
                                    echo '<span class="badge bg-success-subtle text-success px-2.5 py-1.5 rounded-pill fw-bold text-uppercase"><i class="bi bi-check-circle-fill"></i> Disetujui</span>';
                                } elseif ($status === 'selesai') {
                                    echo '<span class="badge bg-info-subtle text-info px-2.5 py-1.5 rounded-pill fw-bold text-uppercase"><i class="bi bi-flag-fill"></i> Selesai</span>';
                                } else {
                                    echo '<span class="badge bg-danger-subtle text-danger px-2.5 py-1.5 rounded-pill fw-bold text-uppercase"><i class="bi bi-x-circle-fill"></i> Dibatalkan</span>';
                                }
                                ?>
                            </td>
                            
                            <td>
                                <?php if ($status === 'disetujui'): ?>
                                <?php 
                                    // Konversi string tanggal + jam dari DB langsung menjadi angka timestamp Unix (detik), lalu kalikan 1000 ke milidetik
                                    $startTimestamp = strtotime($b['tanggal'] . ' ' . $b['jam_mulai']) * 1000;
                                    $endTimestamp = strtotime($b['tanggal'] . ' ' . $b['jam_selesai']) * 1000;
                                ?>
                                <span class="badge bg-dark text-white font-monospace p-2 booking-countdown" 
                                    data-start="<?= $startTimestamp ?>" 
                                    data-end="<?= $endTimestamp ?>">
                                    Menghitung...
                                </span>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                            </td>
                            
                            <td class="pe-4 text-end">
                                <?php if ($roleUser === 'admin'): ?>
                                    <div class="d-flex justify-content-end gap-1">
                                        <?php if ($status === 'pending'): ?>
                                            <a href="index.php?action=pembayaran-create&id_booking=<?= $b['id_booking'] ?>" class="btn btn-sm btn-success fw-bold px-2 py-1" style="border-radius: 6px; font-size: 0.8rem;">
                                                <i class="bi bi-cash-coin"></i> Bayar
                                            </a>
                                            <a href="index.php?action=booking-cancel&id=<?= $b['id_booking'] ?>" class="btn btn-sm btn-outline-danger fw-bold px-2 py-1" style="border-radius: 6px; font-size: 0.8rem;" onclick="return confirm('Yakin ingin membatalkan booking ini?')">
                                                <i class="bi bi-x-circle"></i> Batalkan
                                            </a>

                                        <?php elseif ($status === 'disetujui'): ?>
                                            <a href="index.php?action=booking-finish&id=<?= $b['id_booking'] ?>" class="btn btn-sm btn-info text-white fw-bold px-2 py-1" style="border-radius: 6px; font-size: 0.8rem;" title="Selesai Main">
                                                <i class="bi bi-flag-fill"></i> Selesaikan
                                            </a>
                                            <a href="index.php?action=booking-cancel&id=<?= $b['id_booking'] ?>" class="btn btn-sm btn-outline-danger fw-bold px-2 py-1" style="border-radius: 6px; font-size: 0.8rem;" onclick="return confirm('Yakin ingin membatalkan booking ini?')">
                                                <i class="bi bi-x-circle"></i> Batalkan
                                            </a>

                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <?php if ($status === 'pending'): ?>
                                        <a href="index.php?action=pembayaran-create&id_booking=<?= $b['id_booking'] ?>" class="btn btn-sm btn-outline-success fw-bold" style="border-radius: 6px;">
                                            <i class="bi bi-wallet2"></i> Bayar Sekarang
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= $roleUser === 'admin' ? '9' : '8' ?>" class="text-center py-5 text-muted shadow-none">
                                <div class="fs-2 mb-2">📅</div>
                                Belum ada data jadwal sewa lapangan saat ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    function updateCountdowns() {
        const timers = document.querySelectorAll('.booking-countdown');
        const now = new Date().getTime();
        const OFFSET_WIB = 7 * 60 * 60 * 1000;

        timers.forEach(timer => {
           const startTime = parseInt(timer.getAttribute('data-start'));
    const endTime = parseInt(timer.getAttribute('data-end'));
    
    // DEBUG
    console.log("NOW:", now, new Date(now).toLocaleString());
    console.log("START:", startTime, new Date(startTime).toLocaleString());
    console.log("END:", endTime, new Date(endTime).toLocaleString());
            if (isNaN(startTime) || !startTime) {
                timer.innerHTML = "🏁 Format Salah";
                return;
            }

            if (now < startTime) {
                const distance = startTime - now;
                timer.innerHTML = "⏳ Bersiap: " + formatTimeDiff(distance);
                timer.className = "badge bg-secondary font-monospace p-2 booking-countdown";
            } else if (now >= startTime && now <= endTime) {
                const distance = endTime - now;
                timer.innerHTML = "⚽ Main: " + formatTimeDiff(distance);
                timer.className = "badge bg-danger font-monospace p-2 booking-countdown";
            } else {
                timer.innerHTML = "🏁 Waktu Habis";
                timer.className = "badge bg-light text-muted font-monospace p-2 booking-countdown";
            }
        });
    }

    function formatTimeDiff(distance) {
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        return String(hours).padStart(2, '0') + ":" + 
               String(minutes).padStart(2, '0') + ":" + 
               String(seconds).padStart(2, '0');
    }

    updateCountdowns();
    setInterval(updateCountdowns, 1000);
});
</script>

<?php require 'views/includes/footer.php'; ?>

