
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Beranda - Museum Brawijaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background: linear-gradient(135deg, #663300 0%, #8B4513 100%); }
        .nav-item { transition: all 0.3s ease; }
        .nav-item:hover { background: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .nav-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid #FFD700; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .filter-btn.active { background-color: #8B4513; color: white; }
        .filter-btn { color: #666; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 text-white p-6 fixed h-screen overflow-y-auto">
            <div class="mb-8">
                <h1 class="text-2xl font-bold mb-2">🏛️ Admin Panel</h1>
                <p class="text-sm text-amber-100">Museum Brawijaya</p>
            </div>

            <nav class="space-y-2">
                <a href="{{ route('admin.beranda.index') }}" 
                   class="nav-item block px-4 py-3 rounded hover:bg-white hover:bg-opacity-10">
                    📊 Dashboard
                </a>
                <a href="{{ route('admin.kunjungan.index') }}" 
                   class="nav-item block px-4 py-3 rounded hover:bg-white hover:bg-opacity-10">
                    📋 Kelola Kunjungan
                </a>
                <a href="{{ route('admin.beranda-kelola.index') }}" 
                   class="nav-item active block px-4 py-3 rounded text-white font-semibold">
                    🏠 Kelola Beranda
                </a>
                <a href="{{ route('admin.museum.index') }}" 
                   class="nav-item block px-4 py-3 rounded hover:bg-white hover:bg-opacity-10">
                    🏢 Kelola Museum
                </a>
                <hr class="my-4 border-white border-opacity-30">
                <a href="{{ route('beranda') }}" 
                   class="nav-item block px-4 py-3 rounded hover:bg-white hover:bg-opacity-10">
                    🌐 Lihat Website
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Bar -->
            <div class="bg-white shadow-md p-6 flex justify-between items-center sticky top-0 z-10">
                <h2 class="text-3xl font-bold text-gray-800">📝 Kelola Konten Beranda</h2>
                <div class="flex gap-2">
                    <a href="{{ route('admin.beranda-kelola.create') }}" 
                       class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 flex items-center gap-2">
                        <i class="fas fa-plus"></i> Tambah Konten
                    </a>
                    <a href="{{ route('admin.beranda.index') }}" 
                       class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700 flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> Dashboard
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Alert Messages -->
                @if ($message = Session::get('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ $message }}</span>
                    </div>
                @endif

                @if ($message = Session::get('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $message }}</span>
                    </div>
                @endif

                <!-- Filter Tabs -->
                <div class="flex gap-4 mb-8 pb-4 border-b border-gray-300">
                    <button onclick="filterContent('all')" class="filter-btn active px-4 py-2 rounded-lg font-medium transition" data-filter="all">
                        <i class="fas fa-list"></i> Semua
                    </button>
                    <button onclick="filterContent('text')" class="filter-btn px-4 py-2 rounded-lg font-medium transition" data-filter="text">
                        <i class="fas fa-align-left"></i> Teks Saja
                    </button>
                    <button onclick="filterContent('image')" class="filter-btn px-4 py-2 rounded-lg font-medium transition" data-filter="image">
                        <i class="fas fa-image"></i> Dengan Gambar
                    </button>
                </div>

                <!-- Content Cards -->
                <div class="grid grid-cols-1 gap-6">
                    @forelse($contents as $content)
                        <div class="card-hover bg-white rounded-lg shadow-md border-l-4 border-amber-600 p-6 overflow-hidden"
                            data-type="{{ $content->image_path ? 'image' : 'text' }}">
                            <div class="flex items-start justify-between mb-6 pb-6 border-b border-gray-200">
                                <div class="flex-1">
                                    <h3 class="text-2xl font-bold text-gray-800 mb-3">{{ $content->section_name }}</h3>
                                    <div class="flex gap-3 flex-wrap">
                                        @if($content->image_path)
                                            <span class="inline-block bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">
                                                <i class="fas fa-image"></i> Dengan Gambar
                                            </span>
                                        @else
                                            <span class="inline-block bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">
                                                <i class="fas fa-align-left"></i> Teks Saja
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Content Grid -->
                            <div class="grid grid-cols-2 gap-8 mb-6">
                                <!-- Text Section -->
                                <div>
                                    <h4 class="font-bold text-gray-700 mb-3">
                                        <i class="fas fa-align-left text-amber-600"></i> Konten Teks
                                    </h4>
                                    @if($content->text_content)
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 max-h-40 overflow-y-auto">
                                            <p class="text-gray-600 text-sm whitespace-pre-wrap">
                                                {{ substr($content->text_content, 0, 300) }}{{ strlen($content->text_content) > 300 ? '...' : '' }}
                                            </p>
                                        </div>
                                    @else
                                        <div class="bg-gray-50 p-4 rounded-lg border border-dashed border-gray-300 text-center py-8">
                                            <i class="fas fa-minus-circle text-gray-300 text-2xl mb-2 block"></i>
                                            <p class="text-gray-400 text-sm italic">Tidak ada konten teks</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Image Section -->
                                <div>
                                    <h4 class="font-bold text-gray-700 mb-3">
                                        <i class="fas fa-image text-green-600"></i> Gambar
                                    </h4>
                                    @if($content->image_path)
                                        <div class="bg-gray-100 p-2 rounded-lg border border-gray-200">
                                            <img src="{{ asset('uploads/' . $content->image_path) }}"
                                                alt="{{ $content->section_name }}"
                                                class="w-full h-40 object-cover rounded-md shadow-md">
                                            <p class="text-xs text-gray-500 mt-2 px-2">
                                                <i class="fas fa-file-image"></i> {{ basename($content->image_path) }}
                                            </p>
                                        </div>
                                    @else
                                        <div class="bg-gray-50 p-4 rounded-lg border border-dashed border-gray-300 text-center py-12">
                                            <i class="fas fa-image text-gray-300 text-3xl mb-2 block"></i>
                                            <p class="text-gray-400 text-sm italic">Belum ada gambar</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Meta Info -->
                            <div class="flex items-center gap-6 text-sm text-gray-500 mb-6 pb-6 border-b border-gray-200 flex-wrap">
                                <span><i class="fas fa-calendar text-gray-400"></i> Dibuat: {{ $content->created_at->format('d/m/Y H:i') }}</span>
                                <span><i class="fas fa-clock text-gray-400"></i> Diupdate: {{ $content->updated_at->format('d/m/Y H:i') }}</span>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-3">
                                <a href="{{ route('admin.beranda-kelola.edit', $content->id) }}"
                                    class="flex-1 bg-amber-600 hover:bg-amber-700 text-white px-4 py-3 rounded transition flex items-center justify-center gap-2 font-medium">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.beranda-kelola.destroy', $content->id) }}" method="POST" class="flex-1"
                                    onsubmit="return confirm('Yakin ingin menghapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-3 rounded transition flex items-center justify-center gap-2 font-medium">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-lg shadow-md p-12 text-center">
                            <i class="fas fa-inbox text-6xl text-gray-300 mb-4 block"></i>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Konten</h3>
                            <p class="text-gray-600 mb-6">Mulai dengan membuat konten baru untuk halaman beranda</p>
                            <a href="{{ route('admin.beranda-kelola.create') }}"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded transition inline-flex items-center gap-2 font-bold">
                                <i class="fas fa-plus"></i> Buat Konten Pertama
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Footer -->
                <div class="mt-12 pt-6 border-t border-gray-300">
                    <p class="text-gray-600 text-sm">
                        <i class="fas fa-info-circle text-amber-600"></i>
                        Total Konten: <span class="font-bold">{{ $contents->count() }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterContent(type) {
            const cards = document.querySelectorAll('[data-type]');
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => {
                btn.classList.remove('active', 'bg-amber-600', 'text-white');
                if (btn.dataset.filter === type) {
                    btn.classList.add('active', 'bg-amber-600', 'text-white');
                }
            });
            cards.forEach(card => {
                if (type === 'all' || card.dataset.type === type) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>