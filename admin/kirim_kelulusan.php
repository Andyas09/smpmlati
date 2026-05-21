<?php
session_start();
require '../koneksi.php';
require_once '../vendor/autoload.php';
use Dompdf\Dompdf;

ini_set('max_execution_time', 0);
ini_set('memory_limit', '1024M');
set_time_limit(0); // Mencegah timeout saat mengirim banyak PDF

$query = mysqli_query($conn, "SELECT p.*, u.whatsapp, u.nama, u.jalur, u.id AS id_siswa 
    FROM pendaftaran p 
    JOIN users u ON p.id_siswa = u.id 
    WHERE p.status = 'Lulus' 
    ORDER BY p.id DESC");

include_once '../whatsapp_helper.php';

while ($data = mysqli_fetch_assoc($query)) {
    $id_pendaftaran = $data['id'];
    $id_siswa = $data['id_siswa'];
    $no_hp = $data['whatsapp'];
    $nama = $data['nama'];
    $tanggal_lahir = $data['tanggal_lahir'];
    $tempat_lahir = $data['tempat_lahir'];
    $jenis_kelamin = $data['jenis_kelamin'];
    $status = $data['status'] ?? 'Belum Diumumkan';
    $jalur = ucfirst($data['jalur']);
    $tanggal_sekarang = date('d F Y');

    $jadwal_wawancara = 'Belum Dijadwalkan';
    if (strtolower($data['jalur']) === 'reguler') {
        $qJadwal = mysqli_query($conn, "SELECT DATE_FORMAT(jadwal, '%d-%m-%Y') AS jadwal_wawancara FROM seleksi_reguler WHERE id_siswa = '$id_siswa' LIMIT 1");
    } elseif (strtolower($data['jalur']) === 'prestasi') {
        $qJadwal = mysqli_query($conn, "SELECT DATE_FORMAT(jadwal, '%d-%m-%Y') AS jadwal_wawancara FROM seleksi_prestasi WHERE id_siswa = '$id_siswa' LIMIT 1");
    }

    if ($qJadwal && mysqli_num_rows($qJadwal) > 0) {
        $resJadwal = mysqli_fetch_assoc($qJadwal);
        $jadwal_wawancara = $resJadwal['jadwal_wawancara'];
    }
    
    $pdfName = "kelulusan_$id_pendaftaran.pdf";
    $pdfPath = "../assets/kelulusan/$pdfName";

    $html = "
    <style>
        @page { margin: 1.5cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; color: #000; line-height: 1.4; }
        .kop { text-align: center; border-bottom: 2px solid #000; margin-bottom: 15px; padding-bottom: 5px; }
        .kop h1 { margin: 0; font-size: 16pt; text-transform: uppercase; }
        .kop p { margin: 2px 0; font-size: 9pt; font-style: italic; }
        .judul { text-align: center; font-weight: bold; text-decoration: underline; font-size: 13pt; margin: 20px 0; text-transform: uppercase; }
        .isi { text-align: justify; }
        .data-table { margin: 15px auto; width: 90%; border-collapse: collapse; }
        .data-table td { padding: 4px; vertical-align: top; }
        .data-table td:first-child { width: 160px; }
        .status-box { text-align: center; font-size: 14pt; font-weight: bold; margin: 25px 0; padding: 10px; border: 2px solid #000; text-transform: uppercase; background-color: #f9f9f9; }
        .ttd-container { margin-top: 30px; float: right; width: 250px; text-align: center; }
        .footer { font-size: 8pt; text-align: center; margin-top: 60px; color: #555; border-top: 1px solid #ccc; padding-top: 5px; clear: both; }
    </style>
    
    <div class='kop'>
        <h1>SMP MUHAMMADIYAH 1 MLATI</h1>
        <p>Jalan Magelang KM 7,5, Sendangadi, Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55285</p>
        <p>Telp: (0274) 868405 | Email: smpmuh1mlati@yahoo.co.id</p>
    </div>

    <div class='judul'>SURAT KETERANGAN LULUS SELEKSI</div>
    
    <div class='isi'>
        <p>Assalamu’alaikum Warahmatullahi Wabarakatuh,</p>
        <p>Segala puji bagi Allah SWT yang telah melimpahkan rahmat-Nya. Berdasarkan hasil seleksi Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran " . date('Y') . "/" . (date('Y') + 1) . ", Panitia PPDB SMP Muhammadiyah 1 Mlati menyatakan bahwa:</p>
        
        <table class='data-table'>
            <tr><td>Nama Lengkap</td><td>:</td><td><strong>$nama</strong></td></tr>
            <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>$tempat_lahir, $tanggal_lahir</td></tr>
            <tr><td>Jenis Kelamin</td><td>:</td><td>$jenis_kelamin</td></tr>
            <tr><td>Jalur Pendaftaran</td><td>:</td><td><strong>$jalur</strong></td></tr>
        </table>

        <div class='status-box'>
            DINYATAKAN: " . strtoupper($status) . "
        </div>

        <p>Bagi calon siswa yang dinyatakan <strong>Lulus</strong>, diharapkan segera melakukan daftar ulang sesuai dengan jadwal yang telah ditentukan. Demikian surat ini disampaikan untuk dipergunakan sebagaimana mestinya.</p>
        <p>Wassalamu’alaikum Warahmatullahi Wabarakatuh.</p>
    </div>

    <div class='ttd-container'>
        <p>Sleman, $tanggal_sekarang</p>
        <p>Kepala Sekolah,</p>
        <br><br><br><br>
        <p><strong>Moch. Yusuf, S.S., M.S.I.</strong></p>
        <p style='font-size: 10pt; margin-top: -5px;'>NIP. 19850612 201001 1 005</p>
    </div>

    <div class='footer'>
        Dokumen ini diterbitkan secara elektronik oleh Sistem Informasi PPDB SMP Muhammadiyah 1 Mlati.<br>
        Kebenaran data dapat dipertanggungjawabkan sesuai ketentuan yang berlaku.
    </div>
    ";

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $pdfDir = __DIR__ . '/../assets/kelulusan';
    if (!is_dir($pdfDir)) {
        mkdir($pdfDir, 0777, true);
    }
    
    file_put_contents("$pdfDir/$pdfName", $dompdf->output());

    $public_url = rtrim(BASE_URL, '/') . "/assets/kelulusan/" . rawurlencode($pdfName);
    $caption = "Halo $nama,\n\nBerikut adalah dokumen pengumuman kelulusan Anda.\n\nStatus: " . strtoupper($status) . "\n\nSilakan periksa dokumen Anda yang telah kami kirim melalui WhatsApp.";

    $result = sendWhatsAppMedia($no_hp, $public_url, 'document', $caption);
    $log = date('Y-m-d H:i:s') . " | To: $no_hp | URL: $public_url | Response: " . json_encode($result) . "\n";
    file_put_contents('kelulusan_log.txt', $log, FILE_APPEND);

    $dokumen = basename($pdfPath);
    mysqli_query($conn, "INSERT INTO pengumuman (id_pendaftaran, id_siswa, dokumen, status) 
    VALUES ('$id_pendaftaran', '$id_siswa', '$dokumen', '" . strtoupper($status) . "')");
    mysqli_query($conn, "UPDATE pendaftaran SET status_verifikasi = 'Sudah Diumumkan' WHERE id = '$id_pendaftaran'");
    
    unset($dompdf);
    set_time_limit(0);
}

$_SESSION['success'] = "✅ Semua pengumuman kelulusan berhasil dikirim.";
header("Location: verifikasi_final.php");
exit;
?>
