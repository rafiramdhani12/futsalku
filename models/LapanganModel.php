<?php

class LapanganModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllLapangan()
    {
        $stmt = $this->pdo->query("
            SELECT *
            FROM lapangan
            ORDER BY id_lapangan DESC
        ");

        return $stmt->fetchAll();
    }

    public function getLapanganById($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM lapangan
            WHERE id_lapangan = :id
        ");

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    // KUNCI 1: Tambahkan parameter $gambar di fungsi create
    public function createLapangan(
        $nama,
        $jenis,
        $harga,
        $deskripsi,
        $status = 'tersedia',
        $gambar = null // Nilai default null jika admin tidak upload gambar
    ) {

        $stmt = $this->pdo->prepare("
            INSERT INTO lapangan
            (
                nama_lapangan,
                jenis_lapangan,
                harga_per_jam,
                deskripsi,
                status,
                gambar 
            )
            VALUES
            (
                :nama,
                :jenis,
                :harga,
                :deskripsi,
                :status,
                :gambar
            )
        ");

        return $stmt->execute([
            'nama' => $nama,
            'jenis' => $jenis,
            'harga' => $harga,
            'deskripsi' => $deskripsi,
            'status' => $status,
            'gambar' => $gambar
        ]);
    }

    // KUNCI 2: Tambahkan parameter $gambar di fungsi update
    public function updateLapangan(
        $id,
        $nama,
        $jenis,
        $harga,
        $deskripsi,
        $status,
        $gambar = null
    ) {

        $stmt = $this->pdo->prepare("
            UPDATE lapangan
            SET
                nama_lapangan = :nama,
                jenis_lapangan = :jenis,
                harga_per_jam = :harga,
                deskripsi = :deskripsi,
                status = :status,
                gambar = :gambar
            WHERE id_lapangan = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'nama' => $nama,
            'jenis' => $jenis,
            'harga' => $harga,
            'deskripsi' => $deskripsi,
            'status' => $status,
            'gambar' => $gambar
        ]);
    }

    public function deleteLapangan($id)
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM lapangan
            WHERE id_lapangan = :id
        ");

        return $stmt->execute([
            'id' => $id
        ]);
    }

    public function getAvailableLapangan()
    {
        $stmt = $this->pdo->query("
            SELECT *
            FROM lapangan
            WHERE status = 'tersedia'
        ");

        return $stmt->fetchAll();
    }
}