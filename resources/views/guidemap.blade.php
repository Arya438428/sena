
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide Map - Museum Brawijaya</title>
    <!-- Memuat Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Memuat Font Bree Serif untuk kesan klasik yang berbeda -->
    <link href="https://fonts.googleapis.com/css2?family=Bree+Serif&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Reset & Fix Overflow */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            overflow-x: hidden;
        }

        body {
            margin: 0;
            padding: 0;
        }

        /* Definisi Warna Kustom */
        .bg-brawijaya-cream {
            background-color: #FFFCD7;
        }

        .text-brawijaya-dark {
            color: #333333;
        }

        .header-bg {
            background-color: #D9D9D9;
        }

        .title-color {
            color: #663300;
        }

        .font-vintage {
            font-family: 'Bree Serif', serif;
        }

        .grain-effect {
            position: relative;
        }

        .grain-effect::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 222%;
            background-image: radial-gradient(circle, transparent 0.1px, rgba(0, 0, 0, 0.1) 5px);
            background-size: 4px 4px;
            pointer-events: none;
            opacity: 0.8;
            z-index: 1;
        }

        .vintage-frame {
            border: 1px solid #663300;
            padding: 2px;
            background-color: #f7f1e3;
            box-shadow: 4px 4px 8px rgba(0, 0, 0, 0.4);
            border-radius: 4px;
            display: inline-block;
            max-width: 100%;
        }

        .vintage-image {
            filter: brightness(80%) contrast(110%) sepia(20%) hue-rotate(-20deg);
            max-width: 100%;
            height: auto;
        }

        .nav-text-color {
            color: #4a5732;
            font-size: 1.125rem;
            font-weight: 700;
        }

        .nav-active-bg {
            background-color: #f7f1e3;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2) inset;
        }

        .header-container {
            background-color: #D9D9D9;
            position: relative;
            z-index: 20;
            padding-bottom: 0px;
            border-bottom: 3px solid #9D8484;
            width: 100%;
            overflow-x: hidden;
        }

        .header-container::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle, transparent 1px, rgba(0, 0, 0, 0.1) 1px);
            background-size: 4px 4px;
            pointer-events: none;
            opacity: 0.6;
            z-index: 1;
        }

        .nav-link-item {
            transform: skewX(-10deg);
            position: relative;
            overflow: hidden;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            padding-left: 0;
            padding-right: 0;
            flex-grow: 1;
            border-right: 1px solid #9D8484;
            z-index: 25;
        }

        .nav-link-item:last-child {
            border-right: none;
        }

        .nav-link-item.nav-active-bg+.nav-link-item {
            border-left: none;
        }

        .nav-link-content {
            transform: skewX(10deg);
            display: block;
            width: 100%;
            text-align: center;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            white-space: nowrap;
        }

        .nav-active-bg {
            z-index: 30;
            border-right: 1px solid #9D8484;
        }

        .nav-link-item::before {
            display: none;
        }

        .nav-link-item {
            margin-right: 0;
        }

        .nav-active-bg {
            margin-right: -1px;
        }

        .nav-active-bg+.nav-link-item {
            margin-left: -1px;
        }

        /* Fix Main & HR */
        main {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        hr {
            width: 90% !important;
            max-width: 100% !important;
            margin-left: auto !important;
            margin-right: auto !important;
        }

        section {
            width: 100%;
            overflow-x: hidden;
        }

        /* Denah Container */
        .denah-container {
            background-color: #D4D4D4;
            border: 3px solid #9D8484;
            padding: 30px;
            border-radius: 4px;
            margin: 20px 0;
        }

        .ruangan-box {
            border: 2px solid #666666;
            background-color: #E8E8E8;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 80px;
            font-weight: bold;
            color: #333333;
            font-family: 'Bree Serif', serif;
        }

        .gerbang-box {
            border: 2px dashed #666666;
            background-color: #D0D0D0;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            color: #333333;
            font-family: 'Bree Serif', serif;
        }

        .legend-box {
            background-color: #f7f1e3;
            border: 1px solid #9D8484;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }

        .legend-box strong {
            color: #663300;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            hr {
                width: 95% !important;
            }
        }

        @media (max-width: 768px) {
            main {
                padding: 1.5rem 1rem !important;
            }

            hr {
                width: 98% !important;
            }
        }
    </style>
</head>

<body class="bg-brawijaya-cream font-vintage text-brawijaya-dark grain-effect min-h-screen">

    <!-- Header / Navigasi Atas -->
    <header class="header-container sticky top-0">
        <nav class="w-full mx-0 flex flex-wrap text-lg uppercase font-bold z-10 relative">
            <a href="{{ route('beranda') }}"
                class="text-center transition nav-text-color hover:bg-gray-400 nav-link-item">
                <span class="nav-link-content">Brawijaya</span>
            </a>
            <a href="{{ route('guidemap') }}"
                class="text-center transition nav-text-color {{ request()->routeIs('guidemap') ? 'nav-active-bg' : 'hover:bg-gray-400' }} nav-link-item">
                <span class="nav-link-content">Guide Map</span>
            </a>
            <a href="{{ route('reservation') }}"
                class="text-center transition nav-text-color {{ request()->routeIs('reservation') ? 'nav-active-bg' : 'hover:bg-gray-400' }} nav-link-item">
                <span class="nav-link-content">Reservation</span>
            </a>
            <a href="{{ route('kunjungan') }}"
                class="text-center transition nav-text-color hover:bg-gray-400 nav-link-item">
                <span class="nav-link-content">Kunjungan</span>
            </a>
            <a href="{{ route('museum') }}"
                class="text-center transition nav-text-color hover:bg-gray-400 nav-link-item">
                <span class="nav-link-content">Museum</span>
            </a>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="w-full mx-auto py-10 px-12 z-0 overflow-x-hidden">

        <!-- Judul Utama -->
        <section class="text-center mb-10 w-full overflow-x-hidden">
            <h1 class="text-4xl font-bold tracking-widest mb-2 title-color uppercase">
                Guide Map Museum Brawijaya
            </h1>
            <p class="text-lg text-gray-700 tracking-wider font-light">
                GUIDE MAP MUSEUM BRAWIJAYA UNTUK PENGUNJUNG
            </p>
        </section>


        <hr class="border-t-2 border-gray-400 my-12">

        
        <!-- Denah Lantai 1 -->
        <section class="max-w-6xl mx-auto mb-12 w-full overflow-x-hidden">
            <h2 class="text-3xl font-bold text-center title-color mb-8 uppercase">Denah Lantai 1</h2>

            <!-- SINGLE BORDER CONTAINER -->
            <div style="border: 2px solid #666666; padding: 20px; background-color: white; margin: 20px auto;">
                
                <!-- GAMBAR DENAH LANTAI 1 -->
                <div style="text-align: center;">
                    <img src="{{ asset('uploads/denah-lantai-1.png') }}" 
                         alt="Denah Lantai 1 Museum Brawijaya" 
                         style="max-width: 100%; height: auto; display: block; margin: 0 auto;">
                </div>

            </div>
        </section>

        <hr class="border-t-2 border-gray-400 my-12">

        <!-- Keterangan Ruangan -->
        <section class="max-w-6xl mx-auto mb-12 w-full overflow-x-hidden">
            <h2 class="text-3xl font-bold text-center title-color mb-8 uppercase">Keterangan Ruangan</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Kolom 1 -->
                <div>
                    <div class="legend-box">
                        <strong><i class="fas fa-pray mr-2"></i>Musholla</strong>
                        <p class="text-sm text-gray-700 mt-2">Tempat ibadah untuk pengunjung dengan fasilitas.</p>
                    </div>
                    <div class="legend-box">
                        <strong><i class="fas fa-door-open mr-2"></i>Aula</strong>
                        <p class="text-sm text-gray-700 mt-2">Ruang pertemuan dan presentasi untuk kegiatan dan acara khusus.</p>
                    </div>
                    <div class="legend-box">
                        <strong><i class="fas fa-images mr-2"></i>Ruangan</strong>
                        <p class="text-sm text-gray-700 mt-2">Ruang yang tidak untuk umum atau khusus.</p>
                    </div>
                    <div class="legend-box">
                        <strong><i class="fas fa-book mr-2"></i>Perpus</strong>
                        <p class="text-sm text-gray-700 mt-2">Perpustakaan museum tenatang sejarah.</p>
                    </div>
                </div>

                <!-- Kolom 2 -->
                <div>
                    <div class="legend-box">
                        <strong><i class="fas fa-archway mr-2"></i>Museum 1 & 2</strong>
                        <p class="text-sm text-gray-700 mt-2">Ruang koleksi khusus dengan artefak langka dan berharga dari berbagai era.</p>
                    </div>
                    <div class="legend-box">
                        <strong><i class="fas fa-leaf mr-2"></i>Taman</strong>
                        <p class="text-sm text-gray-700 mt-2">Area terbuka hijau untuk bersantai dan istirahat di tengah museum.</p>
                    </div>
                    <div class="legend-box">
                        <strong><i class="fas fa-cash-register mr-2"></i>Kasir</strong>
                        <p class="text-sm text-gray-700 mt-2">Tempat pembayaran tiket masuk dan informasi kunjungan museum.</p>
                    </div>
                    <div class="legend-box">
                        <strong><i class="fas fa-fish mr-2"></i>Kolam Ikan</strong>
                        <p class="text-sm text-gray-700 mt-2">Area kolam ikan hias sebagai daya tarik.</p>
                    </div>
                </div>
            </div>
        </section>

        <hr class="border-t-2 border-gray-400 my-12">

        
        <!-- Tips Pengunjung -->
        <section class="max-w-6xl mx-auto mb-12 w-full overflow-x-hidden">
            <h2 class="text-3xl font-bold text-center title-color mb-8 uppercase">Tips Pengunjung</h2>

            <div style="max-width: 800px; margin: 0 auto;">
                <div class="vintage-frame p-8" style="width: 100%;">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <i class="fas fa-check-circle text-green-700 flex-shrink-0 text-lg mt-0.5"></i>
                                <div>
                                    <strong class="text-gray-800 text-sm block">Mulai dari Kasir</strong>
                                    <p class="text-xs text-gray-700 mt-1">Lakukan pembayaran tiket masuk terlebih dahulu</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <i class="fas fa-check-circle text-green-700 flex-shrink-0 text-lg mt-0.5"></i>
                                <div>
                                    <strong class="text-gray-800 text-sm block">Jelajahi Ruangan Utama</strong>
                                    <p class="text-xs text-gray-700 mt-1">Mulai dari ruangan pameran utama untuk pengalaman optimal</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <i class="fas fa-check-circle text-green-700 flex-shrink-0 text-lg mt-0.5"></i>
                                <div>
                                    <strong class="text-gray-800 text-sm block">Istirahat di Taman</strong>
                                    <p class="text-xs text-gray-700 mt-1">Gunakan area taman untuk bersantai di tengah aktivitas</p>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <i class="fas fa-check-circle text-green-700 flex-shrink-0 text-lg mt-0.5"></i>
                                <div>
                                    <strong class="text-gray-800 text-sm block">Kunjungi Perpustakaan</strong>
                                    <p class="text-xs text-gray-700 mt-1">Periksa referensi untuk informasi lebih mendalam</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <i class="fas fa-check-circle text-green-700 flex-shrink-0 text-lg mt-0.5"></i>
                                <div>
                                    <strong class="text-gray-800 text-sm block">Eksplorasi Koleksi Khusus</strong>
                                    <p class="text-xs text-gray-700 mt-1">Jangan lewatkan Museum 1 & 2 dengan koleksi terbaik</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <i class="fas fa-check-circle text-green-700 flex-shrink-0 text-lg mt-0.5"></i>
                                <div>
                                    <strong class="text-gray-800 text-sm block">Keluar dengan Teratur</strong>
                                    <p class="text-xs text-gray-700 mt-1">Gunakan pintu Keluar - Masuk untuk meninggalkan museum</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr class="border-t-2 border-gray-400 my-12">

        <!-- Informasi Penting -->
        <section class="max-w-6xl mx-auto mb-16 w-full overflow-x-hidden">
            <h2 class="text-3xl font-bold text-center title-color mb-8 uppercase">Informasi Penting</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="vintage-frame p-6 text-center">
                    <i class="fas fa-clock text-3xl title-color mb-3 block"></i>
                    <strong class="text-gray-800 block mb-2">Jam Operasional</strong>
                    <p class="text-sm text-gray-700">
                        <br>
                        Setiap Hari: 08:00 - 15:00<br>
                        Libur Nasional: Tutup
                    </p>
                </div>

                <div class="vintage-frame p-6 text-center">
                    <i class="fas fa-phone text-3xl title-color mb-3 block"></i>
                    <strong class="text-gray-800 block mb-2">Hubungi Kami</strong>
                    <p class="text-sm text-gray-700">
                        <br>
                        Telepon: (0341) 562394<br>
                    </p>
                </div>

                <div class="vintage-frame p-6 text-center">
                    <i class="fas fa-parking text-3xl title-color mb-3 block"></i>
                    <strong class="text-gray-800 block mb-2">Akses & Parkir</strong>
                    <p class="text-sm text-gray-700">
                        Lokasi: Jl. Ijen, Malang<br>
                        Parkir: Cukup luas<br>
                        Akses: Mudah dari pusat kota
                    </p>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="text-center text-gray-600 py-6 text-sm mt-auto w-full overflow-x-hidden border-t-2 border-gray-400">
        <p class="font-vintage">&copy; 2025 Museum Brawijaya, Malang.</p>
        <a href="{{ route('admin.beranda.index') }}" class="text-blue-600 hover:underline text-xs mt-2 inline-block">
            <i class="fas fa-lock mr-1"></i>Admin Panel
        </a>
    </footer>

</body>

</html>