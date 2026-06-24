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

        // Logic penanganan upload gambar
        $namaGambar = null;
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['gambar']['tmp_name'];
            $fileName = $_FILES['gambar']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            // Validasi ekstensi yang diperbolehkan
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($fileExtension, $allowedExtensions)) {
                // Beri nama unik: lapangan_1719213456.jpg
                $namaGambar = 'lapangan_' . time() . '.' . $fileExtension;
                
                // Tentukan folder tujuan upload
                $uploadFileDir = 'public/assets/';
                
                // Buat folder jika belum ada
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }

                $dest_path = $uploadFileDir . $namaGambar;
                
                // Pindahkan file dari folder temporary ke folder public/assets/
                if (!move_uploaded_file($fileTmpPath, $dest_path)) {
                    $namaGambar = null; // Reset jika gagal move
                }
            }
        }

        $success = $this->lapanganModel->createLapangan(
            trim($_POST['nama_lapangan']),
            trim($_POST['jenis_lapangan']),
            (int) $_POST['harga_per_jam'],
            trim($_POST['deskripsi']),
            $_POST['status'] ?? 'tersedia',
            $namaGambar // Kirim nama gambar ke model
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
        
        // Ambil data lapangan lama dari DB untuk cek gambar lama
        $lapanganLama = $this->lapanganModel->getLapanganById($id_lapangan);
        $namaGambar = $lapanganLama['gambar'] ?? null; // Default pakai gambar lama

        // Cek apakah admin mengupload gambar baru
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['gambar']['tmp_name'];
            $fileName = $_FILES['gambar']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($fileExtension, $allowedExtensions)) {
                
                // Hapus gambar lama dari server jika ada, biar storage gak bengkak
                if (!empty($lapanganLama['gambar'])) {
                    $oldFilePath = 'public/assets/' . $lapanganLama['gambar'];
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }

                // Setup nama gambar baru
                $namaGambar = 'lapangan_' . time() . '.' . $fileExtension;
                $dest_path = 'public/assets/' . $namaGambar;
                
                move_uploaded_file($fileTmpPath, $dest_path);
            }
        }

        $success = $this->lapanganModel->updateLapangan(
            $id_lapangan,
            trim($_POST['nama_lapangan']),
            trim($_POST['jenis_lapangan']),
            (int) $_POST['harga_per_jam'],
            trim($_POST['deskripsi']),
            $_POST['status'],
            $namaGambar // Kirim nama gambar (bisa baru / tetap yang lama)
        );

        $_SESSION[$success ? 'success' : 'error'] =
            $success
            ? 'Lapangan berhasil diperbarui'
            : 'Gagal memperbarui lapangan';
    }

    /**
     * Hapus lapangan
     */
    /**
     * Hapus lapangan (Disesuaikan untuk request GET dari tag <a>)
     */
    public function delete(): void
    {
        // KUNCI: Ambil ID dari URL $_GET['id'] sesuai kiriman tag <a> di view
        $id_lapangan = (int) ($_GET['id'] ?? 0);

        if ($id_lapangan <= 0) {
            $_SESSION['error'] = 'ID lapangan tidak valid';
            return;
        }

        // Ambil data sebelum dihapus untuk menghapus gambarnya dari storage
        $lapangan = $this->lapanganModel->getLapanganById($id_lapangan);
        if ($lapangan && !empty($lapangan['gambar'])) {
            $filePath = 'public/assets/' . $lapangan['gambar'];
            if (file_exists($filePath)) {
                unlink($filePath); // Hapus file fisik gambar
            }
        }

        // Eksekusi hapus di database
        $success = $this->lapanganModel->deleteLapangan($id_lapangan);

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