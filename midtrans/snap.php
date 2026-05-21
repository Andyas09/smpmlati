<?php
require_once '../vendor/autoload.php';
require_once '../koneksi.php'; // Pastikan koneksi ke database

session_start();

// Validasi session
if (!isset($_SESSION['user_login'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'User belum login']);
    exit;
}

$user_id = $_SESSION['user_login']['id'];
$nama = $_SESSION['user_login']['nama'];
$jalur = $_SESSION['user_login']['jalur'];
$whatsapp = $_SESSION['user_login']['whatsapp'];

// Konfigurasi Midtrans
\Midtrans\Config::$serverKey = 'SB-Mid-server-3lJyclCbFKLU-qn7uz070oXU'; // Ganti ke live saat production
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;
// Bypass SSL Verification untuk keperluan Localhost (XAMPP Windows)
\Midtrans\Config::$curlOptions = [
    CURLOPT_SSL_VERIFYHOST => 0,
    CURLOPT_SSL_VERIFYPEER => false
];

// Buat Order ID unik
$order_id = 'PPDB-' . $user_id . '-' . time();

// Update status pembayaran jadi 'Pending'
$update_query = $conn->prepare("UPDATE pendaftaran SET status_pembayaran = 'Pending' WHERE id = ?");
$update_query->bind_param("i", $user_id);
$update_query->execute();

// Simpan order_id ke database
$stmt = $conn->prepare("UPDATE pendaftaran SET order_id = ? WHERE id_siswa = ?");
$stmt->bind_param("si", $order_id, $user_id);
$stmt->execute();

// Buat payload untuk Snap Midtrans
$transaction = [
    'transaction_details' => [
        'order_id' => $order_id,
        'gross_amount' => 50000
    ],
    'item_details' => [
        [
            'id' => 'pendaftaran-' . $user_id,
            'price' => 50000,
            'quantity' => 1,
            'name' => 'Biaya Pendaftaran PPDB - ' . htmlspecialchars($jalur)
        ]
    ],
    'customer_details' => [
        'first_name' => htmlspecialchars($nama),
        'email' => 'siswa@example.com',
        'phone' => $whatsapp
    ]
];
try {
    $snapToken = \Midtrans\Snap::getSnapToken($transaction);
    echo $snapToken;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal mengambil Snap token: ' . $e->getMessage()]);
}
