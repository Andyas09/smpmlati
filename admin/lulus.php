<?php
session_start();
require '../koneksi.php';

if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $id = intval($_GET['id']);
    $aksi = $_GET['aksi'];

    if ($aksi === 'lulus') {
        $query = mysqli_query($conn, "UPDATE pendaftaran SET status = 'Lulus' WHERE id = $id");
    } elseif ($aksi === 'tidak_lulus') {
        $query = mysqli_query($conn, "UPDATE pendaftaran SET status = 'Tidak Lulus' WHERE id = $id");
    } elseif ($aksi === 'batal') {
        $query = mysqli_query($conn, "UPDATE pendaftaran SET status = 'Diverifikasi' WHERE id = $id");
    }

    if ($query) {
        session_start();
        $_SESSION['success'] = 'Status berhasil diperbarui.';
    } else {
        session_start();
        $_SESSION['error'] = 'Gagal memperbarui status.';
    }

    header("Location: verifikasi_final.php");
    exit;
}
?>
