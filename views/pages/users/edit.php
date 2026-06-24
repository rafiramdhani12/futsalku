<?php require 'views/includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="mb-4">
                <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Manajemen Akun</div>
                <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Edit Info Pengguna</h2>
            </div>

            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <?php if (!empty($userDetail)): ?>
                    <form method="POST" action="index.php?action=user-edit">
                        <input type="hidden" name="id_user" value="<?= $userDetail['id_user'] ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control shadow-sm" style="border-radius:8px;" required value="<?= htmlspecialchars($userDetail['nama']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Alamat Email</label>
                            <input type="email" name="email" class="form-control shadow-sm" style="border-radius:8px;" required value="<?= htmlspecialchars($userDetail['email']) ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Nomor HP</label>
                            <input type="text" name="no_hp" class="form-control shadow-sm" style="border-radius:8px;" value="<?= htmlspecialchars($userDetail['no_hp'] ?? '') ?>">
                        </div>

                        <div class="d-flex gap-2">
                            <a href="index.php?action=users" class="btn btn-light w-50 py-2 fw-bold" style="border-radius:10px;">Kembali</a>
                            <button type="submit" class="btn btn-success w-50 py-2 fw-bold" style="background-color: var(--hijau); border-radius:10px;">Simpan Perubahan</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-exclamation-triangle fs-1 text-warning d-block mb-2"></i>
                        Data user tidak ditemukan atau ID salah.
                    </div>
                    <a href="index.php?action=users" class="btn btn-light w-100 mt-2" style="border-radius:10px;">Kembali ke Daftar User</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require 'views/includes/footer.php'; ?>