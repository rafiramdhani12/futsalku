<?php

require_once __DIR__ . '/../models/PembayaranModel.php';
require_once __DIR__ . '/../models/BookingModel.php';

class PembayaranController
{
    private PembayaranModel $pembayaranModel;
    private BookingModel $bookingModel;

    public function __construct(PDO $pdo)
    {
        $this->pembayaranModel = new PembayaranModel($pdo);
        $this->bookingModel = new BookingModel($pdo);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Semua pembayaran
     */
    public function index(): array
    {
        return $this->pembayaranModel->getAllPembayaran();
    }

    /**
     * Menampilkan Form Input Pembayaran Kasir (Sisi Admin)
     */
    public function create(): void
    {
        // 1. Ambil data booking yang masih pending untuk isi dropdown biasa
        // Method getPendingBookings() diambil dari BookingModel lu
        $unpaidBookings = $this->bookingModel->getPendingBookings();
        
        // 2. Ambil ID booking dari parameter URL (?id_booking=3)
        $id_booking_request = isset($_GET['id_booking']) ? (int)$_GET['id_booking'] : 0;
        
        // 3. JIKA ada request ID booking spesifik lewat URL, pastikan datanya masuk ke list dropdown meskipun statusnya bukan pending
        if ($id_booking_request > 0) {
            $isExist = false;
            foreach ($unpaidBookings as $bb) {
                if ($bb['id_booking'] == $id_booking_request) {
                    $isExist = true;
                    break;
                }
            }
            
            // Kalau data id_booking dari URL belum masuk ke list, paksa ambil dari database dan gabungkan
            if (!$isExist) {
                $requestedBooking = $this->bookingModel->getBookingById($id_booking_request);
                if ($requestedBooking) {
                    $unpaidBookings[] = $requestedBooking;
                }
            }
        }

        // 4. Baru include file tampilannya
        require 'views/pages/pembayaran/create.php';
    }

    /**
     * Detail pembayaran
     */
    public function show(int $id_pembayaran): ?array
    {
        return $this->pembayaranModel->getPembayaranById($id_pembayaran);
    }

    /**
     * Pembayaran milik user
     */
    public function userPayments(int $id_user): array
    {
        return $this->pembayaranModel->getPembayaranByUser($id_user);
    }

    /**
     * Buat pembayaran baru
     */
    /**
     * Buat pembayaran baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $id_booking = (int) $_POST['id_booking'];
        $jumlah_bayar = (int) $_POST['jumlah_bayar'];
        $metode_bayar = $_POST['metode_bayar'];
        $status_bayar = $_POST['status_bayar'] ?? 'menunggu'; // <-- Tangkap inputan dari form
        $catatan = $_POST['catatan'] ?? null;

        // 1. Panggil model dengan menyertakan status_bayar di argumen terakhir
        $success = $this->pembayaranModel->createPembayaran(
            $id_booking,
            $jumlah_bayar,
            $metode_bayar,
            $_POST['bukti_bayar'] ?? null,
            $catatan,
            $status_bayar // <-- Teruskan status_bayar ke model
        );

        // 2. Jika sukses disimpan dan status bayarnya 'lunas', otomatis ubah status sewa di tabel booking menjadi 'disetujui'
        if ($success && $status_bayar === 'lunas') {
            $this->bookingModel->updateStatusBooking($id_booking, 'disetujui');
        }

        $_SESSION[$success ? 'success' : 'error'] =
            $success
            ? 'Pembayaran berhasil disimpan dan status diperbarui!'
            : 'Pembayaran gagal disimpan';
    }

    /**
     * Setujui pembayaran
     * pembayaran -> lunas
     * booking -> disetujui
     */
    public function approve(int $id_pembayaran): bool
    {
        $payment = $this->pembayaranModel
            ->getPembayaranById($id_pembayaran);

        if (!$payment) {
            return false;
        }

        $this->pembayaranModel->updateStatusPembayaran(
            $id_pembayaran,
            'lunas'
        );

        $this->bookingModel->updateStatusBooking(
            $payment['id_booking'],
            'disetujui'
        );

        return true;
    }

    /**
     * Tolak pembayaran
     * pembayaran -> gagal
     */
    public function reject(
        int $id_pembayaran,
        string $catatan = ''
    ): bool {

        $payment = $this->pembayaranModel
            ->getPembayaranById($id_pembayaran);

        if (!$payment) {
            return false;
        }

        $this->pembayaranModel->updateStatusPembayaran(
            $id_pembayaran,
            'gagal'
        );

        return true;
    }

    /**
     * Upload ulang bukti pembayaran
     */
    public function updateProof(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $success = $this->pembayaranModel
            ->updateBuktiPembayaran(
                (int) $_POST['id_pembayaran'],
                $_POST['bukti_bayar']
            );

        $_SESSION[$success ? 'success' : 'error'] =
            $success
            ? 'Bukti pembayaran berhasil diperbarui'
            : 'Gagal memperbarui bukti pembayaran';
    }

    /**
     * Hapus pembayaran
     */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $success = $this->pembayaranModel
            ->deletePembayaran(
                (int) $_POST['id_pembayaran']
            );

        $_SESSION[$success ? 'success' : 'error'] =
            $success
            ? 'Pembayaran berhasil dihapus'
            : 'Gagal menghapus pembayaran';
    }

    /**
     * Pembayaran menunggu verifikasi
     */
    public function pending(): array
    {
        return $this->pembayaranModel
            ->getPendingPembayaran();
    }
}