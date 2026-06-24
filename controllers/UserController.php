<?php

require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    private UserModel $userModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel = new UserModel($pdo);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Daftar semua user + statistik booking untuk Admin
     */
    public function index(): array
    {
        return [
            'pelanggan' => $this->userModel->getAllUsersWithStats(), // Method lama yang di-filter 'pelanggan'
            'pegawai'   => $this->userModel->getAllAdminWithStats()  // Method baru khusus 'admin'
        ];
    }

    public function storePegawai(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $nama     = trim($_POST['nama']);
        $email    = trim($_POST['email']);
        $no_hp    = trim($_POST['no_hp']);
        $password = $_POST['password']; // Password bawaan akun pegawai baru

        // Validasi email ganda biar gak crash
        if ($this->userModel->getUserByEmail($email)) {
            $_SESSION['error'] = 'Email sudah terdaftar di sistem!';
            header('Location: index.php?action=users');
            exit;
        }

        $success = $this->userModel->registerPegawai($nama, $email, $password, $no_hp);

        $_SESSION[$success ? 'success' : 'error'] =
            $success ? 'Pegawai baru berhasil ditambahkan!' : 'Gagal menambahkan pegawai';

        header('Location: index.php?action=users');
        exit;
    }

    /**
     * Detail user
     */
    public function show(int $id_user): ?array
    {
        return $this->userModel->getUserById($id_user);
    }

    /**
     * Update user
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $id_user = (int) $_POST['id_user'];
        $nama = trim($_POST['nama']);
        $email = trim($_POST['email']);
        $no_hp = trim($_POST['no_hp']);

        // Pastikan di UserModel lu nanti ada method updateUser jika fitur edit profil/user dipakai
        $success = $this->userModel->updateUser(
            $id_user,
            $nama,
            $email,
            $no_hp
        );

        $_SESSION[$success ? 'success' : 'error'] =
            $success ? 'User berhasil diperbarui' : 'Gagal memperbarui user';

        header('Location: index.php?action=users');
        exit;
    }

    /**
     * Hapus user (POV Admin via GET Request dari tag <a>)
     */
    public function delete(): void
    {
        // KUNCI: Ambil dari $_GET['id'] karena dipicu oleh link <a> di tabel view, bukan form POST
        $id = (int)($_GET['id'] ?? 0);
        $currentLoggedInUser = $_SESSION['id_user'] ?? 0;

        // Cegah Admin menghapus dirinya sendiri yang sedang login atau menghapus ID tak valid
        if ($id !== $currentLoggedInUser && $id > 0) {
            $success = $this->userModel->deletePelanggan($id);
            
            $_SESSION[$success ? 'success' : 'error'] = 
                $success ? 'User berhasil dihapus' : 'Gagal menghapus user';
        } else {
            $_SESSION['error'] = 'Aksi menghapus user tidak valid!';
        }
        
        // Alihkan kembali ke halaman list users sesuai action framework lu
        header('Location: index.php?action=users');
        exit;
    }
}