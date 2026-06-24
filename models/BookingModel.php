<?php

class BookingModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Ambil semua booking
     */
    public function getAllBookings(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                b.*,
                u.nama AS nama_user,
                l.nama_lapangan
            FROM booking b
            JOIN users u ON b.id_user = u.id_user
            JOIN lapangan l ON b.id_lapangan = l.id_lapangan
            ORDER BY b.created_at DESC
        ");

        return $stmt->fetchAll();
    }

    /**
     * Ambil booking berdasarkan ID
     */
    public function getBookingById(int $id_booking): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                b.*,
                u.nama AS nama_user,
                l.nama_lapangan
            FROM booking b
            JOIN users u ON b.id_user = u.id_user
            JOIN lapangan l ON b.id_lapangan = l.id_lapangan
            WHERE b.id_booking = :id_booking
        ");

        $stmt->execute([
            'id_booking' => $id_booking
        ]);

        $booking = $stmt->fetch();

        return $booking ?: null;
    }

    /**
     * Ambil semua booking milik user
     */
    public function getBookingsByUser(int $id_user): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                b.*,
                l.nama_lapangan
            FROM booking b
            JOIN lapangan l ON b.id_lapangan = l.id_lapangan
            WHERE b.id_user = :id_user
            ORDER BY b.created_at DESC
        ");

        $stmt->execute([
            'id_user' => $id_user
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Cek jadwal bentrok
     */
    /**
     * Cek jadwal bentrok
     */
    public function isScheduleAvailable(
        int $id_lapangan,
        string $tanggal,
        string $jam_mulai,
        string $jam_selesai
    ): bool {

        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as total
            FROM booking
            WHERE id_lapangan = :id_lapangan
            AND tanggal = :tanggal
            -- KUNCI PERBAIKAN: Hanya kunci jam jika statusnya sedang pending atau disetujui
            AND status IN ('pending', 'disetujui')
            AND (
                jam_mulai < :jam_selesai
                AND
                jam_selesai > :jam_mulai
            )
        ");

        $stmt->execute([
            'id_lapangan' => $id_lapangan,
            'tanggal' => $tanggal,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai
        ]);

        return $stmt->fetchColumn() == 0;
    }

    /**
     * Buat booking baru
     */
    public function createBooking(
        int $id_user,
        int $id_lapangan,
        string $tanggal,
        string $jam_mulai,
        string $jam_selesai,
        int $total_harga
    ): bool {

        if (
            !$this->isScheduleAvailable(
                $id_lapangan,
                $tanggal,
                $jam_mulai,
                $jam_selesai
            )
        ) {
            return false;
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO booking
            (
                id_user,
                id_lapangan,
                tanggal,
                jam_mulai,
                jam_selesai,
                total_harga
            )
            VALUES
            (
                :id_user,
                :id_lapangan,
                :tanggal,
                :jam_mulai,
                :jam_selesai,
                :total_harga
            )
        ");

        return $stmt->execute([
            'id_user' => $id_user,
            'id_lapangan' => $id_lapangan,
            'tanggal' => $tanggal,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
            'total_harga' => $total_harga
        ]);
    }

    /**
     * Update status booking
     */
    public function updateStatusBooking(
        int $id_booking,
        string $status
    ): bool {

        $allowedStatus = [
            'pending',
            'disetujui',
            'selesai',
            'dibatalkan'
        ];

        if (!in_array($status, $allowedStatus)) {
            return false;
        }

        $stmt = $this->pdo->prepare("
            UPDATE booking
            SET status = :status
            WHERE id_booking = :id_booking
        ");

        return $stmt->execute([
            'status' => $status,
            'id_booking' => $id_booking
        ]);
    }

    /**
     * Edit booking
     */
    public function updateBooking(
        int $id_booking,
        int $id_lapangan,
        string $tanggal,
        string $jam_mulai,
        string $jam_selesai,
        int $total_harga
    ): bool {

        $stmt = $this->pdo->prepare("
            UPDATE booking
            SET
                id_lapangan = :id_lapangan,
                tanggal = :tanggal,
                jam_mulai = :jam_mulai,
                jam_selesai = :jam_selesai,
                total_harga = :total_harga
            WHERE id_booking = :id_booking
        ");

        return $stmt->execute([
            'id_booking' => $id_booking,
            'id_lapangan' => $id_lapangan,
            'tanggal' => $tanggal,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
            'total_harga' => $total_harga
        ]);
    }

    /**
     * Hapus booking
     */
    public function deleteBooking(int $id_booking): bool
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM booking
            WHERE id_booking = :id_booking
        ");

        return $stmt->execute([
            'id_booking' => $id_booking
        ]);
    }

    /**
     * Booking yang masih pending
     */
    public function getPendingBookings(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                b.*,
                u.nama AS nama_user,
                l.nama_lapangan
            FROM booking b
            JOIN users u ON b.id_user = u.id_user
            JOIN lapangan l ON b.id_lapangan = l.id_lapangan
            WHERE b.status = 'pending'
            ORDER BY b.created_at DESC
        ");

        return $stmt->fetchAll();
    }

    public function getRingkasanBisnis(): array
{
    // 1. Hitung total transaksi booking (yang bukan dibatalkan)
    $sqlTotal = "SELECT COUNT(*) as total FROM booking WHERE status != 'dibatalkan'";
    $stmtTotal = $this->pdo->query($sqlTotal);
    $totalBooking = $stmtTotal->fetch()['total'] ?? 0;

    // 2. Hitung booking yang berstatus pending (menunggu verifikasi bayar)
    $sqlPending = "SELECT COUNT(*) as total FROM booking WHERE status = 'pending'";
    $stmtPending = $this->pdo->query($sqlPending);
    $pendingBayar = $stmtPending->fetch()['total'] ?? 0;

    // 3. Hitung total uang masuk dari booking yang berstatus 'disetujui' atau 'selesai'
    $sqlOmset = "SELECT SUM(total_harga) as total FROM booking WHERE status IN ('disetujui', 'selesai')";
    $stmtOmset = $this->pdo->query($sqlOmset);
    $pendapatan = $stmtOmset->fetch()['total'] ?? 0;

    return [
        'total_booking' => $totalBooking,
        'pending_bayar' => $pendingBayar,
        'pendapatan'    => $pendapatan
    ];
}
}