<?php
require 'views/includes/header.php';

$successMsg = $_SESSION['success'] ?? null;
$errorMsg = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

// Karena Controller kita sekarang mengembalikan array multidimensi
$daftarPelanggan = $users['pelanggan'] ?? [];
$daftarPegawai   = $users['pegawai'] ?? [];
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Manajemen Akun</div>
            <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Manajemen Pengguna & Pegawai</h2>
        </div>
        <a href="index.php?action=pegawai-create" class="btn btn-success fw-bold px-3 py-2" style="background-color: var(--hijau); border-radius: 8px; font-size: 0.9rem;">
            <i class="bi bi-person-plus-fill me-2"></i> Tambah Pegawai Baru
        </a>
    </div>

    <?php if ($successMsg): ?>
    <div class="alert alert-success border-0 shadow-sm py-2 mb-3" style="border-radius: 10px;">
        <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($successMsg) ?>
    </div>
    <?php endif; ?>
    
    <?php if ($errorMsg): ?>
    <div class="alert alert-danger border-0 shadow-sm py-2 mb-3" style="border-radius: 10px;">
        <i class="bi bi-exclamation-circle-fill me-2"></i> <?= htmlspecialchars($errorMsg) ?>
    </div>
    <?php endif; ?>

    <ul class="nav nav-tabs border-0 mb-3 gap-2" id="userTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold px-4 py-2 border-0 shadow-sm rounded-3" id="pelanggan-tab" data-bs-toggle="tab" data-bs-target="#pelanggan-pane" type="button" role="tab" style="font-size: 0.9rem;">
                👥 Data Pelanggan (<?= count($daftarPelanggan) ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold px-4 py-2 border-0 shadow-sm rounded-3 text-dark bg-white" id="pegawai-tab" data-bs-toggle="tab" data-bs-target="#pegawai-pane" type="button" role="tab" style="font-size: 0.9rem;">
                💼 Internal & Pegawai (<?= count($daftarPegawai) ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="userTabContent">
        <div class="tab-pane fade show active" id="pelanggan-pane" role="tabpanel" tabindex="0">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-dark fw-bold">
                            <tr>
                                <th class="ps-4 py-3">#</th>
                                <th class="py-3">Nama Pelanggan</th>
                                <th class="py-3">Email</th>
                                <th class="py-3">No. HP</th>
                                <th class="py-3">Aktivitas</th>
                                <th class="pe-4 py-3 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($daftarPelanggan)): ?>
                            <?php $no = 1; foreach ($daftarPelanggan as $u): ?>
                            <tr>
                                <td class="ps-4 text-muted fw-semibold"><?= $no++ ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($u['nama']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($u['no_hp'] ?? '—') ?></td>
                                <td class="fw-medium text-dark">
                                    <span class="text-success fw-bold"><?= $u['total_booking'] ?></span> Booking
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="index.php?action=user-edit&id=<?= $u['id_user'] ?>" class="btn btn-sm btn-outline-primary fw-bold" style="border-radius: 6px; font-size: 0.8rem;">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="index.php?action=user-delete&id=<?= $u['id_user'] ?>" class="btn btn-sm btn-outline-danger fw-bold" style="border-radius: 6px; font-size: 0.8rem;" onclick="return confirm('Hapus pelanggan <?= htmlspecialchars($u['nama']) ?>?')">
                                            <i class="bi bi-trash3-fill"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada pelanggan terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pegawai-pane" role="tabpanel" tabindex="0">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-dark fw-bold">
                            <tr>
                                <th class="ps-4 py-3">#</th>
                                <th class="py-3">Nama Pegawai</th>
                                <th class="py-3">Email Akun</th>
                                <th class="py-3">No. HP</th>
                                <th class="py-3">Otoritas</th>
                                <th class="pe-4 py-3 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($daftarPegawai)): ?>
                            <?php $no = 1; foreach ($daftarPegawai as $p): ?>
                            <tr>
                                <td class="ps-4 text-muted fw-semibold"><?= $no++ ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($p['nama']) ?></td>
                                <td><?= htmlspecialchars($p['email']) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($p['no_hp'] ?? '—') ?></td>
                                <td>
                                    <span class="badge bg-danger-subtle text-danger px-2.5 py-1.5 rounded-pill fw-bold text-uppercase" style="font-size: .65rem;">
                                        <i class="bi bi-shield-lock-fill me-1"></i> Administrator
                                    </span>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="index.php?action=user-edit&id=<?= $p['id_user'] ?>" class="btn btn-sm btn-outline-primary fw-bold" style="border-radius: 6px; font-size: 0.8rem;">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <?php if ($p['id_user'] !== $_SESSION['id_user']): ?>
                                        <a href="index.php?action=user-delete&id=<?= $p['id_user'] ?>" class="btn btn-sm btn-outline-danger fw-bold" style="border-radius: 6px; font-size: 0.8rem;" onclick="return confirm('Hapus hak akses pegawai <?= htmlspecialchars($p['nama']) ?>?')">
                                            <i class="bi bi-trash3-fill"></i> Hapus
                                        </a>
                                        <?php else: ?>
                                        <button class="btn btn-sm btn-light text-muted fw-bold" style="border-radius:6px; font-size:0.8rem;" disabled title="Akun Anda Sedang Aktif">Active</button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada data pegawai internal.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'views/includes/footer.php'; ?>