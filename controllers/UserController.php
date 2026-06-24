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
     * Daftar semua user
     */
    public function index()
    {
        return $this->userModel->getAllUsers();
    }

    /**
     * Detail user
     */
    public function show($id_user)
    {
        return $this->userModel->getUserById($id_user);
    }

    /**
     * Update user
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $id_user = $_POST['id_user'];
        $nama = trim($_POST['nama']);
        $email = trim($_POST['email']);
        $no_hp = trim($_POST['no_hp']);

        $success = $this->userModel->updateUser(
            $id_user,
            $nama,
            $email,
            $no_hp
        );

        if ($success) {
            $_SESSION['success'] = 'User berhasil diperbarui';
        } else {
            $_SESSION['error'] = 'Gagal memperbarui user';
        }

        header('Location: users.php');
        exit;
    }

    /**
     * Hapus user
     */
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $id_user = $_POST['id_user'];

        $success = $this->userModel->deleteUser($id_user);

        if ($success) {
            $_SESSION['success'] = 'User berhasil dihapus';
        } else {
            $_SESSION['error'] = 'Gagal menghapus user';
        }

        header('Location: users.php');
        exit;
    }
}