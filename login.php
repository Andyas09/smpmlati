<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Akun</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>


    <link rel="stylesheet" href="./assets/compiled/css/auth.css">
    <style>
        * {
            transition: none !important;
            animation: none !important;
        }
    </style>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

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

    <section id="login" class="py-16">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-green-800 mb-4 text-center">Login Akun</h2>
            <p class="text-center text-gray-600 mb-8">
                Masukkan WhatsApp dan password untuk masuk ke akun Anda.
            </p>

            <form action="p_login.php" method="POST" class="bg-white p-8 rounded-2xl shadow-lg form-card">
                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-green-800 font-semibold mb-2">Whatsapp</label>
                    <input type="number" id="whatsapp" name="whatsapp" placeholder="628xxxx" required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 focus:outline-none focus:ring-2 focus:ring-green-500 transition" />
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-green-800 font-semibold mb-2">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 rounded-lg border border-green-300 focus:outline-none focus:ring-2 focus:ring-green-500 transition" />
                </div>
                <div class="mb-4">
                    <div class="g-recaptcha" data-sitekey="6LebWYwrAAAAAKJ9qsal4zXK4jo1gO6I0V99IwR5"></div>
                </div>

                <!-- Tombol Login -->
                <button type="submit"
                    class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>

                <!-- Belum punya akun -->
                <p class="text-center text-sm text-gray-600 mt-6">
                    Belum punya akun? <a href="daftar.php" class="text-green-600 hover:underline">Daftar di sini</a>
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

</html>
