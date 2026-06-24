<?php
// Pastikan file ini dipanggil lewat gerbang utama index.php
if (!defined('BASE_PATH')) {
    // Kalau mau ngetes mandiri, pastikan session aman
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
}

require 'views/includes/header.php';

// Ambil data user dari session
$namaUser = $_SESSION['nama'] ?? 'Pengguna';
$roleUser = $_SESSION['role'] ?? 'pelanggan';

// Fungsi pembantu format rupiah untuk omset pendapatan
if (!function_exists('formatRupiah')) {
    function formatRupiah($angka) {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}
?>

<div class="container py-5">
    <div class="p-4 p-md-5 mb-4 rounded-4 bg-white border d-flex align-items-center justify-content-between shadow-sm">
        <div>
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill mb-2 fw-bold text-uppercase">
                <i class="bi bi-shield-lock-fill"></i> <?= htmlspecialchars($roleUser) ?> Mode
            </span>
            <h1 class="display-6 fw-bold text-dark mb-1">Selamat Datang, <?= htmlspecialchars($namaUser) ?>! 👋</h1>
            <p class="text-muted mb-0">Semoga harimu menyenangkan. Kelola aktivitas futsalmu dengan mudah di sini.</p>
        </div>
        <div class="d-none d-md-block" style="font-size: 4rem;">🏟️</div>
    </div>

    <?php if ($roleUser === 'admin'): ?>
        
        <h3 class="fw-bold mb-3 text-dark" style="letter-spacing: -0.5px;">Ringkasan Bisnis</h3>
        <div class="row g-4 mb-5">
            
            <div class="col-6 col-lg-3">
                <div class="card p-3 bg-white h-100 border-0 shadow-sm rounded-4">
                    <div class="d-flex align-items-center mb-2">
                        <div class="p-2 bg-success-subtle text-success rounded-3 me-3"><i class="bi bi-calendar-check fs-4"></i></div>
                        <h6 class="text-muted mb-0 fw-semibold">Total Booking</h6>
                    </div>
                    <h3 class="fw-bold text-dark mb-0"><?= isset($totalBooking) ? htmlspecialchars($totalBooking) : 0 ?> <span class="fs-6 text-muted font-weight-normal">Sewa</span></h3>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card p-3 bg-white h-100 border-0 shadow-sm rounded-4">
                    <div class="d-flex align-items-center mb-2">
                        <div class="p-2 bg-warning-subtle text-warning rounded-3 me-3"><i class="bi bi-hourglass-split fs-4"></i></div>
                        <h6 class="text-muted mb-0 fw-semibold">Pending Bayar</h6>
                    </div>
                    <h3 class="fw-bold text-dark mb-0"><?= isset($pendingBayar) ? htmlspecialchars($pendingBayar) : 0 ?> <span class="fs-6 text-muted font-weight-normal">Konfirmasi</span></h3>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card p-3 bg-white h-100 border-0 shadow-sm rounded-4">
                    <div class="d-flex align-items-center mb-2">
                        <div class="p-2 bg-info-subtle text-info rounded-3 me-3"><i class="bi bi-layers fs-4"></i></div>
                        <h6 class="text-muted mb-0 fw-semibold">Total Lapangan</h6>
                    </div>
                    <h3 class="fw-bold text-dark mb-0"><?= isset($totalLapangan) ? htmlspecialchars($totalLapangan) : 0 ?> <span class="fs-6 text-muted font-weight-normal">Unit</span></h3>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card p-3 bg-white h-100 border-0 shadow-sm rounded-4">
                    <div class="d-flex align-items-center mb-2">
                        <div class="p-2 bg-danger-subtle text-danger rounded-3 me-3"><i class="bi bi-wallet2 fs-4"></i></div>
                        <h6 class="text-muted mb-0 fw-semibold">Pendapatan</h6>
                    </div>
                    <h3 class="fw-bold text-dark mb-0"><?= formatRupiah($pendapatan ?? 0) ?></h3>
                </div>
            </div>
        </div>

        <h3 class="fw-bold mb-3 text-dark" style="letter-spacing: -0.5px;">Aksi Cepat Admin</h3>
        <div class="row g-3">
            <div class="col-md-4">
                <a href="index.php?action=booking" class="card p-4 text-decoration-none bg-white text-dark border-0 shadow-sm h-100 rounded-4 card-hover">
                    <h5 class="fw-bold text-success"><i class="bi bi-check2-circle"></i> Validasi Booking</h5>
                    <p class="text-muted small mb-0">Setujui pembayaran, batalkan, atau selesaikan jadwal main tim futsal di sini.</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="index.php?action=lapangan-create" class="card p-4 text-decoration-none bg-white text-dark border-0 shadow-sm h-100 rounded-4 card-hover">
                    <h5 class="fw-bold text-success"><i class="bi bi-plus-square"></i> Tambah Lapangan</h5>
                    <p class="text-muted small mb-0">Punya lapangan baru, matras baru, atau ubah harga sewa per jam? Gas input di sini.</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="index.php?action=users" class="card p-4 text-decoration-none bg-white text-dark border-0 shadow-sm h-100 rounded-4 card-hover">
                    <h5 class="fw-bold text-success"><i class="bi bi-people"></i> Kelola Data User</h5>
                    <p class="text-muted small mb-0">Pantau siapa saja member terdaftar, hapus user usil, atau ubah role pelanggan.</p>
                </a>
            </div>
        </div>

    <?php else: ?>

        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card p-4 bg-white border shadow-sm rounded-4 h-100">
                    <h4 class="fw-bold mb-3 text-dark">Mau Main Futsal Hari Ini? ⚽🔥</h4>
                    <p class="text-muted">Booking lapangan futsal favoritmu sekarang sebelum kehabisan slot jam emas! Caranya gampang banget:</p>
                    <ol class="text-muted ps-3 mb-4">
                        <li>Cek daftar lapangan yang tersedia beserta spek matrasnya.</li>
                        <li>Pilih tanggal bermain dan tentukan jam sewa kosong pilihanmu.</li>
                        <li>Lakukan pembayaran, upload bukti transfer, dan tunggu verifikasi admin gokil kita!</li>
                    </ol>
                    <div>
                        <a href="index.php?action=lapangan" class="btn btn-success px-4 py-2 fw-bold shadow-sm" style="background-color: var(--hijau); border-radius: 10px;">
                            <i class="bi bi-search"></i> Cari & Booking Lapangan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4 bg-white border shadow-sm rounded-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="fw-bold text-dark mb-3">Info Akun Kamu</h5>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-envelope text-muted me-2"></i>
                            <span class="text-muted small text-truncate"><?= htmlspecialchars($_SESSION['email'] ?? '-') ?></span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-shield-fill-check text-success me-2"></i>
                            <span class="text-muted small">Status Akun: Member Aktif</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top">
                        <a href="index.php?action=pembayaran" class="btn btn-outline-success w-100 fw-bold py-2" style="border-radius: 10px;">
                            <i class="bi bi-clock-history"></i> Lihat Riwayat Main
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<style>
    .card-hover {
        transition: transform .2s, box-shadow .2s;
    }
    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,.08) !important;
    }
</style>

<?php require 'views/includes/footer.php'; ?>