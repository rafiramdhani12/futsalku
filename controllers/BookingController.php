<?php

require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/LapanganModel.php';

class BookingController
{
    private BookingModel $bookingModel;
    private LapanganModel $lapanganModel;

    public function __construct(PDO $pdo)
    {
        $this->bookingModel = new BookingModel($pdo);
        $this->lapanganModel = new LapanganModel($pdo);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Semua booking
     */
    /**
     * Tampilan Dashboard Admin & Kelola Booking
     */
    public function index(): array
    {
        // 1. Ambil semua data booking untuk keperluan tabel/riwayat admin
        $allBookings = $this->bookingModel->getAllBookings();

        // 2. Jika user yang login adalah admin, hitung ringkasan statistiknya sekalian
        $ringkasan = [];
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            $stats = $this->bookingModel->getRingkasanBisnis();
            
            // Ambil total unit lapangan terdaftar
            $totalLapangan = count($this->lapanganModel->getAllLapangan());

            $ringkasan = [
                'total_booking' => $stats['total_booking'],
                'pending_bayar' => $stats['pending_bayar'],
                'total_lapangan' => $totalLapangan,
                'pendapatan'    => $stats['pendapatan']
            ];
        }

        // Return datanya dalam bentuk array berpasangan biar gampang dipecah
        return [
            'bookings'  => $allBookings,
            'ringkasan' => $ringkasan
        ];
    }

    public function create(): void
    {
        $availableLapangan = $this->lapanganModel->getAvailableLapangan();
        
        $allBookings = $this->bookingModel->getAllBookings();
        
        require 'views/pages/booking/create.php';
    }

    /**
     * Detail booking
     */
    public function show(int $id): ?array
    {
        return $this->bookingModel->getBookingById($id);
    }

    /**
     * Booking milik user tertentu
     */
    public function userBookings(int $id_user): array
    {
        return $this->bookingModel->getBookingsByUser($id_user);
    }

    /**
     * Buat booking baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $id_user = (int) $_SESSION['id_user'];
        $id_lapangan = (int) $_POST['id_lapangan'];

        $tanggal = $_POST['tanggal'];
        $jam_mulai = $_POST['jam_mulai'];
        $jam_selesai = $_POST['jam_selesai'];

        $lapangan = $this->lapanganModel->getLapanganById($id_lapangan);

        if (!$lapangan) {
            $_SESSION['error'] = 'Lapangan tidak ditemukan';
            return;
        }

        $jam1 = strtotime($jam_mulai);
        $jam2 = strtotime($jam_selesai);

        $durasiJam = ($jam2 - $jam1) / 3600;

        $totalHarga =
            $durasiJam *
            $lapangan['harga_per_jam'];

        $success = $this->bookingModel->createBooking(
            $id_user,
            $id_lapangan,
            $tanggal,
            $jam_mulai,
            $jam_selesai,
            $totalHarga
        );

        $_SESSION[$success ? 'success' : 'error'] =
            $success
            ? 'Booking berhasil dibuat'
            : 'Jadwal sudah terisi';
    }

    /**
     * Update booking
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $id_booking = (int) $_POST['id_booking'];
        $id_lapangan = (int) $_POST['id_lapangan'];

        $lapangan = $this->lapanganModel->getLapanganById(
            $id_lapangan
        );

        $jam1 = strtotime($_POST['jam_mulai']);
        $jam2 = strtotime($_POST['jam_selesai']);

        $durasiJam = ($jam2 - $jam1) / 3600;

        $totalHarga =
            $durasiJam *
            $lapangan['harga_per_jam'];

        $success = $this->bookingModel->updateBooking(
            $id_booking,
            $id_lapangan,
            $_POST['tanggal'],
            $_POST['jam_mulai'],
            $_POST['jam_selesai'],
            $totalHarga
        );

        $_SESSION[$success ? 'success' : 'error'] =
            $success
            ? 'Booking berhasil diperbarui'
            : 'Gagal memperbarui booking';
    }

    /**
     * Booking disetujui
     */
    public function approve(int $id_booking): bool
    {
        return $this->bookingModel->updateStatusBooking(
            $id_booking,
            'disetujui'
        );
    }

    /**
     * Booking selesai
     */
    public function finish(int $id_booking): bool
    {
        return $this->bookingModel->updateStatusBooking(
            $id_booking,
            'selesai'
        );
    }

    /**
     * Booking dibatalkan
     */
    public function cancel(int $id_booking): bool
    {
        return $this->bookingModel->updateStatusBooking(
            $id_booking,
            'dibatalkan'
        );
    }

    /**
     * Hapus booking
     */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $success = $this->bookingModel->deleteBooking(
            (int) $_POST['id_booking']
        );

        $_SESSION[$success ? 'success' : 'error'] =
            $success
            ? 'Booking berhasil dihapus'
            : 'Gagal menghapus booking';
    }

    /**
     * Booking pending
     */
    public function pending(): array
    {
        return $this->bookingModel->getPendingBookings();
    }
}