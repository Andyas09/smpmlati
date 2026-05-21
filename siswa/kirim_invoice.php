<?php
session_start();
require_once '../vendor/autoload.php';
require_once '../koneksi.php';
use Dompdf\Dompdf;

header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true);
$order_id = $data['order_id'] ?? '';
$transaction_id = $data['transaction_id'] ?? '';

if (!$order_id || !$transaction_id) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}
$order_id_esc = mysqli_real_escape_string($conn, $order_id);
$result = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE order_id = '$order_id_esc'");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
    exit;
}
$update = $conn->prepare("UPDATE pendaftaran SET status_pembayaran = 'Berhasil' WHERE order_id = ?");
$update->bind_param("s", $order_id);
$update->execute();

// Buat PDF
$dompdf = new Dompdf();
$html = '
<style>
    @page { margin: 1.5cm; }
    body { 
        font-family: "Times New Roman", Times, serif; 
        font-size: 11pt; 
        color: #000; 
        line-height: 1.3; 
    }
    .kop { 
        text-align: center; 
        border-bottom: 2px solid #000; 
        margin-bottom: 15px; 
        padding-bottom: 5px; 
    }
    .kop h1 { 
        margin: 0; 
        font-size: 16pt; 
        text-transform: uppercase; 
    }
    .kop p { 
        margin: 2px 0; 
        font-size: 9pt; 
        font-style: italic; 
    }
    .judul { 
        text-align: center; 
        font-weight: bold; 
        text-decoration: underline; 
        font-size: 12pt; 
        margin: 15px 0; 
        text-transform: uppercase; 
    }
    .section { 
        margin-bottom: 15px; 
    }
    .section h3 { 
        font-size: 11pt; 
        border-bottom: 1px solid #000; 
        padding-bottom: 3px; 
        margin-bottom: 10px; 
        text-transform: uppercase;
    }
    .info-table, .item-table { 
        width: 100%; 
        border-collapse: collapse; 
        margin-bottom: 10px;
    }
    .info-table td { 
        padding: 3px; 
    }
    .info-table td:first-child {
        width: 150px;
    }
    .item-table th, .item-table td { 
        border: 1px solid #000; 
        padding: 8px; 
        text-align: left; 
    }
    .item-table th { 
        background-color: #f2f2f2; 
    }
    .total { 
        font-weight: bold; 
        text-align: right; 
    }
    .footer { 
        font-size: 8pt; 
        text-align: center; 
        margin-top: 50px; 
        color: #555; 
        border-top: 1px solid #ccc; 
        padding-top: 5px; 
        clear: both; 
    }
</style>

<div class="kop">
    <h1>SMP MUHAMMADIYAH 1 MLATI</h1>
    <p>Jalan Magelang KM 7,5, Sendangadi, Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55285</p>
    <p>Telp: (0274) 868405 | Email: smpmuh1mlati@yahoo.co.id</p>
</div>

<div class="judul">BUKTI PEMBAYARAN PPDB</div>

<div class="section">
    <h3>Informasi Siswa</h3>
    <table class="info-table">
        <tr><td>Nama Lengkap</td><td>:</td><td>' . htmlspecialchars($_SESSION['user_login']['nama']) . '</td></tr>
        <tr><td>Jalur Pendaftaran</td><td>:</td><td>' . htmlspecialchars($_SESSION['user_login']['jalur']) . '</td></tr>
        <tr><td>Nomor WhatsApp</td><td>:</td><td>' . htmlspecialchars($_SESSION['user_login']['whatsapp']) . '</td></tr>
    </table>
</div>

<div class="section">
    <h3>Detail Transaksi</h3>
    <table class="info-table">
        <tr><td>Order ID</td><td>:</td><td>' . $order_id . '</td></tr>
        <tr><td>Transaction ID</td><td>:</td><td>' . $transaction_id . '</td></tr>
        <tr><td>Tanggal Transaksi</td><td>:</td><td>' . date("d-m-Y H:i") . ' WIB</td></tr>
        <tr><td>Status Pembayaran</td><td>:</td><td><strong style="color:green;">BERHASIL</strong></td></tr>
    </table>
</div>

<div class="section">
    <h3>Rincian Pembayaran</h3>
    <table class="item-table">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th style="text-align:center;">Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Biaya Pendaftaran - ' . htmlspecialchars($_SESSION['user_login']['jalur']) . '</td>
                <td style="text-align:center;">1</td>
                <td>Rp 50.000</td>
                <td>Rp 50.000</td>
            </tr>
            <tr>
                <td colspan="3" class="total">Total Pembayaran</td>
                <td><strong>Rp 50.000</strong></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="footer">
    Dokumen ini diterbitkan secara elektronik oleh Sistem Informasi PPDB SMP Muhammadiyah 1 Mlati.<br>
    Kebenaran data dalam dokumen ini dapat dipertanggungjawabkan sesuai ketentuan yang berlaku.
</div>
';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$pdfOutput = $dompdf->output();
$pdfDir = __DIR__ . '/../assets/pembayaran';
if (!is_dir($pdfDir)) {
    mkdir($pdfDir, 0777, true);
}
$pdfDir = realpath($pdfDir);

$filename = "bukti_{$order_id}.pdf";
$update_bukti = $conn->prepare("UPDATE pendaftaran SET bukti = ? WHERE order_id = ?");
$update_bukti->bind_param("ss", $filename, $order_id);
$update_bukti->execute();
$pdfPath = "$pdfDir/$filename";
file_put_contents($pdfPath, $pdfOutput);
include_once '../whatsapp_helper.php';
$no_hp = $_SESSION['user_login']['whatsapp'];

// MPWA requires a public URL for media.
$public_url = rtrim(BASE_URL, '/') . "/assets/pembayaran/" . basename($pdfPath);
$caption = "Berikut adalah bukti pembayaran PPDB atas nama *".htmlspecialchars($_SESSION['user_login']['nama'])."*. Silakan unduh melalui link ini atau dashboard siswa.";

$result = sendWhatsAppMedia($no_hp, $public_url, 'document', $caption);

// Analisis Respon & Alert WA
if ($result['success']) {
    echo json_encode(['success' => true, 'message' => 'Bukti pembayaran berhasil dikirim ke WhatsApp.']);
} else {
    $error_msg = '';
    if (isset($result['error']) && !empty($result['error'])) {
        $error_msg .= $result['error'];
    } elseif (isset($result['response']['message'])) {
        $error_msg .= $result['response']['message'];
    } elseif (!empty($result['raw_response'])) {
        $error_msg .= 'API Response: ' . $result['raw_response'];
    } else {
        $error_msg .= 'HTTP Code ' . $result['http_code'];
    }
    
    // Status pembayaran database berhasil, hanya WA yang gagal (warning)
    echo json_encode([
        'success' => true,
        'warning' => true,
        'message' => "Pembayaran dikonfirmasi, namun gagal mengirim PDF ke WhatsApp: " . $error_msg
    ]);
}
?>


