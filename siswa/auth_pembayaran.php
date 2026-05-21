<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_login'])) {
    header("Location: ../login.php");
    exit();
}

$id_siswa = $_SESSION['user_login']['id'];

// Cek status pembayaran di database
$query = mysqli_query($conn, "SELECT status_pembayaran FROM pendaftaran WHERE id_siswa = '$id_siswa' LIMIT 1");
$status_pembayaran = 'Pending';

if ($query && mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
    $status_pembayaran = $data['status_pembayaran'];
}

// Jika belum berhasil (Lunas), lempar ke halaman pembayaran
if ($status_pembayaran !== 'Berhasil') {
    header("Location: pembayaran.php");
    exit();
}
?>


