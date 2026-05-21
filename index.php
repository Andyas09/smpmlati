<?php
session_start();
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM informasi LIMIT 1");
$informasi = mysqli_fetch_assoc($result);
$jadwal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jadwal LIMIT 1"));
$visimisi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM visimisi LIMIT 1"));

?>


<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMP Muhammadiyah 1 Mlati</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    * {
      font-family: 'Poppins', sans-serif;
    }

    .gradient-bg {
      background: linear-gradient(135deg, #064e3b 0%, #10b981 50%, #34d399 100%);
    }

    .hero-pattern {
      background-image:
        radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    }

    .card-hover {
      transition: all 0.3s ease;
    }

    .card-hover:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(16, 185, 129, 0.15);
    }

    .floating {
      animation: floating 3s ease-in-out infinite;
    }

    .ck-content ul {
      list-style: none;
      padding-left: 0;
    }

    .ck-content li {
      display: flex;
      align-items: start;
      margin-bottom: 0.75rem;
      gap: 0.75rem;
    }

    .ck-content li::before {
      content: '\f00c';
      /* fa-check */
      font-family: "Font Awesome 6 Free";
      font-weight: 900;
      color: #16a34a;
      /* Tailwind green-600 */
      margin-top: 3px;
    }


    @keyframes floating {

      0%,
      100% {
        transform: translateY(0px);
      }

      50% {
        transform: translateY(-10px);
      }
    }

    .text-gradient {
      background: linear-gradient(135deg, #064e3b, #10b981);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .pulse-green {
      animation: pulse-green 2s infinite;
    }

    @keyframes pulse-green {

      0%,
      100% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
      }

      50% {
        box-shadow: 0 0 0 20px rgba(16, 185, 129, 0);
      }
    }
  </style>
</head>

