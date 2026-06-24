<?php

require_once __DIR__ . '/../models/LapanganModel.php';

class LapanganController
{
    private LapanganModel $lapanganModel;

    public function __construct(PDO $pdo)
    {
        $this->lapanganModel = new LapanganModel($pdo);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Ambil semua lapangan
     */
    public function index(): array
    {
        return $this->lapanganModel->getAllLapangan();
    }

    /**
     * Detail lapangan
     */
    public function show(int $id): ?array
    {
        return $this->lapanganModel->getLapanganById($id);
    }

    /**
     * Tambah lapangan
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $success = $this->lapanganModel->createLapangan(
            trim($_POST['nama_lapangan']),
            trim($_POST['jenis_lapangan']),
            (int) $_POST['harga_per_jam'],
            trim($_POST['deskripsi']),
            $_POST['status'] ?? 'tersedia'
        );

        $_SESSION[$success ? 'success' : 'error'] =
            $success
            ? 'Lapangan berhasil ditambahkan'
            : 'Gagal menambahkan lapangan';
    }

    /**
     * Update lapangan
     */
    public function update(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $id_lapangan = (int) ($_GET['id'] ?? 0); 

    $success = $this->lapanganModel->updateLapangan(
        $id_lapangan,
        trim($_POST['nama_lapangan']),
        trim($_POST['jenis_lapangan']),
        (int) $_POST['harga_per_jam'],
        trim($_POST['deskripsi']),
        $_POST['status']
    );

    $_SESSION[$success ? 'success' : 'error'] =
        $success
        ? 'Lapangan berhasil diperbarui'
        : 'Gagal memperbarui lapangan';
}

    /**
     * Hapus lapangan
     */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $success = $this->lapanganModel->deleteLapangan(
            (int) $_POST['id_lapangan']
        );

        $_SESSION[$success ? 'success' : 'error'] =
            $success
            ? 'Lapangan berhasil dihapus'
            : 'Gagal menghapus lapangan';
    }

    /**
     * Lapangan tersedia
     */
    public function available(): array
    {
        return $this->lapanganModel->getAvailableLapangan();
    }
}