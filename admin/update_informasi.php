<?php
include '../koneksi.php';

$id = $_POST['id'];
$persyaratan = $_POST['syarat'];
$biaya = $_POST['biaya'];

mysqli_query($conn, "UPDATE informasi SET syarat='$persyaratan', biaya='$biaya' WHERE id='$id'");
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Berhasil</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Informasi berhasil diperbarui!',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'informasi.php';
        });
    </script>
</body>
</html>
