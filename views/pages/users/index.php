<?php

require 'views/includes/header.php';

$successMsg = $_SESSION['success'] ?? null;
$errorMsg = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>

<div class="container py-5">
    <div class="mb-4">
        <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Manajemen Akun</div>
        <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Daftar Pengguna Sistem</h2>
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

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-dark fw-bold">
                    <tr>
                        <th class="ps-4 py-3">#</th>
                        <th class="py-3">Nama</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">No. HP</th>
                        <th class="py-3">Role</th>
                        <th class="py-3">Aktivitas</th>
                        <th class="pe-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($users)): ?>
                    <?php $no = 1; foreach ($users as $u): ?>
                    <tr>
                        <td class="ps-4 text-muted fw-semibold"><?= $no++ ?></td>
                        <td class="fw-bold text-dark"><?= htmlspecialchars($u['nama']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td class="text-muted"><?= htmlspecialchars($u['no_hp'] ?? '—') ?></td>
                        <td>
                            <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge bg-danger-subtle text-danger px-2.5 py-1.5 rounded-pill fw-bold text-uppercase" style="font-size: .70rem;">
                                    <i class="bi bi-shield-lock-fill me-1"></i> Admin
                                </span>
                            <?php else: ?>
                                <span class="badge bg-info-subtle text-info px-2.5 py-1.5 rounded-pill fw-bold text-uppercase" style="font-size: .70rem;">
                                    <i class="bi bi-person-fill me-1"></i> Pelanggan
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-medium text-dark">
                            <span class="text-success"><?= $u['total_booking'] ?></span> Booking
                        </td>
                        <td class="pe-4 text-end">
                            <?php if ($u['role'] !== 'admin'): ?>
                            <a href="index.php?action=user-delete&id=<?= $u['id_user'] ?>" 
                               class="btn btn-sm btn-outline-danger fw-bold" 
                               style="border-radius: 6px; font-size: 0.8rem;"
                               onclick="return confirm('Hapus user <?= htmlspecialchars($u['nama']) ?>?')">
                                <i class="bi bi-trash3-fill"></i> Hapus
                            </a>
                            <?php else: ?>
                            <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted shadow-none">
                            <div class="fs-2 mb-2">👥</div>
                            Belum ada data user terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'views/includes/footer.php'; ?>