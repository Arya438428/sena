<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museum Brawijaya | Beranda</title>
    <!-- Memuat Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Memuat Font Bree Serif untuk kesan klasik yang berbeda -->
    <link href="https://fonts.googleapis.com/css2?family=Bree+Serif&display=swap" rel="stylesheet">
    <!-- Memuat Font Awesome untuk Icons -->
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
            background-color: #545454;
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
            height: 400%;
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
                class="text-center transition nav-text-color {{ request()->routeIs('beranda') ? 'nav-active-bg' : 'hover:bg-gray-400' }} nav-link-item">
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
                class="text-center transition nav-text-color {{ request()->routeIs('kunjungan') ? 'nav-active-bg' : 'hover:bg-gray-400' }} nav-link-item">
                <span class="nav-link-content">Kunjungan</span>
            </a>
            <a href="{{ route('museum') }}"
                class="text-center transition nav-text-color {{ request()->routeIs('museum') ? 'nav-active-bg' : 'hover:bg-gray-400' }} nav-link-item">
                <span class="nav-link-content">Museum</span>
            </a>
        </nav>
    </header>

    <!-- Konten Utama Museum -->
    <main class="w-full mx-auto py-10 px-12 z-0 overflow-x-hidden">
        <?php
use App\Models\BerandaContent;
$contents = BerandaContent::orderBy('order')->get();
        ?>

        <!-- Judul Utama (Dinamis) -->
        @php
            $judulUtama = $contents->firstWhere('section_name', 'Judul Utama');
            $subtitleUtama = $contents->firstWhere('section_name', 'Subtitle Utama');
        @endphp
        <section class="text-center mb-10 w-full overflow-x-hidden">
            <h1 class="text-4xl font-bold tracking-widest mb-1 title-color uppercase">
                {{ $judulUtama->text_content ?? 'MUSEUM BRAWIJAYA' }}
            </h1>
            <p class="text-lg text-gray-700 tracking-wider font-light">
                {{ $subtitleUtama->text_content ?? 'BERDIRI PADA TAHUN 1967' }}
            </p>
        </section>

        <!-- Deskripsi Pendahuluan (Dinamis) -->
        @php
            $deskripsiPendahuluan = $contents->firstWhere('section_name', 'Panel Deskripsi');
        @endphp
        <section class="max-w-6xl mx-auto text-center leading-loose text-lg mb-12 px-6 w-full overflow-x-hidden">
            <p class="p-8">
                {!! nl2br(e($deskripsiPendahuluan->text_content ?? '')) !!}
            </p>
        </section>

        <!-- Galeri Gambar Bagian 1 (Outdoor) - DINAMIS -->
        @php
            $gambarPatungMasuk = $contents->firstWhere('section_name', 'Gambar Patung Masuk');
            $gambarTank = $contents->firstWhere('section_name', 'Gambar Tank');
        @endphp
        <section class="flex flex-wrap justify-center gap-32 mb-10 w-full overflow-x-hidden">
            <!-- Gambar Kiri (Patung/Masuk) -->
            @if($gambarPatungMasuk && $gambarPatungMasuk->image_path)
                <div class="w-full md:w-5/12 vintage-frame">
                    <img src="{{ asset(path: 'uploads/' . $gambarPatungMasuk->image_path) }}"
                        alt="Patung Pintu Masuk Museum Brawijaya" class="w-full h-auto object-cover vintage-image"
                        style="min-height: 250px;">
                </div>
            @else
                <div class="w-full md:w-5/12 vintage-frame">
                    <img src="https://placehold.co/600x400/594a37/e0d8c7?text=Patung+Pintu+Masuk+Museum"
                        alt="Patung Pintu Masuk Museum Brawijaya" class="w-full h-auto object-cover vintage-image"
                        style="min-height: 250px;">
                </div>
            @endif

            <!-- Gambar Kanan (Tank) -->
            @if($gambarTank && $gambarTank->image_path)
                <div class="w-full md:w-5/12 vintage-frame">
                    <img src="{{ asset('uploads/' . $gambarTank->image_path) }}" alt="Koleksi Tank Museum Brawijaya"
                        class="w-full h-auto object-cover vintage-image" style="min-height: 250px;">
                </div>
            @else
                <div class="w-full md:w-5/12 vintage-frame">
                    <img src="https://placehold.co/600x400/594a37/e0d8c7?text=Koleksi+Tank+Brawijaya"
                        alt="Koleksi Tank Museum Brawijaya" class="w-full h-auto object-cover vintage-image"
                        style="min-height: 250px;">
                </div>
            @endif
        </section>

        <hr class="border-t-2 border-gray-400 my-20">

        <!-- Bagian 2: Teks Deskripsi Lanjut & Koleksi Indoor - DINAMIS -->
        @php
            $deskripsiAwal = $contents->firstWhere('section_name', 'Deskripsi Awal');
            $gambarKoleksiIndoor = $contents->firstWhere('section_name', 'Gambar Koleksi Indoor');
        @endphp
        <section class="flex flex-wrap justify-center items-start gap-32 mb-10 w-full overflow-x-hidden">
            <!-- Kotak Teks Kiri -->
            <div class="w-full md:w-5/12 p-6 text-base leading-relaxed text-justify vintage-frame">
                {!! nl2br(e($deskripsiAwal->text_content ?? '')) !!}
            </div>

            <!-- Gambar Kanan (Koleksi Indoor) -->
            @if($gambarKoleksiIndoor && $gambarKoleksiIndoor->image_path)
                <div class="w-full md:w-5/12 vintage-frame">
                    <img src="{{ asset('uploads/' . $gambarKoleksiIndoor->image_path) }}"
                        alt="Koleksi di dalam Museum Brawijaya" class="w-full h-auto object-cover vintage-image"
                        style="min-height: 250px;">
                </div>
            @else
                <div class="w-full md:w-5/12 vintage-frame">
                    <img src="https://placehold.co/600x400/594a37/e0d8c7?text=Koleksi+Indoor+Museum"
                        alt="Koleksi di dalam Museum Brawijaya" class="w-full h-auto object-cover vintage-image"
                        style="min-height: 250px;">
                </div>
            @endif
        </section>

        <hr class="border-t-2 border-gray-400 my-20">

        <!-- Bagian 3: Prasasti & Deskripsi Lanjutan - DINAMIS -->
        @php
            $deskripsiPrasasti = $contents->firstWhere('section_name', 'Deskripsi Prasasti');
            $gambarPrasasti = $contents->firstWhere('section_name', 'Gambar Prasasti');
        @endphp
        <section class="flex flex-wrap justify-center items-start gap-32 mb-10 w-full overflow-x-hidden">
            <!-- Gambar Kiri (Prasasti) -->
            @if($gambarPrasasti && $gambarPrasasti->image_path)
                <div class="w-full md:w-5/12 vintage-frame">
                    <img src="{{ asset('uploads/' . $gambarPrasasti->image_path) }}" alt="Prasasti di Museum Brawijaya"
                        class="w-full h-auto object-cover vintage-image" style="min-height: 250px;">
                </div>
            @else
                <div class="w-full md:w-5/12 vintage-frame">
                    <img src="https://placehold.co/600x400/333333/FFFFFF?text=Prasasti+Museum"
                        alt="Prasasti di Museum Brawijaya" class="w-full h-auto object-cover vintage-image"
                        style="min-height: 250px;">
                </div>
            @endif

            <!-- Kotak Teks Kanan (Deskripsi Prasasti/Detail) -->
            <div class="w-full md:w-5/12 p-6 text-base leading-relaxed text-justify vintage-frame">
                {!! nl2br(e($deskripsiPrasasti->text_content ?? '')) !!}
            </div>
        </section>

        <hr class="border-t-2 border-gray-400 my-20">

        <!-- Bagian 4: Logo dan Penjelasan Akhir - DINAMIS -->
        @php
            $penjelasanFilosofi = $contents->firstWhere('section_name', 'Penjelasan Filosofi');
            $gambarLogoBrawijaya = $contents->firstWhere('section_name', 'Gambar Logo Brawijaya');
        @endphp
        <section class="text-center max-w-5xl mx-auto px-6 mb-16 w-full overflow-x-hidden">
            <div class="flex justify-center mb-8">
                @if($gambarLogoBrawijaya && $gambarLogoBrawijaya->image_path)
                    <div>
                        <img src="{{ asset('uploads/' . $gambarLogoBrawijaya->image_path) }}" alt="Logo Museum Brawijaya"
                            class="object-contain" style="max-height: 1000px; max-width: 100%;">
                    </div>
                @else
                    <div>
                        <img src="https://placehold.co/150x150/663300/FFFFFF?text=LOGO"
                            alt="Logo Museum Brawijaya Placeholder" class="object-contain"
                            style="max-height: 150px; max-width: 100%;">
                    </div>
                @endif
            </div>

            <!-- Penjelasan Filosofi -->
            <div class="text-xs text-center leading-loose">
                {!! nl2br(e($penjelasanFilosofi->text_content ?? '')) !!}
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