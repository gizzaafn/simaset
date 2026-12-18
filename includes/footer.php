<?php
$flashMessage = getFlashMessage();
?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    
// Konfirmasi hapus sebelum redirect ke delete.php
function confirmDelete(tableName, recordId, labelText) {
    Swal.fire({
        title: 'Konfirmasi Hapus Data',
        text: 'Apakah Anda yakin ingin menghapus "' + labelText + '"?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then(function (result) {
        if (result.isConfirmed) {
            window.location.href = 'delete.php?table=' + encodeURIComponent(tableName) + '&id=' + encodeURIComponent(recordId);
        }
    });
}

<?php if ($flashMessage !== null): ?>
Swal.fire({
    icon: <?= json_encode($flashMessage['icon']); ?>,
    title: <?= json_encode($flashMessage['title']); ?>,
    text: <?= json_encode($flashMessage['text']); ?>,
    confirmButtonColor: '#111827'
});
<?php endif; ?>
</script>
</body>
</html>
