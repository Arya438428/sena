
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation - Museum Brawijaya</title>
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
            height: 200%;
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

        /* Form Styling */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333333;
            font-weight: bold;
            font-family: 'Bree Serif', serif;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #9D8484;
            border-radius: 4px;
            background-color: #f7f1e3;
            color: #333333;
            font-family: 'Bree Serif', serif;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #663300;
            box-shadow: 0 0 5px rgba(102, 51, 0, 0.3);
        }

        .btn-submit {
            background-color: #1a1a1a;
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Bree Serif', serif;
        }

        .btn-submit:hover {
            background-color: #333333;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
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
                class="text-center transition nav-text-color hover:bg-gray-400 nav-link-item">
                <span class="nav-link-content">Guide Map</span>
            </a>
            <a href="#"
                class="text-center transition nav-text-color {{ request()->is('reservation') || request()->is('reservation/*') ? 'nav-active-bg' : 'hover:bg-gray-400' }} nav-link-item">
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
                Reservation Museum Brawijaya
            </h1>
            <p class="text-lg text-gray-700 tracking-wider font-light">
                PEMESANAN AULA MUSEUM BRAWIJAYA
            </p>
        </section>

        <hr class="border-t-2 border-gray-400 my-12">

        <!-- Form Reservation -->
        <section class="max-w-4xl mx-auto mb-12 w-full overflow-x-hidden">
            <h2 class="text-3xl font-bold text-center title-color mb-8 uppercase">Denah Aula</h2>

            <!-- SINGLE BORDER CONTAINER -->
            <div style="border: 2px solid #666666; padding: 30px; background-color: white; margin: 20px auto;">
                
                <!-- GAMBAR FORM RESERVASI -->
                <div style="text-align: center;">
                    <img src="{{ asset('uploads/form-reservasi.png') }}" 
                         alt="Denah Aula Museum Brawijaya" 
                         style="max-width: 100%; height: auto; display: block; margin: 0 auto;">
                </div>

            </div>
        </section>

        <hr class="border-t-2 border-gray-400 my-12">

        <!-- Informasi Penting -->
        <section class="max-w-6xl mx-auto mb-16 w-full overflow-x-hidden">
            <h2 class="text-3xl font-bold text-center title-color mb-8 uppercase">Informasi Penting</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="vintage-frame p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 title-color flex items-center gap-2">
                        <i class="fas fa-phone"></i>Hubungi Kami
                    </h3>
                    <p class="text-sm text-gray-700 mb-3">
                        <strong>WhatsApp:</strong> +62 123456789<br>
                        <br>
                        <br>
                        
                    </p>
                    <p class="text-xs text-gray-600">
                        Hubungi kami untuk pertanyaan atau perubahan jadwal reservasi
                    </p>
                </div>

                <div class="vintage-frame p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 title-color flex items-center gap-2">
                        <i class="fas fa-clock"></i>Jam Operasional
                    </h3>
                    <p class="text-sm text-gray-700 mb-3">
                        <strong>Setiap Hari:</strong> 08:00 - 15:00<br>
                        <strong>Libur Nasional:</strong> Tutup<br>
                        <br>
                    </p>
                    <p class="text-xs text-gray-600">
                        Pastikan reservasi Anda sesuai jam operasional kami
                    </p>
                </div>

                <div class="vintage-frame p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 title-color flex items-center gap-2">
                        <i class="fas fa-money-bill"></i>Harga
                    </h3>
                    <p class="text-sm text-gray-700 mb-3">
                        <strong>Harga:</strong> Menyesuaikan acara dan lama acara<br>
                        <br>
                        <br>
                    </p>
                    <p class="text-xs text-gray-600">
                        Harga bervariasi
                    </p>
                </div>

                <div class="vintage-frame p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 title-color flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>Syarat & Ketentuan
                    </h3>
                    <p class="text-sm text-gray-700 mb-3">
                        • Nomor yang dihubungi hanya di nomor yang tertera<br>
                        • Pembayaran sudah harus lunas sebelum H-3 hari acara<br>
                        • Perubahan jadwal reservasi max H-4<br>
                    </p>
                    <p class="text-xs text-gray-600">
                        Baca kebijakan lengkap di website kami
                    </p>
                </div>
            </div>
        </section>

        <hr class="border-t-2 border-gray-400 my-12">

        
        <!-- FAQ Section -->
        <section class="max-w-6xl mx-auto mb-16 w-full overflow-x-hidden">
            <h2 class="text-3xl font-bold text-center title-color mb-8 uppercase">Pertanyaan yang Sering Diajukan</h2>

            <div style="max-width: 900px; margin: 0 auto;">
                <div class="space-y-4">
                    <div class="vintage-frame p-6" style="width: 100%;">
                        <h3 class="text-lg font-bold text-gray-800 mb-2 title-color">
                            <i class="fas fa-question-circle mr-2"></i>Apakah ada biaya tambahan untuk reservasi selain biaya yang sudah disepakati?
                        </h3>
                        <p class="text-sm text-gray-700">
                            Tidak ada.
                        </p>
                    </div>

                    <div class="vintage-frame p-6" style="width: 100%;">
                        <h3 class="text-lg font-bold text-gray-800 mb-2 title-color">
                            <i class="fas fa-question-circle mr-2"></i>Muat untuk berapa jumlah pengunjung dalam satu gedung?
                        </h3>
                        <p class="text-sm text-gray-700">
                            Maximal 300 orang.
                        </p>
                    </div>

                    <div class="vintage-frame p-6" style="width: 100%;">
                        <h3 class="text-lg font-bold text-gray-800 mb-2 title-color">
                            <i class="fas fa-question-circle mr-2"></i>Apakah bisa digunakan full 24 jam?
                        </h3>
                        <p class="text-sm text-gray-700">
                            Tidak bisa.
                        </p>
                    </div>

                    <div class="vintage-frame p-6" style="width: 100%;">
                        <h3 class="text-lg font-bold text-gray-800 mb-2 title-color">
                            <i class="fas fa-question-circle mr-2"></i>Bagaimana jika ingin membatalkan reservasi?
                        </h3>
                        <p class="text-sm text-gray-700">
                            Pembatalan dapat dilakukan hingga 3 hari sebelum jadwal. Hubungi kami untuk informasi lebih lengkap.
                        </p>
                    </div>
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