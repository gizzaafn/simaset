<?php

class ProdukModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // Ambil semua data produk
    public function getAll(): array
    {
        $sql = 'SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }

    // Ambil satu produk berdasarkan ID
    public function getById(int $idProduk): ?array
    {
        $sql = 'SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ? LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $idProduk);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    // Tambah produk baru
    public function create(string $namaProduk, int $harga, int $stok): bool
    {
        $sql = 'INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('sii', $namaProduk, $harga, $stok);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    // Update data produk
    public function update(int $idProduk, string $namaProduk, int $harga, int $stok): bool
    {
        $sql = 'UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('siii', $namaProduk, $harga, $stok, $idProduk);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    // Hapus data produk
    public function delete(int $idProduk): bool
    {
        $sql = 'DELETE FROM produk WHERE id_produk = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $idProduk);
        $stmt->execute();
        $affectedRows = $stmt->affected_rows;
        $stmt->close();

        return $affectedRows > 0;
    }
}
