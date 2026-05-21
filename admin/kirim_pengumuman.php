<?php
session_start();
require '../koneksi.php';
require_once '../vendor/autoload.php';
use Dompdf\Dompdf;

ini_set('max_execution_time', 0);
ini_set('memory_limit', '1024M');
set_time_limit(0); // Mencegah timeout saat mengirim ke banyak akun sekaligus

$query = mysqli_query($conn, "SELECT p.*, u.whatsapp, u.nama, u.jalur, u.id AS id_siswa 
    FROM pendaftaran p 
    JOIN users u ON p.id_siswa = u.id 
    WHERE p.status = 'Diverifikasi'");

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

    $html = "
    <style>
        @page { margin: 1.5cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; color: #000; line-height: 1.3; }
        .kop { text-align: center; border-bottom: 2px solid #000; margin-bottom: 15px; padding-bottom: 5px; }
        .kop h1 { margin: 0; font-size: 16pt; text-transform: uppercase; }
        .kop p { margin: 2px 0; font-size: 9pt; font-style: italic; }
        .judul { text-align: center; font-weight: bold; text-decoration: underline; font-size: 12pt; margin: 15px 0; text-transform: uppercase; }
        .isi { text-align: justify; }
        .data-table { margin: 10px auto; width: 95%; border-collapse: collapse; }
        .data-table td { padding: 3px; vertical-align: top; }
        .data-table td:first-child { width: 150px; }
        .ttd-container { margin-top: 30px; float: right; width: 250px; text-align: center; }
        .footer { font-size: 8pt; text-align: center; margin-top: 50px; color: #555; border-top: 1px solid #ccc; padding-top: 5px; clear: both; }
        .highlight { font-weight: bold; }
    </style>
    
    <div class='kop'>
        <h1>SMP MUHAMMADIYAH 1 MLATI</h1>
        <p>Jalan Magelang KM 7,5, Sendangadi, Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55285</p>
        <p>Telp: (0274) 868405 | Email: smpmuh1mlati@yahoo.co.id</p>
    </div>

    <div class='judul'>SURAT KETERANGAN HASIL VERIFIKASI</div>
    
    <div class='isi'>
        <p>Panitia Penerimaan Peserta Didik Baru (PPDB) SMP Muhammadiyah 1 Mlati, berdasarkan hasil verifikasi berkas dan data pendaftaran, dengan ini menerangkan bahwa:</p>
        
        <table class='data-table'>
            <tr><td>Nama Lengkap</td><td>:</td><td class='highlight'>$nama</td></tr>
            <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>$tempat_lahir, $tanggal_lahir</td></tr>
            <tr><td>Jenis Kelamin</td><td>:</td><td>$jenis_kelamin</td></tr>
            <tr><td>Jalur Pendaftaran</td><td>:</td><td class='highlight'>$jalur</td></tr>
            <tr><td>Status Verifikasi</td><td>:</td><td><span style='background-color: #eee; padding: 2px 5px; border-radius: 3px;'>$status</span></td></tr>
        </table>

        <p>Dinyatakan telah memenuhi persyaratan administrasi dan berhak untuk mengikuti tahapan seleksi selanjutnya, yaitu <strong>Wawancara</strong> yang akan dilaksanakan pada:</p>
        
        <table class='data-table' style='background-color: #f9f9f9; border: 1px solid #000;'>
            <tr><td>Hari, Tanggal</td><td>:</td><td class='highlight'>$jadwal_wawancara</td></tr>
            <tr><td>Waktu / Tempat</td><td>:</td><td>08.00 WIB / SMP Muhammadiyah 1 Mlati</td></tr>
        </table>

        <p>Demikian surat keterangan ini diberikan untuk dapat dipergunakan sebagaimana mestinya. Calon siswa diharapkan hadir tepat waktu dengan mengenakan seragam sekolah asal yang rapi dan sopan.</p>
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
        Kebenaran data dalam dokumen ini dapat dipertanggungjawabkan sesuai ketentuan yang berlaku.
    </div>
    ";
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $pdfDir = __DIR__ . '/../assets/pengumuman';
    if (!is_dir($pdfDir)) {
        mkdir($pdfDir, 0777, true);
    }

    $pdfName = "undangan_$id_pendaftaran.pdf";
    $pdfPath = "$pdfDir/$pdfName";
    file_put_contents($pdfPath, $dompdf->output());
    include_once '../whatsapp_helper.php';
    $public_url = rtrim(BASE_URL, '/') . "/assets/pengumuman/" . rawurlencode(basename($pdfPath));
    $caption = "Halo $nama,\n\nBerikut adalah dokumen pengumuman kelulusan Anda.\n\nStatus: $status\nJadwal Wawancara: $jadwal_wawancara\n\nSilakan periksa dokumen undangan Anda yang telah kami kirim melalui WhatsApp.";

    $result = sendWhatsAppMedia($no_hp, $public_url, 'document', $caption);
    
    // Log response for debugging
    $log = date('Y-m-d H:i:s') . " | To: $no_hp | URL: $public_url | Response: " . json_encode($result) . "\n";
    file_put_contents('whatsapp_log.txt', $log, FILE_APPEND);
    
    // Update per akun di dalam loop agar jika berhenti di tengah jalan, data yang sudah terkirim tetap terupdate
    mysqli_query($conn, "UPDATE pendaftaran SET status_verifikasi = 'Sudah Diumumkan' WHERE id = '$id_pendaftaran'");
    
    unset($dompdf); // Bebaskan memori
    set_time_limit(0); // Reset timer PHP pada setiap iterasi agar tidak kena max_execution_time
}

$_SESSION['success'] = "✅ Semua undangan seleksi berhasil dikirim.";
header("Location: pendaftar.php");
exit;
