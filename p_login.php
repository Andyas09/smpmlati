<?php
session_start();
include 'koneksi.php';
include 'whatsapp_helper.php';
$recaptchaSecret = '6LebWYwrAAAAAOSMDEFLAwB-frewRqeV38jUy7af';
$recaptchaResponse = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';

if (empty($recaptchaResponse)) {
    $_SESSION['alert'] = ['type' => 'error', 'title' => 'Captcha Kosong', 'text' => 'Silakan centang Captcha terlebih dahulu!'];
    header('Location: login.php');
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
curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4); // Seringkali hosting bermasalah dengan IPv6

$verify = curl_exec($ch);
curl_close($ch);

$responseData = json_decode($verify);

if (!$responseData || !$responseData->success) {
    $_SESSION['alert'] = [
        'type' => 'error', 
        'title' => 'Captcha Gagal', 
        'text' => 'Verifikasi captcha gagal! Pastikan koneksi server stabil dan Anda sudah mencentang captcha.'
    ];
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $whatsapp = mysqli_real_escape_string($conn, trim($_POST['whatsapp']));
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE whatsapp = '$whatsapp'");

    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_login'] = [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'jalur' => $user['jalur'],
                'whatsapp' => $user['whatsapp'],
                'role' => $user['role'],
                'status_bayar' => isset($user['status_pembayaran']) ? $user['status_pembayaran'] : 'Pending',

            ];

            if ($user['status'] === 'Pending') {
                $otp = rand(100000, 999999);
                $_SESSION['otp'] = $otp;
                $_SESSION['otp_expired'] = time() + 300;

                $message = "✨ Verifikasi Akun Anda ✨\n\nKode OTP Anda adalah: *$otp*\n\nJangan bagikan kode ini kepada siapa pun.\nKode ini berlaku selama 5 menit.\n\nTerima kasih telah mendaftar!";

                $result = sendWhatsApp($whatsapp, $message);

                if ($result['success']) {
                    $_SESSION['alert'] = [
                        'type' => 'info',
                        'title' => 'OTP Terkirim',
                        'text' => "Kode OTP telah dikirim ke WhatsApp Anda."
                    ];
                } else {
                    $_SESSION['alert'] = [
                        'type' => 'danger',
                        'title' => 'Gagal',
                        'text' => "Gagal mengirim OTP. Silakan coba lagi atau hubungi admin."
                    ];
                }

                header("Location: v_otp.php");
                exit;
            } elseif ($user['status'] === 'Aktif') {
                $_SESSION['alert'] = [
                    'type' => 'success',
                    'title' => 'Berhasil Masuk',
                    'text' => "Selamat datang, {$user['nama']}!"
                ];

                if ($user['role'] === 'Admin') {
                    header("Location: admin/dashboard.php");
                } else if ($user['role'] === 'Petugas') {
                    header("Location: petugas/dashboard.php");
                } else {
                    header("Location: siswa/dashboard.php");
                }
                exit;
            } else {
                $_SESSION['alert'] = ['type' => 'error', 'title' => 'Gagal', 'text' => 'Status akun tidak valid.'];
                header("Location: login.php");
                exit;
            }
        } else {
            $_SESSION['alert'] = ['type' => 'error', 'title' => 'Gagal', 'text' => 'Password salah!'];
            header('Location: login.php');
            exit;
        }
    } else {
        $_SESSION['alert'] = ['type' => 'error', 'title' => 'Gagal', 'text' => 'Nomor WhatsApp tidak ditemukan!'];
        header('Location: login.php');
        exit;
    }
}

