<?php
require_once '../includes/config.php';
requireAdmin();
$pageTitle = 'Data User';

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($id !== $_SESSION['id_user']) {
        $conn->query("DELETE FROM users WHERE id_user=$id AND role='pelanggan'");
    }
    header("Location: /futsal/admin/user.php");
    exit();
}

$users = $conn->query("
    SELECT u.*, COUNT(b.id_booking) as total_booking
    FROM users u
    LEFT JOIN booking b ON u.id_user = b.id_user
    GROUP BY u.id_user
    ORDER BY u.role ASC, u.nama ASC
");
?>
<?php include 'header.php'; ?>

<div class="card">
    <div class="card-header">Daftar User</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr>
                <th>#</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Role</th><th>Total Booking</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            <?php $no=1; while ($u = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td style="font-weight:600;"><?= htmlspecialchars($u['nama']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['no_hp'] ?? '—') ?></td>
                <td>
                    <span class="badge-status <?= $u['role']==='admin' ? 'badge-disetujui' : 'badge-selesai' ?>">
                        <?= $u['role'] ?>
                    </span>
                </td>
                <td><?= $u['total_booking'] ?> booking</td>
                <td>
                    <?php if ($u['role'] !== 'admin'): ?>
                    <a href="?hapus=<?= $u['id_user'] ?>" class="btn btn-sm btn-outline-danger py-0" onclick="return confirm('Hapus user ini?')">Hapus</a>
                    <?php else: ?>
                    <span style="color:var(--teks-soft); font-size:.8rem;">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
