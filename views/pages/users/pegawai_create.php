<?php require 'views/includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="mb-4">
                <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Otoritas Internal</div>
                <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Tambah Pegawai Baru</h2>
            </div>

            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <form method="POST" action="index.php?action=pegawai-create">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Lengkap Pegawai</label>
                        <input type="text" name="nama" class="form-control shadow-sm" style="border-radius:8px;" placeholder="Masukkan nama asli pegawai..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Alamat Email Kerja</label>
                        <input type="email" name="email" class="form-control shadow-sm" style="border-radius:8px;" placeholder="contoh: budi@futsalku.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nomor HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control shadow-sm" style="border-radius:8px;" placeholder="0812xxxxxxxx" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Password Akun Baru</label>
                        <input type="password" name="password" class="form-control shadow-sm" style="border-radius:8px;" placeholder="Buat password login awal..." required>
                        <div class="form-text small text-muted">Berikan password ini kepada pegawai bersangkutan agar bisa login sebagai Admin.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="index.php?action=users" class="btn btn-light w-50 py-2 fw-bold" style="border-radius:10px;">Batal</a>
                        <button type="submit" class="btn btn-success w-50 py-2 fw-bold" style="background-color: var(--hijau); border-radius:10px;">Daftarkan Pegawai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require 'views/includes/footer.php'; ?>