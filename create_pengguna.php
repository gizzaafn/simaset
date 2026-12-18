<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/PenggunaModel.php';

$errors = [];
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitizeInput($_POST['nama'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $errors = validatePenggunaInput($nama, $email);

    if (empty($errors)) {
        try {
            $database = new Database();
            $penggunaModel = new PenggunaModel($database->getConnection());

            if ($penggunaModel->isEmailExists($email)) {
                $errors[] = 'Alamat email tersebut sudah terdaftar. Gunakan email lain.';
            } else {
                $penggunaModel->create($nama, $email);
                setFlashMessage('success', 'Berhasil!', 'Data pengguna baru berhasil ditambahkan.');
                redirectTo('index.php');
            }
        } catch (Throwable $exception) {
            $errors[] = 'Terjadi kesalahan saat menyimpan data: ' . $exception->getMessage();
        }
    }
}

$pageTitle = 'Tambah Pengguna - SIMASET';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="mb-3">
            <h1 class="page-title">Tambah Pengguna</h1>
            <p class="page-subtitle">Masukkan nama dan alamat email pengguna baru.</p>
        </div>

        <div class="box-surface p-4">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    <strong>Gagal menyimpan data:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?= escapeHtml($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="create_pengguna.php" novalidate>
                <div class="mb-3">
                    <label for="nama" class="form-label form-label-basic">Nama</label>
                    <input type="text" class="form-control form-control-basic" id="nama" name="nama"
                           maxlength="100" required
                           value="<?= escapeHtml($nama); ?>"
                           placeholder="Masukkan nama pengguna">
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label form-label-basic">Email</label>
                    <input type="email" class="form-control form-control-basic" id="email" name="email"
                           maxlength="100" required
                           value="<?= escapeHtml($email); ?>"
                           placeholder="contoh: wawan@ipwija.ac.id">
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
