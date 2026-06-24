<?php 
require 'views/includes/header.php'; 

// AMAN: Ambil error dari session jika diset oleh AuthController, lalu hapus agar tidak muncul terus saat di-refresh
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

// AMAN: Ambil pesan sukses jika ada (misal setelah registrasi)
$success = $_SESSION['success'] ?? null;
unset($_SESSION['success']);
?>

<div class="container py-5 d-flex flex-column justify-content-center" style="max-width: 440px; min-height: 80vh;">
    <div class="text-center mb-4">
        <div class="display-4 text-bounce mb-2">⚽</div>
        <h2 class="fw-extrabold" style="font-weight: 800; letter-spacing: -1px;">Masuk ke FutsalKu</h2>
        <p class="text-muted">Belum punya akun? <a href="index.php?action=register" class="text-success fw-bold text-decoration-none">Daftar di sini</a></p>
    </div>

    <div class="card shadow-sm border-0 p-4" style="border-radius: 16px;">
        <?php if ($error): ?>
        <div class="alert alert-danger d-flex align-items-center py-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div><?= htmlspecialchars($error) ?></div>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success d-flex align-items-center py-2" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div><?= htmlspecialchars($success) ?></div>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=login" autocomplete="off">
            <div class="mb-3">
                <label class="form-label font-weight-bold" style="font-weight: 600;">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control border-start-0 bg-light" placeholder="email@contoh.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
            </div>
            
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label" style="font-weight: 600;">Password</label>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" id="passwordField" name="password" class="form-control border-start-0 bg-light" placeholder="Masukkan password" required>
                    <button class="btn btn-light border" type="button" onclick="togglePassword()"><i class="bi bi-eye" id="passwordIcon"></i></button>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2.5 shadow-sm" style="font-weight: 700; border-radius: 10px; background-color: var(--hijau, #198754);">
                Masuk Ke Aplikasi
            </button>
        </form>
    </div>

    <div class="text-center mt-4 p-3 bg-light border rounded-3" style="font-size: .82rem;">
        <span class="text-muted">💡 Akun admin default:</span><br>
        <code class="text-dark fw-bold">admin@futsalku.com</code> / <code class="text-dark fw-bold">password</code>
    </div>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById('passwordField');
    const passwordIcon = document.getElementById('passwordIcon');
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        passwordIcon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        passwordField.type = 'password';
        passwordIcon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>

<?php require 'views/includes/footer.php'; ?>