<body class="bg-white">
  <nav class="bg-white shadow-lg fixed w-full z-50 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <div class="flex items-center">
          <div class="flex-shrink-0 flex items-center">
            <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center mr-3">
              <i class="fas fa-graduation-cap text-white text-lg"></i>
            </div>
            <span class="text-xl font-bold text-gradient">SMP Muhammadiyah 1 Mlati</span>
          </div>
        </div>
        <div class="hidden md:flex items-center space-x-8">
          <a href="#beranda" class="text-gray-700 hover:text-green-600 font-medium transition-colors">Beranda</a>
          <a href="#tentang" class="text-gray-700 hover:text-green-600 font-medium transition-colors">Tentang</a>
          <a href="#program" class="text-gray-700 hover:text-green-600 font-medium transition-colors">Program</a>
          <a href="#fasilitas" class="text-gray-700 hover:text-green-600 font-medium transition-colors">Fasilitas</a>
          <a href="#kontak" class="text-gray-700 hover:text-green-600 font-medium transition-colors">Kontak</a>
        </div>
        <div class="md:hidden flex items-center">
          <button id="mobile-menu-button" class="text-gray-700 hover:text-green-600 focus:outline-none">
            <i class="fas fa-bars text-xl" id="menu-icon"></i>
          </button>
        </div>
      </div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-gray-100">
      <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 text-center">
        <a href="#beranda" class="block px-3 py-2 text-gray-700 hover:text-green-600 font-medium">Beranda</a>
        <a href="#tentang" class="block px-3 py-2 text-gray-700 hover:text-green-600 font-medium">Tentang</a>
        <a href="#program" class="block px-3 py-2 text-gray-700 hover:text-green-600 font-medium">Program</a>
        <a href="#fasilitas" class="block px-3 py-2 text-gray-700 hover:text-green-600 font-medium">Fasilitas</a>
        <a href="#kontak" class="block px-3 py-2 text-gray-700 hover:text-green-600 font-medium">Kontak</a>
        <div class="pt-4 pb-2 border-t border-gray-100">
           <button onclick="window.location.href='login.php'" class="w-full bg-green-600 text-white px-6 py-2 rounded-full font-semibold hover:bg-green-700 transition-colors mb-2">
            Login
          </button>
        </div>
      </div>
    </div>
  </nav>

  <script>
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');

    mobileMenuButton.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
      const isExpanded = !mobileMenu.classList.contains('hidden');
      menuIcon.className = isExpanded ? 'fas fa-times text-xl' : 'fas fa-bars text-xl';
    });

    // Close menu when clicking on a link
    const mobileLinks = mobileMenu.querySelectorAll('a');
    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        menuIcon.className = 'fas fa-bars text-xl';
      });
    });
  </script>

  <!-- Hero Section -->
  <section id="beranda" class="bg-cover bg-center min-h-screen flex items-center pt-16"
    style="background-image: url('assets/bg.png');">
    <div class="bg-black bg-opacity-50 absolute inset-0 z-0"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid md:grid-cols-2 gap-12 items-center">
        <div class="text-white">
          <div class="mb-6">
            <span class="inline-block bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm font-medium mb-4">
              <i class="fas fa-star mr-2"></i>Sekolah Unggulan
            </span>
          </div>
          <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
            SMP Muhammadiyah 1
            <span class="block text-green-300">Mlati</span>
          </h1>
          <p class="text-xl mb-8 text-green-100 leading-relaxed">
            Unggul dalam prestasi, berkarakter mulia. Membentuk generasi cerdas, kreatif, dan berakhlak karimah untuk
            masa depan Indonesia yang gemilang.
          </p>
          <div class="flex flex-col sm:flex-row gap-4">
            <button onclick="window.location.href='daftar.php'"
              class="bg-white text-green-600 px-8 py-4 rounded-full font-semibold hover:bg-green-50 transition-colors pulse-green">
              <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Stats Section -->
  <section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="text-center">
          <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-users text-green-600 text-2xl"></i>
          </div>
          <div class="text-3xl font-bold text-gray-900 mb-2">200+</div>
          <div class="text-gray-600">Siswa Aktif</div>
        </div>
        <div class="text-center">
          <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-chalkboard-teacher text-green-600 text-2xl"></i>
          </div>
          <div class="text-3xl font-bold text-gray-900 mb-2">20+</div>
          <div class="text-gray-600">Guru Profesional</div>
        </div>
        <div class="text-center">
          <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-trophy text-green-600 text-2xl"></i>
          </div>
          <div class="text-3xl font-bold text-gray-900 mb-2">50+</div>
          <div class="text-gray-600">Prestasi</div>
        </div>
        <div class="text-center">
          <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-calendar text-green-600 text-2xl"></i>
          </div>
          <div class="text-3xl font-bold text-gray-900 mb-2">10+</div>
          <div class="text-gray-600">Tahun Berdiri</div>
        </div>
      </div>
    </div>
  </section>
  <section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Visi & Misi Sekolah</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Landasan filosofis yang menjadi pedoman dalam setiap kegiatan pendidikan di sekolah
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-8">
        <!-- Visi -->
        <div class="bg-green-600 text-white rounded-2xl shadow-lg p-8">
          <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
              <i class="fas fa-eye text-2xl"></i>
            </div>
            <h3 class="text-2xl font-semibold">Visi</h3>
          </div>
          <div class="text-green-100 leading-relaxed">
            <?= nl2br($visimisi['visi']) ?>
          </div>
        </div>

        <!-- Misi -->
        <div class="bg-yellow-500 text-white rounded-2xl shadow-lg p-8">
          <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
              <i class="fas fa-bullseye text-2xl"></i>
            </div>
            <h3 class="text-2xl font-semibold">Misi</h3>
          </div>
          <div class="ck-content text-yellow-100 leading-relaxed">
            <?= $visimisi['misi'] ?>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- Pendaftaran Section -->
  <section class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <span class="text-green-600 font-semibold text-lg">Penerimaan Siswa Baru</span>
        <h2 class="text-4xl font-bold text-gray-900 mt-4 mb-6">
          Informasi Pendaftaran
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Proses pendaftaran siswa baru tahun ajaran 2025/2026 SMP Negeri 9 Sampit
        </p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <!-- Persyaratan -->
        <div class="bg-white rounded-xl shadow-lg p-8 card-hover border border-gray-100 max-w-2xl mx-auto">
          <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6 mx-auto">
            <i class="fas fa-clipboard-list text-green-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-center text-gray-900 mb-4">Persyaratan</h3>

          <div class="text-gray-700 leading-relaxed ck-content mx-auto text-left space-y-2">
            <?php
            echo $informasi['syarat'] ?? '';
            ?>
          </div>
        </div>



        <!-- Jadwal -->
        <div class="bg-white rounded-xl shadow-lg p-8 card-hover border border-gray-100 max-w-2xl mx-auto">
          <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center mb-6 mx-auto">
            <i class="fas fa-calendar-alt text-yellow-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-center text-gray-900 mb-4">Jadwal Pendaftaran</h3>
          <div class="space-y-4">
            <div class="bg-green-50 p-4 rounded-lg">
              <div class="font-semibold text-green-800">Pendaftaran Online</div>
              <div class="text-sm text-gray-600">
                <?= date('d F Y', strtotime($jadwal['m_daftar'])) ?> Sampai
                <?= date('d F Y', strtotime($jadwal['s_daftar'])) ?>
              </div>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
              <div class="font-semibold text-green-800">Tes Seleksi</div>
              <div class="text-sm text-gray-600">
                <?= date('d F Y', strtotime($jadwal['m_seleksi'])) ?> Sampai
                <?= date('d F Y', strtotime($jadwal['s_seleksi'])) ?>
              </div>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
              <div class="font-semibold text-purple-800">Pengumuman</div>
              <div class="text-sm text-gray-600">
                <?= date('d F Y', strtotime($jadwal['pengumuman'])) ?>
              </div>
            </div>
            <div class="bg-orange-50 p-4 rounded-lg">
              <div class="font-semibold text-orange-800">Daftar Ulang</div>
              <div class="text-sm text-gray-600">
                <?= date('d F Y', strtotime($jadwal['m_ulang'])) ?> Sampai
                <?= date('d F Y', strtotime($jadwal['s_ulang'])) ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Biaya -->
        <div class="bg-white rounded-xl shadow-lg p-8 card-hover border border-gray-100 max-w-2xl mx-auto">
          <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6 mx-auto">
            <i class="fas fa-money-bill-wave text-green-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-center text-gray-900 mb-4">Biaya Pendidikan</h3>

          <div class="text-gray-700 leading-relaxed ck-content text-left space-y-4">
            <?php
            echo $informasi['biaya'] ?? '';
            ?>

            <div class="mt-6 p-4 bg-green-50 rounded-lg text-center">
              <div class="text-sm text-green-800">*Beasiswa tersedia untuk siswa berprestasi</div>
            </div>
          </div>
        </div>
      </div>


      <div class="mt-16 text-center">
        <button onclick="window.location.href='daftar.php'"
          class="bg-green-600 text-white px-10 py-4 rounded-full font-semibold hover:bg-green-700 transition-colors text-lg pulse-green">
          <i class="fas fa-user-graduate mr-2"></i>Daftar Sekarang
        </button>
        <p class="mt-4 text-gray-600">Pendaftaran dilakukan secara online melalui website resmi sekolah</p>
      </div>
    </div>
  </section>
  <section class="bg-gray-50 py-20">
    <div class="text-center mb-16">
      <h2 class="text-4xl font-bold text-gray-900 mt-4 mb-6">
        Jalur Pendaftaran
      </h2>
    </div>
    <!-- Jalur Pendaftaran -->
    <div class="bg-white rounded-xl shadow-lg p-8 card-hover border border-gray-100 max-w-2xl mx-auto">
      <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6 mx-auto">
        <i class="fas fa-road text-green-600 text-2xl"></i>
      </div>
      <h3 class="text-xl font-bold text-center text-gray-900 mb-4">Jalur Pendaftaran</h3>

      <ul class="list-disc list-inside text-gray-700 leading-relaxed space-y-2">
        <li><strong>Jalur Reguler:</strong> Pendaftaran terbuka untuk umum dengan seleksi berupa tes akademik,
          wawancara, dan bacaan Al-Qur’an.</li>
        <li><strong>Jalur Prestasi:</strong> Diperuntukkan bagi siswa yang memiliki prestasi akademik, tahfidz, atau
          non-akademik dengan bukti sertifikat atau piagam kejuaraan.</li>
      </ul>
    </div>

  </section>


  <!-- About Section -->
  <section id="tentang" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid md:grid-cols-2 gap-12 items-center">
        <div>
          <span class="text-green-600 font-semibold text-lg mb-4 block">Tentang Kami</span>
          <h2 class="text-4xl font-bold text-gray-900 mb-6">
            Sekolah Menengah Pertama Muhammadiyah 1 Mlati
          </h2>
          <p class="text-gray-600 mb-6 leading-relaxed">
            SMP Muhammadiyah 1 Mlati merupakan salah satu sekolah swasta berbasis Islam yang terletak di Jl. Mangga 1
            No. 2, Kelurahan Ketapang, Kecamatan Mentawa Baru Ketapang, Kabupaten Kotawaringin Timur, Kalimantan Tengah.
            Sekolah ini berdiri di bawah naungan Yayasan Ma’had Al Arafah dan telah memiliki izin operasional resmi
            sejak tahun 2011. Sebagai bagian dari jaringan Sekolah Islam Terpadu (SIT), SMP IT Arafah memadukan
            kurikulum nasional dengan pendidikan Islam yang berlandaskan Al-Qur’an dan As-Sunnah. Hal ini menjadikan
            proses pembelajaran tidak hanya fokus pada pengembangan akademik, tetapi juga membentuk karakter,
            spiritualitas, dan akhlak mulia para siswa.
          </p>
          <div class="space-y-4">
            <div class="flex items-center">
              <i class="fas fa-check-circle text-green-600 mr-3"></i>
              <span class="text-gray-700">Akreditasi A dengan standar pendidikan nasional</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-check-circle text-green-600 mr-3"></i>
              <span class="text-gray-700">Kurikulum terintegrasi dengan pendidikan karakter</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-check-circle text-green-600 mr-3"></i>
              <span class="text-gray-700">Fasilitas lengkap dan lingkungan belajar kondusif</span>
            </div>
          </div>
        </div>
        <div class="relative">
          <div class="bg-green-600 rounded-3xl p-8 text-white">
            <div class="grid grid-cols-2 gap-6">
              <div class="text-center">
                <i class="fas fa-medal text-yellow-300 text-3xl mb-3"></i>
                <h4 class="font-semibold mb-2">Prestasi Gemilang</h4>
                <p class="text-green-100 text-sm">Juara berbagai kompetisi tingkat kabupaten dan provinsi</p>
              </div>
              <div class="text-center">
                <i class="fas fa-heart text-pink-300 text-3xl mb-3"></i>
                <h4 class="font-semibold mb-2">Pendidikan Karakter</h4>
                <p class="text-green-100 text-sm">Pembentukan akhlak mulia dan nilai-nilai luhur</p>
              </div>
              <div class="text-center">
                <i class="fas fa-globe text-green-300 text-3xl mb-3"></i>
                <h4 class="font-semibold mb-2">Wawasan Global</h4>
                <p class="text-green-100 text-sm">Persiapan menghadapi tantangan masa depan</p>
              </div>
              <div class="text-center">
                <i class="fas fa-lightbulb text-orange-300 text-3xl mb-3"></i>
                <h4 class="font-semibold mb-2">Pembelajaran Inovatif</h4>
                <p class="text-green-100 text-sm">Metode pembelajaran modern dan menyenangkan</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Programs Section -->
  <section id="program" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <span class="text-green-600 font-semibold text-lg">Program Unggulan</span>
        <h2 class="text-4xl font-bold text-gray-900 mt-4 mb-6">
          Program Pendidikan Berkualitas
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Kami menyediakan berbagai program pendidikan yang dirancang untuk mengembangkan potensi setiap siswa secara
          optimal
        </p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white rounded-xl shadow-lg p-8 card-hover border border-gray-100">
          <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6">
            <i class="fas fa-book-open text-green-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-4">Kurikulum Nasional</h3>
          <p class="text-gray-600 mb-6">Program pembelajaran sesuai standar kurikulum nasional dengan pengembangan
            materi yang disesuaikan dengan kebutuhan lokal.</p>
          <ul class="space-y-2">
            <li class="flex items-center text-sm text-gray-600">
              <i class="fas fa-check text-green-500 mr-2"></i>
              Mata pelajaran lengkap
            </li>
            <li class="flex items-center text-sm text-gray-600">
              <i class="fas fa-check text-green-500 mr-2"></i>
              Pembelajaran interaktif
            </li>
            <li class="flex items-center text-sm text-gray-600">
              <i class="fas fa-check text-green-500 mr-2"></i>
              Evaluasi berkelanjutan
            </li>
          </ul>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8 card-hover border border-gray-100">
          <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6">
            <i class="fas fa-flask text-green-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-4">Program MIPA</h3>
          <p class="text-gray-600 mb-6">Penguatan mata pelajaran Matematika dan Ilmu Pengetahuan Alam dengan
            laboratorium lengkap dan praktikum terpadu.</p>
          <ul class="space-y-2">
            <li class="flex items-center text-sm text-gray-600">
              <i class="fas fa-check text-green-500 mr-2"></i>
              Lab IPA modern
            </li>
            <li class="flex items-center text-sm text-gray-600">
              <i class="fas fa-check text-green-500 mr-2"></i>
              Olimpiade sains
            </li>
            <li class="flex items-center text-sm text-gray-600">
              <i class="fas fa-check text-green-500 mr-2"></i>
              Eksperimen praktis
            </li>
          </ul>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8 card-hover border border-gray-100">
          <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mb-6">
            <i class="fas fa-palette text-purple-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-4">Ekstrakurikuler</h3>
          <p class="text-gray-600 mb-6">Beragam kegiatan ekstrakurikuler untuk mengembangkan bakat, minat, dan soft
            skills siswa di berbagai bidang.</p>
          <ul class="space-y-2">
            <li class="flex items-center text-sm text-gray-600">
              <i class="fas fa-check text-green-500 mr-2"></i>
              Olahraga & seni
            </li>
            <li class="flex items-center text-sm text-gray-600">
              <i class="fas fa-check text-green-500 mr-2"></i>
              Pramuka & PMR
            </li>
            <li class="flex items-center text-sm text-gray-600">
              <i class="fas fa-check text-green-500 mr-2"></i>
              English club
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Facilities Section -->
  <section id="fasilitas" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <span class="text-green-600 font-semibold text-lg">Fasilitas Sekolah</span>
        <h2 class="text-4xl font-bold text-gray-900 mt-4 mb-6">
          Fasilitas Modern & Lengkap
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Didukung oleh fasilitas pendidikan yang modern dan lengkap untuk menunjang proses pembelajaran yang optimal
        </p>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl p-6 text-center card-hover">
          <i class="fas fa-chalkboard-teacher text-green-600 text-3xl mb-4"></i>
          <h4 class="font-semibold text-gray-900 mb-2">Ruang Kelas AC</h4>
          <p class="text-sm text-gray-600">24 ruang kelas ber-AC dengan proyektor</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center card-hover">
          <i class="fas fa-microscope text-green-600 text-3xl mb-4"></i>
          <h4 class="font-semibold text-gray-900 mb-2">Lab IPA</h4>
          <p class="text-sm text-gray-600">Laboratorium IPA lengkap dan modern</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center card-hover">
          <i class="fas fa-desktop text-purple-600 text-3xl mb-4"></i>
          <h4 class="font-semibold text-gray-900 mb-2">Lab Komputer</h4>
          <p class="text-sm text-gray-600">40 unit komputer dengan internet</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center card-hover">
          <i class="fas fa-book text-orange-600 text-3xl mb-4"></i>
          <h4 class="font-semibold text-gray-900 mb-2">Perpustakaan</h4>
          <p class="text-sm text-gray-600">5000+ koleksi buku dan e-library</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center card-hover">
          <i class="fas fa-basketball-ball text-red-600 text-3xl mb-4"></i>
          <h4 class="font-semibold text-gray-900 mb-2">Lapangan Olahraga</h4>
          <p class="text-sm text-gray-600">Lapangan basket, voli, dan badminton</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center card-hover">
          <i class="fas fa-mosque text-teal-600 text-3xl mb-4"></i>
          <h4 class="font-semibold text-gray-900 mb-2">Masjid</h4>
          <p class="text-sm text-gray-600">Tempat ibadah yang nyaman</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center card-hover">
          <i class="fas fa-utensils text-yellow-600 text-3xl mb-4"></i>
          <h4 class="font-semibold text-gray-900 mb-2">Kantin Sehat</h4>
          <p class="text-sm text-gray-600">Kantin dengan menu sehat bergizi</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center card-hover">
          <i class="fas fa-parking text-gray-600 text-3xl mb-4"></i>
          <h4 class="font-semibold text-gray-900 mb-2">Parkir Luas</h4>
          <p class="text-sm text-gray-600">Area parkir yang aman dan tertata</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="kontak" class="bg-green-600 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid md:grid-cols-2 gap-12 items-center">
        <div class="text-white">
          <h2 class="text-4xl font-bold mb-6">Bergabunglah Dengan Kami</h2>
          <p class="text-green-100 mb-8 text-lg leading-relaxed">
            Jadilah bagian dari keluarga besar <strong>SMP Muhammadiyah 1 Mlati</strong>. Daftarkan putra-putri
            Anda sekarang untuk masa depan yang gemilang.
          </p>

          <div class="space-y-4">
            <div class="flex items-center">
              <i class="fas fa-map-marker-alt text-yellow-300 text-xl mr-4"></i>
              <span>Jl. Pendidikan No. 123, Sampit, Kalimantan Tengah</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-phone text-yellow-300 text-xl mr-4"></i>
              <span>(0531) 123-4567</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-envelope text-yellow-300 text-xl mr-4"></i>
              <span>info@arafahsampit.sch.id</span>
            </div>
            <div class="flex items-center">
              <i class="fas fa-clock text-yellow-300 text-xl mr-4"></i>
              <span>Senin - Jumat: 07:00 - 16:00 WIB</span>
            </div>
          </div>

          <div class="flex space-x-4 mt-8">
            <a href="#"
              class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition-colors">
              <i class="fab fa-facebook-f text-white"></i>
            </a>
            <a href="#"
              class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition-colors">
              <i class="fab fa-instagram text-white"></i>
            </a>
            <a href="#"
              class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition-colors">
              <i class="fab fa-youtube text-white"></i>
            </a>
            <a href="#"
              class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center hover:bg-opacity-30 transition-colors">
              <i class="fab fa-whatsapp text-white"></i>
            </a>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-2xl">
          <h3 class="text-2xl font-bold text-gray-900 mb-6">Hubungi Kami</h3>
          <form class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
              <input type="text"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                placeholder="Masukkan nama lengkap">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
              <input type="email"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                placeholder="Masukkan email">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
              <input type="tel"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                placeholder="Masukkan nomor telepon">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
              <textarea rows="4"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                placeholder="Tulis pesan Anda..."></textarea>
            </div>
            <button type="submit"
              class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
              <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-green-800 text-white pt-12 pb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <!-- Kolom 1: Logo dan Deskripsi -->
        <div>
          <h2 class="text-2xl font-bold text-white mb-4">SMP Muhammadiyah 1 Mlati</h2>
          <p class="text-green-100 leading-relaxed">
            Sekolah Islam terpadu yang berkomitmen mencetak generasi berakhlak, cerdas, dan berdaya saing tinggi dalam
            menghadapi tantangan zaman.
          </p>
        </div>

        <!-- Kolom 2: Navigasi -->
        <div>
          <h3 class="text-xl font-semibold mb-4 text-white">Navigasi</h3>
          <ul class="space-y-2 text-green-100">
            <li><a href="#beranda" class="hover:text-white transition">Beranda</a></li>
            <li><a href="#profil" class="hover:text-white transition">Profil</a></li>
            <li><a href="#program" class="hover:text-white transition">Program</a></li>
            <li><a href="#kontak" class="hover:text-white transition">Kontak</a></li>
          </ul>
        </div>

        <!-- Kolom 3: Kontak -->
        <div>
          <h3 class="text-xl font-semibold mb-4 text-white">Kontak Kami</h3>
          <p class="text-green-100 mb-2"><i class="fas fa-map-marker-alt mr-2"></i>Jl. Pendidikan No. 9, Sampit</p>
          <p class="text-green-100 mb-2"><i class="fas fa-phone mr-2"></i>(0531) 123456</p>
          <p class="text-green-100"><i class="fas fa-envelope mr-2"></i>info@arafahsampit.sch.id</p>
        </div>
      </div>

      <div class="border-t border-green-600 pt-6 text-center text-green-200 text-sm">
        &copy; 2025 SMP Muhammadiyah 1 Mlati. All rights reserved.
      </div>
    </div>
  </footer>
