
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Museum Brawijaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background: linear-gradient(135deg, #663300 0%, #8B4513 100%); }
        .nav-item { transition: all 0.3s ease; }
        .nav-item:hover { background: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .nav-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid #FFD700; }
        .card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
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
                   class="nav-item active block px-4 py-3 rounded text-white font-semibold">
                    📊 Dashboard
                </a>
                <a href="{{ route('admin.kunjungan.index') }}" 
                   class="nav-item block px-4 py-3 rounded hover:bg-white hover:bg-opacity-10">
                    📋 Kelola Kunjungan
                </a>
                <a href="{{ route('admin.beranda-kelola.index') }}" 
                   class="nav-item block px-4 py-3 rounded hover:bg-white hover:bg-opacity-10">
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

            <!-- Logout Button di Sidebar -->
            <div class="absolute bottom-6 left-6 right-6">
                <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                    @csrf
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-4 rounded transition duration-300 flex items-center justify-center gap-2">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Bar -->
            <div class="bg-white shadow-md p-6 flex justify-between items-center sticky top-0 z-10">
                <h2 class="text-3xl font-bold text-gray-800">📊 Dashboard Admin</h2>
                <div class="flex items-center gap-4">
                    <span class="text-gray-600 font-semibold">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Welcome Section -->
                <div class="mb-8 bg-gradient-to-r from-amber-50 to-orange-50 border-l-4 border-amber-600 p-6 rounded">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">👋 Selamat Datang di Admin Dashboard</h3>
                    <p class="text-gray-600">Kelola semua konten dan data museum Brawijaya dari sini</p>
                </div>

                <!-- Statistics Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Kunjungan -->
                    <div class="card-hover bg-white rounded-lg shadow-md p-6 border-t-4 border-blue-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Total Kunjungan</p>
                                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalKunjungan ?? 0 }}</p>
                                <p class="text-xs text-gray-500 mt-1">Semua pemesanan</p>
                            </div>
                            <div class="text-4xl text-blue-500 opacity-20">
                                <i class="fas fa-ticket"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Kunjungan -->
                    <div class="card-hover bg-white rounded-lg shadow-md p-6 border-t-4 border-yellow-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Pending</p>
                                <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $pendingKunjungan ?? 0 }}</p>
                                <p class="text-xs text-gray-500 mt-1">Menunggu verifikasi</p>
                            </div>
                            <div class="text-4xl text-yellow-500 opacity-20">
                                <i class="fas fa-hourglass"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Verified Kunjungan -->
                    <div class="card-hover bg-white rounded-lg shadow-md p-6 border-t-4 border-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Terverifikasi</p>
                                <p class="text-3xl font-bold text-green-600 mt-2">{{ $verifiedKunjungan ?? 0 }}</p>
                                <p class="text-xs text-gray-500 mt-1">Sudah dikonfirmasi</p>
                            </div>
                            <div class="text-4xl text-green-500 opacity-20">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Rejected Kunjungan -->
                    <div class="card-hover bg-white rounded-lg shadow-md p-6 border-t-4 border-red-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-semibold">Ditolak</p>
                                <p class="text-3xl font-bold text-red-600 mt-2">{{ $rejectedKunjungan ?? 0 }}</p>
                                <p class="text-xs text-gray-500 mt-1">Tidak sesuai</p>
                            </div>
                            <div class="text-4xl text-red-500 opacity-20">
                                <i class="fas fa-times-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Beranda Contents -->
                    <div class="card-hover bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800">📝 Konten Beranda</h3>
                            <i class="fas fa-home text-3xl text-purple-500 opacity-20"></i>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-gray-600">Total Konten</p>
                            <p class="text-2xl font-bold text-purple-600">{{ $berandaContents ?? 0 }}</p>
                        </div>
                        <a href="{{ route('admin.beranda-kelola.index') }}" 
                           class="mt-4 block text-center bg-purple-500 text-white py-2 rounded hover:bg-purple-600 transition">
                            Kelola Konten →
                        </a>
                    </div>

                    <!-- Museum Contents -->
                    <div class="card-hover bg-white rounded-lg shadow-md p-6 border-l-4 border-indigo-500">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800">🏢 Konten Museum</h3>
                            <i class="fas fa-building text-3xl text-indigo-500 opacity-20"></i>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-gray-600">Total Konten</p>
                            <p class="text-2xl font-bold text-indigo-600">{{ $museumContents ?? 0 }}</p>
                        </div>
                        <a href="{{ route('admin.museum.index') }}" 
                           class="mt-4 block text-center bg-indigo-500 text-white py-2 rounded hover:bg-indigo-600 transition">
                            Kelola Konten →
                        </a>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">⚡ Aksi Cepat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('admin.kunjungan.index') }}" 
                           class="block bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 rounded hover:shadow-lg transition text-center">
                            <i class="fas fa-eye text-2xl mb-2"></i>
                            <p class="font-semibold">Lihat Semua Kunjungan</p>
                            <p class="text-sm text-blue-100">Kelola pemesanan tiket</p>
                        </a>
                        <a href="{{ route('admin.kunjungan.index', ['status' => 'pending']) }}" 
                           class="block bg-gradient-to-r from-yellow-500 to-yellow-600 text-white p-4 rounded hover:shadow-lg transition text-center">
                            <i class="fas fa-hourglass text-2xl mb-2"></i>
                            <p class="font-semibold">Kunjungan Pending</p>
                            <p class="text-sm text-yellow-100">{{ $pendingKunjungan ?? 0 }} pemesanan</p>
                        </a>
                        <a href="{{ route('beranda') }}" 
                           class="block bg-gradient-to-r from-green-500 to-green-600 text-white p-4 rounded hover:shadow-lg transition text-center">
                            <i class="fas fa-globe text-2xl mb-2"></i>
                            <p class="font-semibold">Kunjungi Website</p>
                            <p class="text-sm text-green-100">Lihat tampilan website</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>