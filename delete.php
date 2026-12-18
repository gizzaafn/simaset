<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/PenggunaModel.php';
require_once __DIR__ . '/models/ProdukModel.php';

$table = sanitizeInput($_GET['table'] ?? '');
$idRaw = sanitizeInput($_GET['id'] ?? '');

// Batasi nama tabel agar hanya pengguna atau produk
$allowedTables = ['pengguna', 'produk'];

if (!in_array($table, $allowedTables, true) || filter_var($idRaw, FILTER_VALIDATE_INT) === false || (int) $idRaw <= 0) {
    setFlashMessage(
        'error',
        'Akses Tidak Valid',
        'Parameter table atau id tidak valid/kosong. Penghapusan dibatalkan.'
    );
    redirectTo('index.php');
}

$recordId = (int) $idRaw;

try {
    $database = new Database();
    $connection = $database->getConnection();

    if ($table === 'pengguna') {
        $model = new PenggunaModel($connection);
        $deleted = $model->delete($recordId);
        $label = 'pengguna';
    } else {
        $model = new ProdukModel($connection);
        $deleted = $model->delete($recordId);
        $label = 'produk';
    }

    if ($deleted) {
        setFlashMessage('success', 'Terhapus!', 'Data ' . $label . ' berhasil dihapus dari database.');
    } else {
        setFlashMessage('error', 'Data Tidak Ditemukan', 'Data ' . $label . ' dengan ID #' . $recordId . ' tidak ditemukan.');
    }
} catch (Throwable $exception) {
    setFlashMessage('error', 'Gagal Menghapus', 'Terjadi kesalahan saat menghapus data: ' . $exception->getMessage());
}

redirectTo('index.php');
