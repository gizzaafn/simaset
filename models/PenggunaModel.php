<?php

class PenggunaModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // Ambil semua data pengguna
    public function getAll(): array
    {
        $sql = 'SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }

    // Ambil satu pengguna berdasarkan ID
    public function getById(int $idPengguna): ?array
    {
        $sql = 'SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ? LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $idPengguna);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    // Cek apakah email sudah dipakai (kecuali ID tertentu saat edit)
    public function isEmailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $sql = 'SELECT id_pengguna FROM pengguna WHERE email = ? AND id_pengguna <> ? LIMIT 1';
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('si', $email, $excludeId);
        } else {
            $sql = 'SELECT id_pengguna FROM pengguna WHERE email = ? LIMIT 1';
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('s', $email);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    // Tambah pengguna baru
    public function create(string $nama, string $email): bool
    {
        $sql = 'INSERT INTO pengguna (nama, email) VALUES (?, ?)';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ss', $nama, $email);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    // Update data pengguna
    public function update(int $idPengguna, string $nama, string $email): bool
    {
        $sql = 'UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ssi', $nama, $email, $idPengguna);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    // Hapus data pengguna
    public function delete(int $idPengguna): bool
    {
        $sql = 'DELETE FROM pengguna WHERE id_pengguna = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $idPengguna);
        $stmt->execute();
        $affectedRows = $stmt->affected_rows;
        $stmt->close();

        return $affectedRows > 0;
    }
}
