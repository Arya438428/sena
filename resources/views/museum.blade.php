<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#663300">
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
            height: 580%;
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
            display: block;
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
            padding-bottom: 0;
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
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* Tab Content Style */
        .tab-section {
            width: 100%;
            overflow-x: hidden;
        }

        .tab-title {
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
            margin: 2rem 0 1.5rem 0;
            color: #663300;
            font-family: 'Bree Serif', serif;
        }

        .gallery-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .gallery-item {
            width: 500px;
            height: 500px;
            flex-shrink: 0;
        }

        /* Mobile Optimization */
        @media (max-width: 1024px) {
            hr {
                width: 95% !important;
            }
        }

        @media (max-width: 768px) {

            html,
            body {
                font-size: 14px;
            }

            main {
                padding: 1rem !important;
            }

            hr {
                width: 98% !important;
            }

            .gallery-grid {
                gap: 1rem;
            }

            .gallery-item {
                width: 280px;
                height: 280px;
            }

            .tab-title {
                font-size: 1.3rem;
            }

            .nav-text-color {
                font-size: 0.85rem;
            }

            .nav-link-content {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
        }

        @media (max-width: 480px) {

            html,
            body {
                font-size: 13px;
            }

            main {
                padding: 0.75rem !important;
            }

            .gallery-item {
                width: 180px;
                height: 180px;
            }

            .tab-title {
                font-size: 1.1rem;
                margin: 1.5rem 0 1rem 0;
            }

            .nav-text-color {
                font-size: 0.7rem;
            }

            .nav-link-content {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
                font-size: 0.8rem;
            }
        }

        @media (max-height: 500px) and (orientation: landscape) {
            main {
                padding: 0.5rem !important;
            }

            .gallery-item {
                width: 150px;
                height: 150px;
            }

            .tab-title {
                margin: 0.5rem 0;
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

        <!-- Senjata Bersejarah Section -->
        @php
            $senjata1 = $contents->firstWhere('section_name', 'Senjata 1');
            $senjata2 = $contents->firstWhere('section_name', 'Senjata 2');
            $senjata3 = $contents->firstWhere('section_name', 'Senjata 3');
            $judulsenjata = $contents->firstWhere('section_name', 'Judul Senjata');
            $deskripsi1 = $contents->firstWhere('section_name', 'Deskripsi 1');
        @endphp

        <div class="text-center mb-10 w-full overflow-x-hidden">
            <h2 class="text-4xl font-bold tracking-widest mb-10 title-color uppercase">
                {!! nl2br(e($judulsenjata->text_content ?? '')) !!}
            </h2>

            <div class="gallery-grid">
                @if($senjata1 && $senjata1->image_path)
                    <div class="gallery-item vintage-frame">
                        <img src="{{ asset('uploads/' . $senjata1->image_path) }}"
                            class="w-full h-full object-cover vintage-image" alt="Senjata 1" loading="lazy">
                    </div>
                @endif

                @if($senjata2 && $senjata2->image_path)
                    <div class="gallery-item vintage-frame">
                        <img src="{{ asset('uploads/' . $senjata2->image_path) }}"
                            class="w-full h-full object-cover vintage-image" alt="Senjata 2" loading="lazy">
                    </div>
                @endif

                @if($senjata3 && $senjata3->image_path)
                    <div class="gallery-item vintage-frame">
                        <img src="{{ asset('uploads/' . $senjata3->image_path) }}"
                            class="w-full h-full object-cover vintage-image" alt="Senjata 3" loading="lazy">
                    </div>
                @endif
            </div>

            <section class="max-w-6xl mx-auto text-center leading-loose text-lg mb-12 px-6 w-full overflow-x-hidden">
                <p class="p-2">
                    {!! nl2br(e($deskripsi1->text_content ?? '')) !!}
                </p>
            </section>

            <hr class="border-t-2 border-gray-400 my-20">
        </div>

        <!-- Benda Peninggalan Section -->
        @php
            $benda1 = $contents->firstWhere('section_name', 'Benda 1');
            $benda2 = $contents->firstWhere('section_name', 'Benda 2');
            $benda3 = $contents->firstWhere('section_name', 'Benda 3');
            $judulbenda = $contents->firstWhere('section_name', 'Judul Benda');
            $deskripsi2 = $contents->firstWhere('section_name', 'Deskripsi 2');
        @endphp

        <div class="text-center mb-10 w-full overflow-x-hidden">
            <h2 class="text-4xl font-bold tracking-widest mb-10 title-color uppercase">
                {!! nl2br(e($judulbenda->text_content ?? '')) !!}
            </h2>

            <div class="gallery-grid">
                @if($benda1 && $benda1->image_path)
                    <div class="gallery-item vintage-frame">
                        <img src="{{ asset('uploads/' . $benda1->image_path) }}"
                            class="w-full h-full object-cover vintage-image" alt="Benda 1" loading="lazy">
                    </div>
                @endif

                @if($benda2 && $benda2->image_path)
                    <div class="gallery-item vintage-frame">
                        <img src="{{ asset('uploads/' . $benda2->image_path) }}"
                            class="w-full h-full object-cover vintage-image" alt="Benda 2" loading="lazy">
                    </div>
                @endif

                @if($benda3 && $benda3->image_path)
                    <div class="gallery-item vintage-frame">
                        <img src="{{ asset('uploads/' . $benda3->image_path) }}"
                            class="w-full h-full object-cover vintage-image" alt="Benda 3" loading="lazy">
                    </div>
                @endif
            </div>

            <section class="max-w-6xl mx-auto text-center leading-loose text-lg mb-12 px-6 w-full overflow-x-hidden">
                <p class="p-2">
                    {!! nl2br(e($deskripsi2->text_content ?? '')) !!}
                </p>
            </section>

            <hr class="border-t-2 border-gray-400 my-20">
        </div>

        <!-- Koleksi Pertama -->
        @php
            $peninggalan1 = $contents->firstWhere('section_name', 'Peninggalan 1');
            $peninggalan2 = $contents->firstWhere('section_name', 'Peninggalan 2');
            $deskripsi3 = $contents->firstWhere('section_name', 'Deskripsi 3');
        @endphp

        <div class="flex flex-wrap justify-center items-start gap-20 mb-10">
            <div class="w-full md:w-2/5">
                <div class="gallery-grid flex-col items-center">
                    @if($peninggalan1 && $peninggalan1->image_path)
                        <div class="w-full md:w-10/12 vintage-frame">
                            <img src="{{ asset('uploads/' . $peninggalan1->image_path) }}"
                                class="w-full h-full object-cover vintage-image" alt="Peninggalan 1" loading="lazy">
                        </div>
                    @endif

                    @if($peninggalan2 && $peninggalan2->image_path)
                        <div class="w-full md:w-10/12 vintage-frame">
                            <img src="{{ asset('uploads/' . $peninggalan2->image_path) }}"
                                class="w-full h-full object-cover vintage-image" alt="Peninggalan 2" loading="lazy">
                        </div>
                    @endif
                </div>
            </div>

            <div class="w-full md:w-5/12 p-6 text-base leading-relaxed text-justify vintage-frame">
                <p>
                    {!! nl2br(e($deskripsi3->text_content ?? '')) !!}
                </p>
            </div>
        </div>

        <hr class="border-t-2 border-gray-400 my-20">

        <!-- Diorama Pertempuran Section -->
        @php
            $peninggalan3 = $contents->firstWhere('section_name', 'Peninggalan 3');
            $peninggalan4 = $contents->firstWhere('section_name', 'Peninggalan 4');
            $deskripsi4 = $contents->firstWhere('section_name', 'Deskripsi 4');
        @endphp

        <div class="flex flex-wrap justify-center items-start gap-20 mb-10">
            <div class="w-full md:w-5/12 p-6 text-base leading-relaxed text-justify vintage-frame">
                <p>
                    {!! nl2br(e($deskripsi4->text_content ?? '')) !!}
                </p>
            </div>

            <div class="w-full md:w-2/5">
                <div class="gallery-grid flex-col items-center">
                    @if($peninggalan3 && $peninggalan3->image_path)
                        <div class="w-full md:w-10/12 vintage-frame">
                            <img src="{{ asset('uploads/' . $peninggalan3->image_path) }}"
                                class="w-full h-full object-cover vintage-image" alt="Peninggalan 3" loading="lazy">
                        </div>
                    @endif

                    @if($peninggalan4 && $peninggalan4->image_path)
                        <div class="w-full md:w-10/12 vintage-frame">
                            <img src="{{ asset('uploads/' . $peninggalan4->image_path) }}"
                                class="w-full h-full object-cover vintage-image" alt="Peninggalan 4" loading="lazy">
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <hr class="border-t-2 border-gray-400 my-20">

        <!-- Virtual View Section -->
        <div class="tab-section text-center">
            <h2 class="tab-title">Virtual View</h2>

            <div class="flex justify-center mb-8">
                <a href="https://youtu.be/itXM17LjFx8?si=CStNuyYFoAXLQBZD" target="_blank" rel="noopener noreferrer"
                    class="inline-block cursor-pointer hover:opacity-80 transition-opacity duration-300">
                    <div class="vintage-frame">
                        <img src="{{ asset('uploads/image.png') }}" alt="Virtual Tour Icon"
                            class="w-full h-auto object-cover vintage-image" style="max-width: 200px;">
                    </div>
                </a>
            </div>
        </div>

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