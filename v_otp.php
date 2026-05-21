<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_login'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recaptchaSecret = '6LebWYwrAAAAAOSMDEFLAwB-frewRqeV38jUy7af';
    $recaptchaResponse = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';

    $host_server = $_SERVER['HTTP_HOST'] ?? '';
    $is_local = (strpos($host_server, 'localhost') !== false || strpos($host_server, 'ngrok-free.app') !== false);

    if (!$is_local) {
        if (empty($recaptchaResponse)) {
            $_SESSION['alert'] = ['type' => 'error', 'title' => 'Captcha Kosong', 'text' => 'Silakan centang Captcha terlebih dahulu!'];
            header('Location: v_otp.php');
            exit;
        }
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
        $curl_error = curl_error($ch);
        curl_close($ch);

        $responseData = json_decode($verify);

        if (!$responseData || !$responseData->success) {
            $debug_info = '';
            if ($verify === false) {
                $debug_info = 'cURL Error: ' . $curl_error;
            } else {
                $debug_info = 'Response API: ' . $verify;
            }
            
            $_SESSION['alert'] = [
                'type' => 'error', 
                'title' => 'Captcha Gagal (Debug)', 
                'text' => 'Gagal! Debug: ' . addslashes($debug_info)
            ];
            header('Location: v_otp.php');
            exit;
        }
    }

    $otp_input = $_POST['otp'];

    if ($otp_input == $_SESSION['otp']) {
        unset($_SESSION['otp']);
        $nama = $_SESSION['user_login']['nama'];
        $nama_esc = mysqli_real_escape_string($conn, $nama);
        $result = mysqli_query($conn, "SELECT id, role FROM users WHERE nama = '$nama_esc'");

        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            $update = $conn->prepare("UPDATE users SET status = 'Aktif' WHERE id = ?");
            $update->bind_param("i", $user['id']);
            $update->execute();
            $_SESSION['logged_in'] = true;
            $_SESSION['id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            if ($user['role'] === 'Siswa') {
                $id_siswa = $user['id'];
                $cekResult = mysqli_query($conn, "SELECT id FROM pendaftaran WHERE id_siswa = '$id_siswa'");

                if (mysqli_num_rows($cekResult) === 0) {
                    $insert = $conn->prepare("INSERT INTO pendaftaran (id_siswa, tanggal_daftar, status, status_pembayaran) VALUES (?, NOW(), 'Belum Lengkap', 'Pending')");
                    $insert->bind_param("i", $user['id']);
                    $insert->execute();
                }

                header("Location: siswa/dashboard.php");
            } elseif ($user['role'] === 'Admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: login.php");
            }
            exit;
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'title' => 'User Tidak Ditemukan',
                'text' => 'Akun tidak ditemukan dalam database.'
            ];
        }
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'OTP Salah',
            'text' => 'Kode OTP tidak cocok!'
        ];
    }
}
?>


<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">

    <link rel="stylesheet" href="./assets/compiled/css/auth.css">
    <style>
        * {
            transition: none !important;
            animation: none !important;
        }
    </style>
    <title>Verifikasi OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: url('assets/bg.png') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: sans-serif;
        }

        .otp-box {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 0px 12px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        .small-text {
            font-size: 0.9rem;
            color: #555;
        }

        @media (max-width: 576px) {
            .otp-box {
                margin: 0 15px;
                padding: 20px;
            }
            .g-recaptcha {
                transform: scale(0.85);
                transform-origin: 0 0;
            }
        }
        @media (max-width: 380px) {
            .g-recaptcha {
                transform: scale(0.75);
                transform-origin: 0 0;
            }
        }
    </style>
</head>

<body>

    <div class="otp-box">
        <h4 class="text-center mb-2">Verifikasi OTP</h4>
        <p class="text-center small-text mb-4">Masukkan kode OTP yang dikirim ke nomor WhatsApp Anda.</p>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="otp" class="form-label">Kode OTP</label>
                <input type="text" class="form-control" name="otp" id="otp" required autofocus>
            </div>
            <div class="mb-4">
                <div class="g-recaptcha" data-sitekey="6LebWYwrAAAAAKJ9qsal4zXK4jo1gO6I0V99IwR5"></div>
            </div>
            <button type="submit" class="btn btn-success w-100 mb-2">Verifikasi</button>

            <div class="d-flex justify-content-between gap-2 mb-2">
                <a href="login.php" class="btn btn-secondary w-50">Kembali</a>
                <a href="batal.php" class="btn btn-danger w-50">Batal</a>
            </div>

            <p class="text-center small-text mt-3 mb-0 text-muted" id="timer-wrapper">
                Kirim ulang kode dalam <span class="text-success" id="countdown">60</span> detik
            </p>


        </form>
        <div class="text-center mt-2" id="resend-wrapper" style="display: none;">
            <form method="post" action="kirim_ulang.php">
                <button type="submit" class="btn btn-sm btn-outline-success">Kirim Ulang Kode</button>
            </form>
        </div>
    </div>

    <?php if (isset($_SESSION['alert'])): ?>
        <script>
            Swal.fire({
                icon: '<?= $_SESSION['alert']['type'] ?>',
                title: '<?= $_SESSION['alert']['title'] ?>',
                text: '<?= $_SESSION['alert']['text'] ?>',
                confirmButtonColor: '#10b981',
                showClass: {
                    popup: ''
                },
                hideClass: {
                    popup: ''
                }
            });
        </script>
        <?php unset($_SESSION['alert']);
    endif; ?>
    <script>
        let timer = 10;
        const countdownElement = document.getElementById('countdown');
        const resendWrapper = document.getElementById('resend-wrapper');
        const timerWrapper = document.getElementById('timer-wrapper');

        const interval = setInterval(() => {
            timer--;
            countdownElement.textContent = timer;

            if (timer <= 0) {
                clearInterval(interval);
                timerWrapper.style.display = 'none';
                resendWrapper.style.display = 'block';
            }
        }, 1000);
    </script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>


</body>

</html>