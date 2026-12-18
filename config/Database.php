<?php

class Database
{
    private const DB_HOST = '127.0.0.1';
    private const DB_PORT = 3306;
    private const DB_USER = 'root';
    private const DB_PASS = '';
    private const DB_NAME = 'simaset';

    private ?mysqli $connection = null;

    // Buka koneksi MySQLi (dipakai ulang jika sudah aktif)
    public function getConnection(): mysqli
    {
        if ($this->connection instanceof mysqli) {
            return $this->connection;
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $conn = new mysqli(
                self::DB_HOST,
                self::DB_USER,
                self::DB_PASS,
                self::DB_NAME,
                self::DB_PORT
            );
            $conn->set_charset('utf8');
            $this->connection = $conn;

            return $this->connection;
        } catch (mysqli_sql_exception $exception) {
            throw new RuntimeException(
                'Gagal terhubung ke database SIMASET. Pastikan MySQL Laragon berjalan dan database `simaset` sudah dibuat. Detail: ' . $exception->getMessage()
            );
        }
    }

    // Tutup koneksi database
    public function closeConnection(): void
    {
        if ($this->connection instanceof mysqli) {
            $this->connection->close();
            $this->connection = null;
        }
    }
}
