<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/PenggunaModel.php';
require_once __DIR__ . '/models/ProdukModel.php';

$dbError = null;
$listPengguna = [];
$listProduk = [];

try {
    $database = new Database();
    $connection = $database->getConnection();

    $penggunaModel = new PenggunaModel($connection);
    $produkModel = new ProdukModel($connection);

    $listPengguna = $penggunaModel->getAll();
    $listProduk = $produkModel->getAll();
} catch (Throwable $error) {
    $dbError = $error->getMessage();
}

$pageTitle = 'SIMASET - Sistem Manajemen Data';
require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-4">
    <h1 class="page-title">Sistem Manajemen Data (SIMASET)</h1>
    <p class="page-subtitle">Pengelolaan Data Pengguna dan Produk</p>
</div>

<?php if ($dbError !== null): ?>
    <div class="alert alert-danger mb-4" role="alert">
        <?= escapeHtml($dbError); ?>
    </div>
<?php endif; ?>

<div class="mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
        <h2 class="section-heading">Daftar Pengguna</h2>
        <a href="create_pengguna.php" class="btn btn-dark-basic">
            + Tambah Pengguna
        </a>
    </div>

    <div class="box-surface">
        <div class="table-responsive">
            <table class="table table-basic">
                <thead>
                    <tr>
                        <th style="width: 70px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th style="width: 165px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listPengguna)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Tidak ada data pengguna...
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($listPengguna as $idx => $pengguna): ?>
                            <tr>
                                <td><?= $idx + 1; ?></td>
                                <td><?= escapeHtml($pengguna['nama']); ?></td>
                                <td><?= escapeHtml($pengguna['email']); ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="update_pengguna.php?id=<?= (int) $pengguna['id_pengguna']; ?>"
                                           class="btn btn-action">
                                            Edit
                                        </a>
                                        <button type="button" class="btn btn-action btn-action-danger"
                                                onclick='confirmDelete("pengguna", <?= (int) $pengguna['id_pengguna']; ?>, <?= json_encode($pengguna['nama']); ?>)'>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
        <h2 class="section-heading">Daftar Produk</h2>
        <a href="create_produk.php" class="btn btn-dark-basic">
            + Tambah Produk
        </a>
    </div>

    <div class="box-surface">
        <div class="table-responsive">
            <table class="table table-basic">
                <thead>
                    <tr>
                        <th style="width: 70px;">No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th style="width: 165px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listProduk)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Tidak ada data produk...
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($listProduk as $idx => $produk): ?>
                            <tr>
                                <td><?= $idx + 1; ?></td>
                                <td><?= escapeHtml($produk['nama_produk']); ?></td>
                                <td><?= escapeHtml(formatRupiah((int) $produk['harga'])); ?></td>
                                <td><?= escapeHtml($produk['stok']); ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="update_produk.php?id=<?= (int) $produk['id_produk']; ?>"
                                           class="btn btn-action">
                                            Edit
                                        </a>
                                        <button type="button" class="btn btn-action btn-action-danger"
                                                onclick='confirmDelete("produk", <?= (int) $produk['id_produk']; ?>, <?= json_encode($produk['nama_produk']); ?>)'>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
