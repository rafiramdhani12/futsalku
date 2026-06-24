<?php 

class UserModel {
    private $pdo;

    // Konstruktor untuk menyambungkan koneksi PDO database
    public function __construct($pdo) {
        $this->pdo = $pdo; 
    }

    // 1. Ambil semua data user (untuk halaman admin)
    public function getAllUsers() {
        $stmt = $this->pdo->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // KUNCI BARU 1: Ambil semua data user + total booking mereka (Biar gak eror lagi!)
    public function getAllUsersWithStats(): array
    {
        $stmt = $this->pdo->prepare("
            SELECT u.*, COUNT(b.id_booking) as total_booking
            FROM users u
            LEFT JOIN booking b ON u.id_user = b.id_user
            GROUP BY u.id_user
            ORDER BY u.role ASC, u.nama ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // KUNCI BARU 2: Fitur Hapus Pelanggan (Hanya role pelanggan yang bisa dihapus)
    public function deletePelanggan(int $id_user): bool
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM users 
            WHERE id_user = :id_user AND role = 'pelanggan'
        ");
        return $stmt->execute(['id_user' => $id_user]);
    }

    // 2. Cari user berdasarkan ID (untuk profil atau detail user)
    public function getUserById($id_user) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id_user = :id_user");
        $stmt->execute(['id_user' => $id_user]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. Cari user berdasarkan Email (Sangat penting untuk fitur LOGIN)
    public function getUserByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 4. Tambah user baru (Sangat penting untuk fitur REGISTRASI)
    public function registerUser($nama, $email, $password, $no_hp, $role = 'pelanggan') {
        // Amankan password dengan bcript / password_hash bawaan PHP
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO users (nama, email, password, no_hp, role) 
                VALUES (:nama, :email, :password, :no_hp, :role)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'nama' => $nama,
            'email' => $email,
            'password' => $hashedPassword,
            'no_hp' => $no_hp,
            'role' => $role
        ]);
    }
}

?>