<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Laporan';

$bulan = $_GET['bulan'] ?? date('Y-m');
[$tahun, $bln] = explode('-', $bulan);

$totalBooking = $conn->query("SELECT COUNT(*) as c FROM booking WHERE DATE_FORMAT(tanggal,'%Y-%m')='$bulan'")->fetch_assoc()['c'];
$totalPendapatan = $conn->query("SELECT SUM(total_harga) as c FROM booking WHERE DATE_FORMAT(tanggal,'%Y-%m')='$bulan' AND status='selesai'")->fetch_assoc()['c'] ?? 0;
$totalSelesai = $conn->query("SELECT COUNT(*) as c FROM booking WHERE DATE_FORMAT(tanggal,'%Y-%m')='$bulan' AND status='selesai'")->fetch_assoc()['c'];
$totalBatal = $conn->query("SELECT COUNT(*) as c FROM booking WHERE DATE_FORMAT(tanggal,'%Y-%m')='$bulan' AND status='dibatalkan'")->fetch_assoc()['c'];

// Per lapangan
$perLapangan = $conn->query("
    SELECT l.nama_lapangan, COUNT(b.id_booking) as jml, SUM(b.total_harga) as omzet
    FROM booking b JOIN lapangan l ON b.id_lapangan=l.id_lapangan
    WHERE DATE_FORMAT(b.tanggal,'%Y-%m')='$bulan' AND b.status='selesai'
    GROUP BY l.id_lapangan ORDER BY omzet DESC
");

// Detail booking bulan ini
$detail = $conn->query("
    SELECT b.*, u.nama, l.nama_lapangan
    FROM booking b JOIN users u ON b.id_user=u.id_user JOIN lapangan l ON b.id_lapangan=l.id_lapangan
    WHERE DATE_FORMAT(b.tanggal,'%Y-%m')='$bulan'
    ORDER BY b.tanggal ASC
");

$label = ['pending'=>['badge-pending','Menunggu'],'disetujui'=>['badge-disetujui','Disetujui'],'selesai'=>['badge-selesai','Selesai'],'dibatalkan'=>['badge-dibatalkan','Dibatalkan']];
?>
<?php include 'header.php'; ?>

<!-- FILTER BULAN -->
<div class="d-flex gap-3 align-items-center mb-4 flex-wrap">
    <form method="GET" class="d-flex gap-2 align-items-center">
        <label style="font-weight:600; font-size:.88rem;">Periode:</label>
        <input type="month" name="bulan" class="form-control form-control-sm" value="<?= $bulan ?>" style="width:180px;">
        <button type="submit" class="btn btn-hijau btn-sm">Tampilkan</button>
    </form>
</div>

<!-- STAT -->
<div class="row g-3 mb-4">
    <?php $lapStats = [
        ['label'=>'Total Booking','value'=>$totalBooking,'icon'=>'calendar-check','color'=>'#2563eb'],
        ['label'=>'Booking Selesai','value'=>$totalSelesai,'icon'=>'check-circle','color'=>'#16a34a'],
        ['label'=>'Dibatalkan','value'=>$totalBatal,'icon'=>'x-circle','color'=>'#dc2626'],
        ['label'=>'Total Pendapatan','value'=>formatRupiah($totalPendapatan),'icon'=>'cash-stack','color'=>'#ea580c'],
    ];
    foreach ($lapStats as $s): ?>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div style="width:38px;height:38px;background:<?= $s['color'] ?>15;border-radius:8px;display:flex;align-items:center;justify-content:center;margin-bottom:10px;">
                <i class="bi bi-<?= $s['icon'] ?>" style="color:<?= $s['color'] ?>;"></i>
            </div>
            <div style="font-size:1.35rem;font-weight:800;"><?= $s['value'] ?></div>
            <div style="font-size:.8rem;color:var(--teks-soft);"><?= $s['label'] ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- PER LAPANGAN -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Omzet Per Lapangan</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Lapangan</th><th>Booking</th><th>Omzet</th></tr></thead>
                    <tbody>
                    <?php while ($pl = $perLapangan->fetch_assoc()): ?>
                    <tr>
                        <td style="font-weight:600;"><?= htmlspecialchars($pl['nama_lapangan']) ?></td>
                        <td><?= $pl['jml'] ?>x</td>
                        <td style="font-weight:700; color:var(--hijau);"><?= formatRupiah($pl['omzet']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DETAIL -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Detail Booking — <?= date('F Y', strtotime($bulan.'-01')) ?></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>#</th><th>Pelanggan</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php $no=1; while ($d = $detail->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($d['nama']) ?></td>
                        <td><?= htmlspecialchars($d['nama_lapangan']) ?></td>
                        <td><?= date('d/m', strtotime($d['tanggal'])) ?></td>
                        <td><?= substr($d['jam_mulai'],0,5) ?>–<?= substr($d['jam_selesai'],0,5) ?></td>
                        <td style="font-weight:700;"><?= formatRupiah($d['total_harga']) ?></td>
                        <td><span class="badge-status <?= $label[$d['status']][0] ?>"><?= $label[$d['status']][1] ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
