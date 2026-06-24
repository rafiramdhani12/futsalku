<?php

class PembayaranModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Ambil semua pembayaran
     */
    public function getAllPembayaran(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                p.*,
                b.tanggal,
                b.jam_mulai,
                b.jam_selesai,
                u.nama AS nama_user,
                l.nama_lapangan
            FROM pembayaran p
            JOIN booking b ON p.id_booking = b.id_booking
            JOIN users u ON b.id_user = u.id_user
            JOIN lapangan l ON b.id_lapangan = l.id_lapangan
            ORDER BY p.tanggal_bayar DESC
        ");

        return $stmt->fetchAll();
    }

    /**
     * Ambil pembayaran berdasarkan ID
     */
    public function getPembayaranById(int $id_pembayaran): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                p.*,
                b.tanggal,        
                b.jam_mulai,
                b.jam_selesai,
                l.nama_lapangan  
            FROM pembayaran p
            JOIN booking b ON p.id_booking = b.id_booking
            JOIN lapangan l ON b.id_lapangan = l.id_lapangan
            WHERE b.id_user = :id_user
            ORDER BY p.tanggal_bayar DESC
        ");

        $stmt->execute([
            'id_pembayaran' => $id_pembayaran
        ]);

        $data = $stmt->fetch();

        return $data ?: null;
    }

    /**
     * Cari pembayaran berdasarkan booking
     */
    public function getPembayaranByBooking(int $id_booking): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM pembayaran
            WHERE id_booking = :id_booking
        ");

        $stmt->execute([
            'id_booking' => $id_booking
        ]);

        $data = $stmt->fetch();

        return $data ?: null;
    }

    /**
     * Ambil semua pembayaran milik user
     */
    public function getPembayaranByUser(int $id_user): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                p.*,
                l.nama_lapangan
            FROM pembayaran p
            JOIN booking b ON p.id_booking = b.id_booking
            JOIN lapangan l ON b.id_lapangan = l.id_lapangan
            WHERE b.id_user = :id_user
            ORDER BY p.tanggal_bayar DESC
        ");

        $stmt->execute([
            'id_user' => $id_user
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Tambah pembayaran baru
     */
    public function createPembayaran(
        int $id_booking,
        int $jumlah_bayar,
        string $metode_bayar,
        ?string $bukti_bayar = null,
        ?string $catatan = null,
        string $status_bayar = 'menunggu' // <-- Tambahkan parameter ini
    ): bool {

        $stmt = $this->pdo->prepare("
            INSERT INTO pembayaran
            (
                id_booking,
                jumlah_bayar,
                metode_bayar,
                bukti_bayar,
                catatan,
                status_bayar -- <-- Masukkan kolom status_bayar ke query
            )
            VALUES
            (
                :id_booking,
                :jumlah_bayar,
                :metode_bayar,
                :bukti_bayar,
                :catatan,
                :status_bayar -- <-- Bind nilainya di sini
            )
        ");

        return $stmt->execute([
            'id_booking' => $id_booking,
            'jumlah_bayar' => $jumlah_bayar,
            'metode_bayar' => $metode_bayar,
            'bukti_bayar' => $bukti_bayar,
            'catatan' => $catatan,
            'status_bayar' => $status_bayar // <-- Kirimkan datanya ke database
        ]);
    }

    /**
     * Update status pembayaran
     */
    public function updateStatusPembayaran(
        int $id_pembayaran,
        string $status_bayar
    ): bool {

        $allowedStatus = [
            'menunggu',
            'lunas',
            'gagal'
        ];

        if (!in_array($status_bayar, $allowedStatus)) {
            return false;
        }

        $stmt = $this->pdo->prepare("
            UPDATE pembayaran
            SET status_bayar = :status_bayar
            WHERE id_pembayaran = :id_pembayaran
        ");

        return $stmt->execute([
            'status_bayar' => $status_bayar,
            'id_pembayaran' => $id_pembayaran
        ]);
    }

    /**
     * Update bukti pembayaran
     */
    public function updateBuktiPembayaran(
        int $id_pembayaran,
        string $bukti_bayar
    ): bool {

        $stmt = $this->pdo->prepare("
            UPDATE pembayaran
            SET bukti_bayar = :bukti_bayar
            WHERE id_pembayaran = :id_pembayaran
        ");

        return $stmt->execute([
            'bukti_bayar' => $bukti_bayar,
            'id_pembayaran' => $id_pembayaran
        ]);
    }

    /**
     * Hapus pembayaran
     */
    public function deletePembayaran(
        int $id_pembayaran
    ): bool {

        $stmt = $this->pdo->prepare("
            DELETE FROM pembayaran
            WHERE id_pembayaran = :id_pembayaran
        ");

        return $stmt->execute([
            'id_pembayaran' => $id_pembayaran
        ]);
    }

    /**
     * Ambil pembayaran yang menunggu verifikasi
     */
    public function getPendingPembayaran(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                p.*,
                u.nama AS nama_user,
                l.nama_lapangan
            FROM pembayaran p
            JOIN booking b ON p.id_booking = b.id_booking
            JOIN users u ON b.id_user = u.id_user
            JOIN lapangan l ON b.id_lapangan = l.id_lapangan
            WHERE p.status_bayar = 'menunggu'
            ORDER BY p.tanggal_bayar DESC
        ");

        return $stmt->fetchAll();
    }
}