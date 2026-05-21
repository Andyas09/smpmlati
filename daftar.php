<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Tambahan animasi halus */
        .form-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .form-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-green-100">

    <section id="daftar-akun" class="py-16">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-green-800 mb-4 text-center">Daftar Akun</h2>
            <p class="text-center text-gray-600 mb-8">
                Silakan buat akun Anda untuk melanjutkan proses pendaftaran.
            </p>

            <form action="simpan.php" method="POST" class="bg-white p-8 rounded-2xl shadow-lg form-card">
                <!-- Jalur Pendaftaran -->
                <div class="mb-4">
                    <label for="jalur" class="block text-green-800 font-semibold mb-2">Jalur Pendaftaran</label>
                    <select id="jalur" name="jalur" required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                        <option value="">-- Pilih Jalur --</option>
                        <option value="Reguler">Reguler</option>
                        <option value="Prestasi">Prestasi</option>
                    </select>
                </div>
                <!-- Nama Lengkap -->
                <div class="mb-4">
                    <label for="nama" class="block text-green-800 font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                </div>

                <!-- Nomor WhatsApp -->
                <div class="mb-4">
                    <label for="whatsapp" class="block text-green-800 font-semibold mb-2">No. WhatsApp</label>
                    <input type="tel" id="whatsapp" name="whatsapp" placeholder="628xxxxx" required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-green-800 font-semibold mb-2">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-green-800 font-semibold mb-2">Konfirmasi
                        Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                </div>
                <div class="mb-4">
                    <div class="g-recaptcha" data-sitekey="6Ld8NuUsAAAAALHmOltPLPBQANfyNGZM1MBqu52o"></div>
                </div>
                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 flex items-center justify-center gap-2">
                    <i class="fas fa-user-plus"></i> Daftar Akun
                </button>

                <!-- Sudah punya akun -->
                <p class="text-center text-sm text-gray-600 mt-6">
                    Sudah punya akun? <a href="login.php" class="text-green-600 hover:underline">Login di sini</a>
                </p>
            </form>
        </div>
    </section>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
<?php if (isset($_SESSION['alert'])): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: '<?= $_SESSION['alert']['type'] ?>',
            title: '<?= $_SESSION['alert']['title'] ?>',
            text: '<?= $_SESSION['alert']['text'] ?>',
            confirmButtonColor: '#10b981',
        });
    </script>
    <?php unset($_SESSION['alert']);
endif; ?>

</html>
