<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Bersihkan spasi berlebih pada input
function sanitizeInput($data): string
{
    return trim((string) $data);
}

// Escape output HTML agar aman dari XSS
function escapeHtml($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Validasi input form pengguna
function validatePenggunaInput(string $nama, string $email): array
{
    $errors = [];

    if ($nama === '') {
        $errors[] = 'Field Nama wajib diisi dan tidak boleh kosong.';
    } elseif (mb_strlen($nama) > 100) {
        $errors[] = 'Field Nama maksimal terdiri dari 100 karakter.';
    }

    if ($email === '') {
        $errors[] = 'Field Email wajib diisi dan tidak boleh kosong.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format Email tidak valid (contoh yang benar: nama@domain.ac.id).';
    } elseif (mb_strlen($email) > 100) {
        $errors[] = 'Field Email maksimal terdiri dari 100 karakter.';
    }

    return $errors;
}

// Validasi input form produk
function validateProdukInput(string $namaProduk, string $hargaRaw, string $stokRaw): array
{
    $errors = [];

    if ($namaProduk === '') {
        $errors[] = 'Field Nama Produk wajib diisi dan tidak boleh kosong.';
    } elseif (mb_strlen($namaProduk) > 100) {
        $errors[] = 'Field Nama Produk maksimal terdiri dari 100 karakter.';
    }

    if ($hargaRaw === '') {
        $errors[] = 'Field Harga wajib diisi.';
    } elseif (filter_var($hargaRaw, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Field Harga harus berupa angka bulat (tidak boleh teks/non-angka).';
    } elseif ((int) $hargaRaw < 0) {
        $errors[] = 'Field Harga tidak boleh bernilai negatif (minimal 0).';
    }

    if ($stokRaw === '') {
        $errors[] = 'Field Stok wajib diisi.';
    } elseif (filter_var($stokRaw, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Field Stok harus berupa angka bulat.';
    } elseif ((int) $stokRaw < 0) {
        $errors[] = 'Field Stok tidak boleh bernilai negatif (stok harus >= 0).';
    }

    return $errors;
}

// Simpan notifikasi sementara di session
function setFlashMessage(string $icon, string $title, string $text): void
{
    $_SESSION['flash_message'] = [
        'icon'  => $icon,
        'title' => $title,
        'text'  => $text,
    ];
}

// Ambil lalu hapus notifikasi session
function getFlashMessage(): ?array
{
    if (!isset($_SESSION['flash_message'])) {
        return null;
    }

    $message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
    return $message;
}

// Format angka ke Rupiah
function formatRupiah(int $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}

function redirectTo(string $url): void
{
    header('Location: ' . $url);
    exit;
}
