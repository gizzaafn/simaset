<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/PenggunaModel.php';

$idRaw = $_GET['id'] ?? $_POST['id_pengguna'] ?? '';
if (filter_var($idRaw, FILTER_VALIDATE_INT) === false || (int) $idRaw <= 0) {
    setFlashMessage('error', 'Parameter Tidak Valid', 'ID pengguna tidak valid atau tidak disertakan.');
    redirectTo('index.php');
}
$idPengguna = (int) $idRaw;

try {
    $database = new Database();
    $penggunaModel = new PenggunaModel($database->getConnection());
    $existingData = $penggunaModel->getById($idPengguna);
} catch (Throwable $exception) {
    setFlashMessage('error', 'Kesalahan Database', $exception->getMessage());
    redirectTo('index.php');
}

// Redirect jika ID pengguna tidak ada di database
if ($existingData === null) {
    setFlashMessage('error', 'Data Tidak Ditemukan', 'Data pengguna dengan ID #' . $idPengguna . ' tidak ditemukan di database.');
    redirectTo('index.php');
}

$errors = [];
$nama = $existingData['nama'];
$email = $existingData['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitizeInput($_POST['nama'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $errors = validatePenggunaInput($nama, $email);

    if (empty($errors)) {
        try {
            if ($penggunaModel->isEmailExists($email, $idPengguna)) {
                $errors[] = 'Alamat email sudah digunakan oleh pengguna lain.';
            } else {
                $penggunaModel->update($idPengguna, $nama, $email);
                setFlashMessage('success', 'Berhasil Diperbarui!', 'Data pengguna berhasil diubah.');
                redirectTo('index.php');
            }
        } catch (Throwable $exception) {
            $errors[] = 'Gagal memperbarui data: ' . $exception->getMessage();
        }
    }
}

$pageTitle = 'Edit Pengguna - SIMASET';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="mb-3">
            <h1 class="page-title">Edit Pengguna</h1>
            <p class="page-subtitle">Ubah data pengguna #<?= escapeHtml($idPengguna); ?>.</p>
        </div>

        <div class="box-surface p-4">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    <strong>Gagal memperbarui data:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?= escapeHtml($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="update_pengguna.php?id=<?= escapeHtml($idPengguna); ?>" novalidate>
                <input type="hidden" name="id_pengguna" value="<?= escapeHtml($idPengguna); ?>">

                <div class="mb-3">
                    <label for="nama" class="form-label form-label-basic">Nama</label>
                    <input type="text" class="form-control form-control-basic" id="nama" name="nama"
                           maxlength="100" required
                           value="<?= escapeHtml($nama); ?>">
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label form-label-basic">Email</label>
                    <input type="email" class="form-control form-control-basic" id="email" name="email"
                           maxlength="100" required
                           value="<?= escapeHtml($email); ?>">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-action px-3 py-2">Batal</a>
                    <button type="submit" class="btn btn-dark-basic">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
