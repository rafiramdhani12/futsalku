<?php
require 'views/includes/header.php';

// Proteksi tambahan di view biar user iseng gak bisa nembak langsung URL-nya
if (($_SESSION['role'] ?? 'pelanggan') !== 'admin') {
    echo "<div class='container py-5'><div class='alert alert-danger'>Akses ditolak. Halaman ini hanya untuk Admin/Kasir.</div></div>";
    require 'views/includes/footer.php';
    exit;
}
?>

<div class="container py-5" style="max-width: 600px;">
    <div class="mb-4">
        <a href="index.php?action=pembayaran" class="text-decoration-none text-muted fw-semibold">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
        </a>
    </div>

    <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1">Input Transaksi Pembayaran</h4>
            <p class="text-muted small mb-0">Form ini digunakan kasir untuk memvalidasi pembayaran manual pelanggan.</p>
        </div>
        
        <form method="POST" action="index.php?action=pembayaran-create">
            
            <div class="mb-3">
                <label class="form-label fw-semibold small">Pilih Data Booking</label>
                <select name="id_booking" class="form-select" required>
                    <option value="">-- Pilih Sewa Lapangan --</option>
                    <?php if (!empty($unpaidBookings)): ?>
                        <?php foreach ($unpaidBookings as $bb): ?>
                        <?php 
                            // Ambil id_booking dari URL string jika ada (?id_booking=3)
                            $urlBookingId = isset($_GET['id_booking']) ? (int)$_GET['id_booking'] : 0;
                            
                            // Cek apakah id_booking di list ini sama dengan yang ada di URL
                            $isSelected = ($bb['id_booking'] == $urlBookingId) ? 'selected' : '';
                        ?>
                        <option value="<?= $bb['id_booking'] ?>" <?= $isSelected ?>>
                            #<?= $bb['id_booking'] ?> - <?= htmlspecialchars($bb['nama_user']) ?> (<?= htmlspecialchars($bb['nama_lapangan']) ?>, <?= date('d/m/Y', strtotime($bb['tanggal'])) ?>)
                        </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Jumlah Bayar (Rp)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light fw-bold text-muted small">Rp</span>
                    <input type="number" name="jumlah_bayar" class="form-control" placeholder="Contoh: 150000" min="0" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Metode Pembayaran</label>
                <select name="metode_bayar" class="form-select">
                    <option value="tunai" selected>Tunai (Cash di Tempat)</option>
                    <option value="transfer">Transfer Bank</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Status Bayar</label>
                <select name="status_bayar" class="form-select">
                    <option value="lunas" selected>Lunas</option>
                    <option value="menunggu">Menunggu Verification</option>
                    <option value="gagal">Gagal / Ditolak</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Catatan Tambahan</label>
                <textarea name="catatan" class="form-control" rows="2" placeholder="Masukkan keterangan pembayaran jika diperlukan..."></textarea>
            </div>

            <button type="submit" class="btn btn-hijau w-100 py-2 fw-bold" style="border-radius: 10px;">
                <i class="bi bi-wallet2 me-1"></i> Simpan Transaksi Pembayaran
            </button>
        </form>
    </div>
</div>

<?php require 'views/includes/footer.php'; ?>