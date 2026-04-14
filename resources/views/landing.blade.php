<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museum Brawijaya - Landing Page</title>
    <!-- Memuat Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Memuat Font Merriweather dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&display=swap" rel="stylesheet">
    <style>
        /* Mengatur font khusus untuk judul agar mirip dengan desain */
        .title-font {
            font-family: 'Merriweather', Georgia, 'Times New Roman', Times, serif;
        }

        /* Mengatur warna teks untuk judul agar sesuai dengan desain cokelat tua */
        .title-color {
            color: #5d3f3f; /* Warna cokelat tua kustom */
        }
    </style>
</head>
<body class="bg-[#FFFCD7] min-h-screen flex flex-col items-center justify-start">

    <!-- Header (Judul Halaman) -->
    <header class="w-full text-center mt-16 mb-2 px-10">
        <h1 class="text-6xl md:text-8xl font-extrabold tracking-widest title-font title-color">
            MUSEUM BRAWIJAYA
        </h1>
    </header>

    <!-- Area Konten Utama / Placeholder Gambar -->
    <main class="w-full h-[540px] bg-gray-400 shadow-xl mb-24 flex items-center justify-center mt-16">
        <p class="text-gray-600 text-xl font-medium hidden">
            Area untuk menampilkan visual utama atau carousel
        </p>
    </main>

    <!-- Tombol Aksi -->
    <div class="mb-32">
        <a href="/beranda">
            <button class="
                px-80 py-7
                bg-gray-400 
                text-xl 
                text-stone-700 
                font-serif 
                tracking-wider
                shadow-xl
                hover:bg-gray-500
                transition duration-200
            ">
                Explore
            </button>
        </a>
    </div>

    <!-- Meta dan Footer -->
    <footer class="mt-auto pb-4 text-xs text-gray-400 text-center">
        <div class="flex justify-center">
            <a href="/login">
                <button class="
                    px-6 py-2
                    bg-gray-400 
                    text-stone-700 
                    font-serif 
                    tracking-wider
                    shadow-xl 
                    hover:bg-gray-500
                    transition duration-200
                ">
                    Login Admin
                </button>
            </a>
        </div>
    </footer>

</body>
</html>