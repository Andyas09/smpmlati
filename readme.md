# PPDB AISYA - SISTEM INFORMASI PENERIMAAN SISWA BARU

Sistem Informasi PPDB (Penerimaan Peserta Didik Baru) Berbasis Website yang modern, responsif, dan terintegrasi dengan **MPWA (Multi-Purpose WhatsApp API)** untuk verifikasi OTP, notifikasi tagihan, dan pengiriman berkas.

---

## 🌟 Fitur Unggulan

### 👨‍💻 Multi-Role Dashboard
- **Siswa**: Dashboard premium untuk mengelola formulir, upload berkas (Foto, KK, Akta, dll), pembayaran, dan cek pengumuman.
- **Petugas**: Verifikasi pendaftaran, manajemen berkas siswa, dan monitoring pembayaran.
- **Admin**: Kontrol penuh sistem, manajemen user, statistik pendaftaran, dan konfigurasi jalur pendaftaran.

### 🎨 Desain "Premium" & Modern
- Antarmuka bersih dengan palet warna modern (Blue, Green, Emerald).
- Layout responsif yang dioptimalkan untuk Desktop dan Mobile.
- Elemen UI rapi dengan rounded corners (4-5), soft shadows, dan ikonografi berkualitas.
- **Global No-Animation Policy**: Memberikan pengalaman aplikasi yang cepat dan instan.

### 📲 WhatsApp Gateway (MPWA)
- **OTP Otomatis**: Verifikasi login dan pendaftaran secara cepat.
- **Notifikasi Billing**: Kirim invoice dan pengingat pembayaran langsung ke WA siswa.
- **Pengumuman**: Kirim status kelulusan/seleksi secara otomatis.
- **Seamless Integration**: Menggunakan API dari `app.mpwa.net` yang stabil dan mudah dikonfigurasi.

---

## 📦 Teknologi & Dependensi

### Frontend & UI
- **Bootstrap 5**: Framework CSS utama.
- **SweetAlert2**: Notifikasi cantik untuk feedback user.
- **Bootstrap Icons & FontAwesome**: Library ikonografi.

### Backend & Database
- **PHP 8.x**: Logika bisnis sisi server.
- **MySQL/MariaDB**: Penyimpanan data pendaftaran dan audit.
- **CURL**: Digunakan untuk interfacing dengan API MPWA.

---

## 🚀 Panduan Instalasi

### 1. Persiapan Database
1. Buat database baru di phpMyAdmin berama `ppdb_aisya`.
2. Import file SQL (jika tersedia) ke database tersebut.
3. Sesuaikan konfigurasi koneksi di file `koneksi.php`.

### 2. Setup Web Application
1. Pindahkan seluruh folder proyek ke `C:\xampp\htdocs\` atau direktori web server Anda.
2. Akses melalui browser di `http://localhost/ppdb_aisya`.

### 3. Konfigurasi WhatsApp (MPWA)
Untuk mengaktifkan fitur WhatsApp, Anda perlu mengatur API Key dan nomor pengirim di `koneksi.php`:

```php
define('MPWA_API_KEY', 'YOUR_API_KEY_HERE');
define('MPWA_SENDER', 'YOUR_SENDER_NUMBER');
```

Pastikan Anda sudah memiliki akun di [MPWA Dashboard](https://app.mpwa.net/) dan perangkat sudah tertaut.

---

## 🛠️ Integrasi WhatsApp (`whatsapp_helper.php`)

Sistem menggunakan helper function untuk memudahkan pengiriman:
- `sendWhatsApp($number, $message)`: Mengirim pesan teks.
- `sendWhatsAppMedia($number, $url, $type, $caption)`: Mengirim file (Gambar/PDF).

---

## 📝 Catatan Pengembangan
- Pastikan ekstensi `curl` di PHP sudah aktif.
- Gunakan format nomor telepon internasional (misal: 628123456789).
- Untuk pengiriman media, pastikan URL file dapat diakses secara publik (bisa menggunakan `ngrok` untuk testing lokal).
