<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Dashboard';

$totalLapangan = $conn->query("SELECT COUNT(*) as c FROM lapangan")->fetch_assoc()['c'];
$totalBooking   = $conn->query("SELECT COUNT(*) as c FROM booking")->fetch_assoc()['c'];
$totalUser      = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='pelanggan'")->fetch_assoc()['c'];
$totalPendapatan= $conn->query("SELECT SUM(total_harga) as c FROM booking WHERE status='selesai'")->fetch_assoc()['c'] ?? 0;

$bookingTerbaru = $conn->query("
    SELECT b.*, u.nama, l.nama_lapangan
    FROM booking b JOIN users u ON b.id_user=u.id_user JOIN lapangan l ON b.id_lapangan=l.id_lapangan
    ORDER BY b.created_at DESC LIMIT 5
");

$label = ['pending'=>['badge-pending','Menunggu'],'disetujui'=>['badge-disetujui','Disetujui'],'selesai'=>['badge-selesai','Selesai'],'dibatalkan'=>['badge-dibatalkan','Dibatalkan']];
?>
<?php include 'header.php'; ?>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <?php $stats = [
        ['icon'=>'grid-3x3-gap','label'=>'Total Lapangan','value'=>$totalLapangan,'color'=>'#16a34a'],
        ['icon'=>'calendar-check','label'=>'Total Booking','value'=>$totalBooking,'color'=>'#2563eb'],
        ['icon'=>'people','label'=>'Total Pelanggan','value'=>$totalUser,'color'=>'#7c3aed'],
        ['icon'=>'cash-stack','label'=>'Pendapatan','value'=>formatRupiah($totalPendapatan ?? 0),'color'=>'#ea580c'],
    ];
    foreach ($stats as $s): ?>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div style="width:42px;height:42px;background:<?= $s['color'] ?>15;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;">
                <i class="bi bi-<?= $s['icon'] ?>" style="color:<?= $s['color'] ?>;font-size:1.2rem;"></i>
            </div>
            <div style="font-size:1.5rem;font-weight:800;color:var(--teks);"><?= $s['value'] ?></div>
            <div style="font-size:.82rem;color:var(--teks-soft);font-weight:500;"><?= $s['label'] ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- BOOKING TERBARU -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Booking Terbaru</span>
        <a href="booking.php" style="font-size:.83rem; color:var(--hijau); text-decoration:none; font-weight:600;">Lihat Semua →</a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr>
                <th>Pelanggan</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th>
            </tr></thead>
            <tbody>
            <?php while ($b = $bookingTerbaru->fetch_assoc()): ?>
            <tr>
                <td style="font-weight:600;"><?= htmlspecialchars($b['nama']) ?></td>
                <td><?= htmlspecialchars($b['nama_lapangan']) ?></td>
                <td><?= date('d M Y', strtotime($b['tanggal'])) ?></td>
                <td><?= substr($b['jam_mulai'],0,5) ?> – <?= substr($b['jam_selesai'],0,5) ?></td>
                <td style="font-weight:700;"><?= formatRupiah($b['total_harga']) ?></td>
                <td><span class="badge-status <?= $label[$b['status']][0] ?>"><?= $label[$b['status']][1] ?></span></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
