<?php
session_start();
include 'koneksi.php';
$recaptchaSecret = '6Ld8NuUsAAAAAKqvijEFgoqI_GKv7Fjow-khvKSr';
$recaptchaResponse = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';

$host_server = $_SERVER['HTTP_HOST'] ?? '';
$is_local = (strpos($host_server, 'localhost') !== false || strpos($host_server, 'ngrok-free.app') !== false);

if (!$is_local) {
    if (empty($recaptchaResponse)) {
        $_SESSION['alert'] = ['type' => 'error', 'title' => 'Captcha Kosong', 'text' => 'Silakan centang Captcha terlebih dahulu!'];
        header('Location: daftar.php');
        exit;
    }

    // Menggunakan CURL dengan opsi tambahan agar lebih stabil di hosting
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'secret'   => $recaptchaSecret,
        'response' => $recaptchaResponse
    ]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);

    $verify = curl_exec($ch);
    curl_close($ch);

    $responseData = json_decode($verify);

    if (!$responseData || !$responseData->success) {
        $_SESSION['alert'] = ['type' => 'error', 'title' => 'Captcha Gagal', 'text' => 'Verifikasi captcha gagal! Silakan coba lagi.'];
        header('Location: daftar.php');
        exit;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi Kuota
    $q_kuota = mysqli_query($conn, "SELECT nilai FROM pengaturan WHERE nama_pengaturan = 'kuota_pendaftaran'");
    $kuota_setting = $q_kuota ? mysqli_fetch_assoc($q_kuota) : null;
    $KUOTA = $kuota_setting ? intval($kuota_setting['nilai']) : 20; // Batas kuota pendaftar dinamis
    
    $cek_kuota = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'Siswa'");
    $data_kuota = mysqli_fetch_assoc($cek_kuota);
    if ($data_kuota['total'] >= $KUOTA) {
        $_SESSION['alert'] = ['type' => 'error', 'title' => 'Gagal', 'text' => 'Mohon maaf, kuota pendaftaran sudah penuh!'];
        header('Location: daftar.php');
        exit;
    }

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jalur = mysqli_real_escape_string($conn, $_POST['jalur']);
    $whatsapp = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'Siswa';
    $status = 'Pending';

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE whatsapp='$whatsapp'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['alert'] = ['type' => 'error', 'title' => 'Gagal', 'text' => 'Nomor WhatsApp sudah terdaftar!'];
        header('Location: daftar.php');
    } else {
        $query = "INSERT INTO users (nama, jalur, whatsapp, password, role, status) 
                  VALUES ('$nama', '$jalur', '$whatsapp', '$password', '$role', '$status')";
        if (mysqli_query($conn, $query)) {
            $_SESSION['alert'] = ['type' => 'success', 'title' => 'Berhasil', 'text' => 'Akun berhasil didaftarkan!'];
            header('Location: login.php');
        } else {
            $_SESSION['alert'] = ['type' => 'error', 'title' => 'Error', 'text' => 'Gagal menyimpan akun'];
            header('Location: daftar.php');
        }
    }
    exit;
}
?>