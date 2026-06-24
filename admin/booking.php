<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Data Booking';

// Update status booking
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    $allowed = ['disetujui','selesai','dibatalkan','pending'];
    if (in_array($status, $allowed)) {
        $conn->query("UPDATE booking SET status='$status' WHERE id_booking=$id");
    }
    header("Location: /futsal/admin/booking.php?msg=updated");
    exit();
}

$msg = isset($_GET['msg']) ? 'Status booking berhasil diperbarui.' : '';

// Filter
$filter = $_GET['filter'] ?? 'semua';
$where = $filter !== 'semua' ? "WHERE b.status = '$filter'" : '';

$bookings = $conn->query("
    SELECT b.*, u.nama as nama_user, u.email, l.nama_lapangan, p.status_bayar
    FROM booking b
    JOIN users u ON b.id_user = u.id_user
    JOIN lapangan l ON b.id_lapangan = l.id_lapangan
    LEFT JOIN pembayaran p ON b.id_booking = p.id_booking
    $where
    ORDER BY b.created_at DESC
");

$label = ['pending'=>['badge-pending','Menunggu'],'disetujui'=>['badge-disetujui','Disetujui'],'selesai'=>['badge-selesai','Selesai'],'dibatalkan'=>['badge-dibatalkan','Dibatalkan']];
?>
<?php include 'header.php'; ?>

<?php if ($msg): ?>
<div class="alert alert-success mb-3"><?= $msg ?></div>
<?php endif; ?>

<!-- FILTER -->
<div class="d-flex gap-2 mb-3 flex-wrap">
    <?php foreach (['semua'=>'Semua','pending'=>'Menunggu','disetujui'=>'Disetujui','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $key => $val): ?>
    <a href="?filter=<?= $key ?>" class="btn btn-sm <?= $filter===$key ? 'btn-hijau' : 'btn-outline-secondary' ?>"><?= $val ?></a>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">Data Booking</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr>
                <th>#</th><th>Pelanggan</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th><th>Bayar</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            <?php $no=1; while ($b = $bookings->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <div style="font-weight:600;"><?= htmlspecialchars($b['nama_user']) ?></div>
                    <div style="font-size:.78rem; color:var(--teks-soft);"><?= htmlspecialchars($b['email']) ?></div>
                </td>
                <td><?= htmlspecialchars($b['nama_lapangan']) ?></td>
                <td><?= date('d/m/Y', strtotime($b['tanggal'])) ?></td>
                <td><?= substr($b['jam_mulai'],0,5) ?>–<?= substr($b['jam_selesai'],0,5) ?></td>
                <td style="font-weight:700;"><?= formatRupiah($b['total_harga']) ?></td>
                <td><span class="badge-status <?= $label[$b['status']][0] ?>"><?= $label[$b['status']][1] ?></span></td>
                <td>
                    <?php if ($b['status_bayar']): ?>
                    <span class="badge-status badge-<?= $b['status_bayar'] ?>"><?= $b['status_bayar'] ?></span>
                    <?php else: ?>
                    <span style="color:var(--teks-soft); font-size:.78rem;">—</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle py-0" data-bs-toggle="dropdown">Ubah</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="?id=<?= $b['id_booking'] ?>&status=disetujui">✅ Setujui</a></li>
                            <li><a class="dropdown-item" href="?id=<?= $b['id_booking'] ?>&status=selesai">🏁 Selesai</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="?id=<?= $b['id_booking'] ?>&status=dibatalkan" onclick="return confirm('Batalkan booking ini?')">❌ Batalkan</a></li>
                        </ul>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
