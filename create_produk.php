<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/ProdukModel.php';

$errors = [];
$namaProduk = '';
$hargaRaw = '';
$stokRaw = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = sanitizeInput($_POST['nama_produk'] ?? '');
    $hargaRaw = sanitizeInput($_POST['harga'] ?? '');
    $stokRaw = sanitizeInput($_POST['stok'] ?? '');
    $errors = validateProdukInput($namaProduk, $hargaRaw, $stokRaw);

    if (empty($errors)) {
        try {
            $database = new Database();
            $produkModel = new ProdukModel($database->getConnection());
            $produkModel->create($namaProduk, (int) $hargaRaw, (int) $stokRaw);

            setFlashMessage('success', 'Berhasil!', 'Data produk baru berhasil ditambahkan.');
            redirectTo('index.php');
        } catch (Throwable $exception) {
            $errors[] = 'Terjadi kesalahan saat menyimpan produk: ' . $exception->getMessage();
        }
    }
}

$pageTitle = 'Tambah Produk - SIMASET';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="mb-3">
            <h1 class="page-title">Tambah Produk</h1>
            <p class="page-subtitle">Masukkan nama produk, harga, dan stok.</p>
        </div>

        <div class="box-surface p-4">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    <strong>Gagal menyimpan produk:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?= escapeHtml($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="create_produk.php" novalidate>
                <div class="mb-3">
                    <label for="nama_produk" class="form-label form-label-basic">Nama Produk</label>
                    <input type="text" class="form-control form-control-basic" id="nama_produk" name="nama_produk"
                           maxlength="100" required
                           value="<?= escapeHtml($namaProduk); ?>"
                           placeholder="Contoh: Macbook Pro 1 Tb">
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-7">
                        <label for="harga" class="form-label form-label-basic">Harga (Rp)</label>
                        <input type="text" inputmode="numeric" class="form-control form-control-basic" id="harga" name="harga"
                               required
                               value="<?= escapeHtml($hargaRaw); ?>"
                               placeholder="Contoh: 10000000">
                    </div>
                    <div class="col-sm-5">
                        <label for="stok" class="form-label form-label-basic">Stok</label>
                        <input type="number" min="0" class="form-control form-control-basic" id="stok" name="stok"
                               required
                               value="<?= escapeHtml($stokRaw); ?>"
                               placeholder="Contoh: 5">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-action px-3 py-2">Batal</a>
                    <button type="submit" class="btn btn-dark-basic">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
