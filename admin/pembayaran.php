<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Pembayaran';

// Tambah pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_booking = (int)$_POST['id_booking'];
    $jumlah = (int)$_POST['jumlah_bayar'];
    $metode = $_POST['metode_bayar'];
    $status = $_POST['status_bayar'];
    $catatan = trim($_POST['catatan']);

    // Cek sudah ada pembayaran?
    $cek = $conn->query("SELECT id_pembayaran FROM pembayaran WHERE id_booking=$id_booking");
    if ($cek->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE pembayaran SET jumlah_bayar=?, metode_bayar=?, status_bayar=?, catatan=? WHERE id_booking=?");
        $stmt->bind_param("isssi", $jumlah, $metode, $status, $catatan, $id_booking);
    } else {
        $stmt = $conn->prepare("INSERT INTO pembayaran (id_booking, jumlah_bayar, metode_bayar, status_bayar, catatan) VALUES (?,?,?,?,?)");
        $stmt->bind_param("iisss", $id_booking, $jumlah, $metode, $status, $catatan);
    }
    $stmt->execute();

    // Jika lunas, update booking jadi disetujui
    if ($status === 'lunas') {
        $conn->query("UPDATE booking SET status='disetujui' WHERE id_booking=$id_booking AND status='pending'");
    }
    header("Location: /futsal/admin/pembayaran.php?msg=1");
    exit();
}

$msg = isset($_GET['msg']) ? 'Data pembayaran berhasil disimpan.' : '';

$pembayaran = $conn->query("
    SELECT p.*, b.tanggal, b.jam_mulai, b.jam_selesai, b.total_harga, b.status as status_booking,
           u.nama as nama_user, l.nama_lapangan
    FROM pembayaran p
    JOIN booking b ON p.id_booking = b.id_booking
    JOIN users u ON b.id_user = u.id_user
    JOIN lapangan l ON b.id_lapangan = l.id_lapangan
    ORDER BY p.tanggal_bayar DESC
");

// Booking yang belum ada pembayaran
$booking_belum = $conn->query("
    SELECT b.id_booking, b.tanggal, b.total_harga, u.nama, l.nama_lapangan
    FROM booking b
    JOIN users u ON b.id_user=u.id_user
    JOIN lapangan l ON b.id_lapangan=l.id_lapangan
    LEFT JOIN pembayaran p ON b.id_booking=p.id_booking
    WHERE p.id_pembayaran IS NULL AND b.status != 'dibatalkan'
    ORDER BY b.created_at DESC
");

$badgeBayar = ['lunas'=>'badge-disetujui','menunggu'=>'badge-pending','gagal'=>'badge-dibatalkan'];
?>
<?php include 'header.php'; ?>

<?php if ($msg): ?>
<div class="alert alert-success mb-3"><?= $msg ?></div>
<?php endif; ?>

<div class="row g-4">
    <!-- FORM INPUT PEMBAYARAN -->
    <div class="col-md-4">
        <div class="card p-3">
            <div style="font-weight:700; margin-bottom:14px;">Input Pembayaran</div>
            <form method="POST">
                <div class="mb-2">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Pilih Booking</label>
                    <select name="id_booking" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Booking --</option>
                        <?php while ($bb = $booking_belum->fetch_assoc()): ?>
                        <option value="<?= $bb['id_booking'] ?>">
                            #<?= $bb['id_booking'] ?> - <?= htmlspecialchars($bb['nama']) ?> (<?= htmlspecialchars($bb['nama_lapangan']) ?>, <?= date('d/m', strtotime($bb['tanggal'])) ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Jumlah Bayar (Rp)</label>
                    <input type="number" name="jumlah_bayar" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Metode</label>
                    <select name="metode_bayar" class="form-select form-select-sm">
                        <option value="transfer">Transfer Bank</option>
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Status</label>
                    <select name="status_bayar" class="form-select form-select-sm">
                        <option value="menunggu">Menunggu</option>
                        <option value="lunas">Lunas</option>
                        <option value="gagal">Gagal</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Catatan</label>
                    <textarea name="catatan" class="form-control form-control-sm" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-hijau btn-sm w-100">Simpan Pembayaran</button>
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Riwayat Pembayaran</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr>
                        <th>#</th><th>Booking</th><th>Pelanggan</th><th>Jumlah</th><th>Metode</th><th>Status</th><th>Tgl Bayar</th>
                    </tr></thead>
                    <tbody>
                    <?php $no=1; while ($p = $pembayaran->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div style="font-size:.83rem; font-weight:600;">#<?= $p['id_booking'] ?> - <?= htmlspecialchars($p['nama_lapangan']) ?></div>
                            <div style="font-size:.75rem; color:var(--teks-soft);"><?= date('d/m/Y', strtotime($p['tanggal'])) ?></div>
                        </td>
                        <td><?= htmlspecialchars($p['nama_user']) ?></td>
                        <td style="font-weight:700;"><?= formatRupiah($p['jumlah_bayar']) ?></td>
                        <td><?= strtoupper($p['metode_bayar']) ?></td>
                        <td><span class="badge-status <?= $badgeBayar[$p['status_bayar']] ?>"><?= $p['status_bayar'] ?></span></td>
                        <td style="font-size:.8rem;"><?= date('d/m/Y H:i', strtotime($p['tanggal_bayar'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
