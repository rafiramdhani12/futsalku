<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Data Lapangan';

$msg = '';

// Tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    $nama = trim($_POST['nama_lapangan']);
    $jenis = trim($_POST['jenis_lapangan']);
    $harga = (int)$_POST['harga_per_jam'];
    $deskripsi = trim($_POST['deskripsi']);
    $status = $_POST['status'];

    if ($_POST['aksi'] === 'tambah') {
        $stmt = $conn->prepare("INSERT INTO lapangan (nama_lapangan, jenis_lapangan, harga_per_jam, deskripsi, status) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssiss", $nama, $jenis, $harga, $deskripsi, $status);
        $stmt->execute();
        $msg = ['type'=>'success','text'=>'Lapangan berhasil ditambahkan.'];
    } elseif ($_POST['aksi'] === 'edit') {
        $id = (int)$_POST['id_lapangan'];
        $stmt = $conn->prepare("UPDATE lapangan SET nama_lapangan=?, jenis_lapangan=?, harga_per_jam=?, deskripsi=?, status=? WHERE id_lapangan=?");
        $stmt->bind_param("ssissi", $nama, $jenis, $harga, $deskripsi, $status, $id);
        $stmt->execute();
        $msg = ['type'=>'success','text'=>'Lapangan berhasil diperbarui.'];
    }
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM lapangan WHERE id_lapangan=$id");
    $msg = ['type'=>'warning','text'=>'Lapangan berhasil dihapus.'];
}

// Edit - ambil data
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editData = $conn->query("SELECT * FROM lapangan WHERE id_lapangan=$id")->fetch_assoc();
}

$lapangan = $conn->query("SELECT * FROM lapangan ORDER BY nama_lapangan");
?>
<?php include 'header.php'; ?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msg['type'] ?> mb-3"><?= $msg['text'] ?></div>
<?php endif; ?>

<div class="row g-4">
    <!-- FORM -->
    <div class="col-md-4">
        <div class="card p-3">
            <div style="font-weight:700; margin-bottom:16px;"><?= $editData ? 'Edit Lapangan' : 'Tambah Lapangan' ?></div>
            <form method="POST">
                <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
                <?php if ($editData): ?>
                <input type="hidden" name="id_lapangan" value="<?= $editData['id_lapangan'] ?>">
                <?php endif; ?>
                <div class="mb-2">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Nama Lapangan</label>
                    <input type="text" name="nama_lapangan" class="form-control form-control-sm" required value="<?= htmlspecialchars($editData['nama_lapangan'] ?? '') ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Jenis</label>
                    <input type="text" name="jenis_lapangan" class="form-control form-control-sm" placeholder="Vinyl / Rumput Sintetis" value="<?= htmlspecialchars($editData['jenis_lapangan'] ?? '') ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Harga/Jam (Rp)</label>
                    <input type="number" name="harga_per_jam" class="form-control form-control-sm" required value="<?= $editData['harga_per_jam'] ?? '' ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control form-control-sm" rows="3"><?= htmlspecialchars($editData['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-weight:600; font-size:.85rem;">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="tersedia" <?= ($editData['status'] ?? '') === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="maintenance" <?= ($editData['status'] ?? '') === 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-hijau btn-sm flex-fill"><?= $editData ? 'Simpan' : 'Tambah' ?></button>
                    <?php if ($editData): ?><a href="lapangan.php" class="btn btn-secondary btn-sm">Batal</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar Lapangan</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr>
                        <th>#</th><th>Nama</th><th>Jenis</th><th>Harga/Jam</th><th>Status</th><th>Aksi</th>
                    </tr></thead>
                    <tbody>
                    <?php $no=1; while ($l = $lapangan->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($l['nama_lapangan']) ?></td>
                        <td><?= htmlspecialchars($l['jenis_lapangan']) ?></td>
                        <td style="font-weight:700;"><?= formatRupiah($l['harga_per_jam']) ?></td>
                        <td><span class="badge-status badge-<?= $l['status'] ?>"><?= $l['status'] ?></span></td>
                        <td>
                            <a href="?edit=<?= $l['id_lapangan'] ?>" class="btn btn-sm btn-outline-secondary py-0">Edit</a>
                            <a href="?hapus=<?= $l['id_lapangan'] ?>" class="btn btn-sm btn-outline-danger py-0" onclick="return confirm('Hapus lapangan ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
