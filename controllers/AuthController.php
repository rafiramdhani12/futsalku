<?php

require_once __DIR__ . '/../models/UserModel.php';

class AuthController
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
     * REGISTER
     */
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=register'); // PERBAIKAN URL
            exit;
        }

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');

        // Optional: lu bisa tambahin validasi konfirmasi password di sini kalau mau

        if (empty($nama) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'Semua field wajib diisi';
            header('Location: index.php?action=register'); // PERBAIKAN URL
            exit;
        }

        $success = $this->userModel->registerUser(
            $nama,
            $email,
            $password,
            $no_hp
        );

        if (!$success) {
            $_SESSION['error'] = 'Email sudah digunakan';
            header('Location: index.php?action=register'); // PERBAIKAN URL
            exit;
        }

        $_SESSION['success'] = 'Registrasi berhasil! Silakan login.';
        header('Location: index.php?action=login'); // PERBAIKAN URL
        exit;
    }

    /**
     * LOGIN
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=login'); // PERBAIKAN URL
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $user = $this->userModel->getUserByEmail($email);

        if (!$user) {
            $_SESSION['error'] = 'Email tidak ditemukan';
            header('Location: index.php?action=login'); // PERBAIKAN URL
            exit;
        }

        if (!password_verify($password, $user['password'])) {
            $_SESSION['error'] = 'Password salah';
            header('Location: index.php?action=login'); // PERBAIKAN URL
            exit;
        }

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // PERBAIKAN KEDUA: Karena role admin dan pelanggan diarahkan ke file view yang sama oleh index.php,
        // maka redirect login keduanya kompak dilempar ke action dashboard!
        header('Location: index.php?action=dashboard');
        exit;
    }

    /**
     * LOGOUT
     */
    public function logout()
    {
        session_destroy();

        header('Location: index.php?action=login'); // PERBAIKAN URL
        exit;
    }
}