<?php
session_start();
include 'koneksi.php';
include 'whatsapp_helper.php';
$receiver = isset($_SESSION['user_login']['whatsapp']) ? $_SESSION['user_login']['whatsapp'] : null;
if ($receiver) {
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $message = "✨ Verifikasi Akun Anda ✨\n\nKode OTP Anda adalah: *$otp*\n\nJangan bagikan kode ini kepada siapa pun.\nKode ini berlaku selama 5 menit.\n\nTerima kasih telah mendaftar!";

    $result = sendWhatsApp($receiver, $message);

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

} else {
    $_SESSION['alert'] = [
        'type' => 'error',
        'title' => 'Gagal',
        'text' => 'Nomor WhatsApp tidak tersedia.'
    ];
}

header("Location: v_otp.php");
exit;
