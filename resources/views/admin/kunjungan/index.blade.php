
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data Kunjungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen p-6">
        <div class="max-w-7xl mx-auto">
            
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex justify-between items-center flex-wrap gap-4">
                    <h1 class="text-3xl font-bold text-gray-800">📋 Data Kunjungan Museum</h1>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.beranda.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            📊 Dashboard
                        </a>
                        <a href="{{ route('beranda') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            ← Website
                        </a>
                    </div>
                </div>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- Filter & Search -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <form method="GET" action="{{ route('admin.kunjungan.index') }}" class="flex flex-wrap gap-4">
                    <input type="text" name="search" placeholder="Cari nama, kode booking, email..." 
                           value="{{ request('search') }}"
                           class="flex-1 min-w-[200px] px-4 py-2 border rounded">
                    
                    <select name="status" class="px-4 py-2 border rounded">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>

                    <input type="date" name="tanggal" value="{{ request('tanggal') }}" 
                           class="px-4 py-2 border rounded">

                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        🔍 Filter
                    </button>
                    <a href="{{ route('admin.kunjungan.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                        Reset
                    </a>
                </form>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded">
                    <p class="text-yellow-700 font-semibold">⏳ Pending</p>
                    <p class="text-2xl font-bold">{{ \App\Models\Kunjungan::where('status', 'pending')->count() }}</p>
                </div>
                <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
                    <p class="text-green-700 font-semibold">✅ Verified</p>
                    <p class="text-2xl font-bold">{{ \App\Models\Kunjungan::where('status', 'verified')->count() }}</p>
                </div>
                <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded">
                    <p class="text-red-700 font-semibold">❌ Rejected</p>
                    <p class="text-2xl font-bold">{{ \App\Models\Kunjungan::where('status', 'rejected')->count() }}</p>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode Booking</th>
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-left">Kontak</th>
                                <th class="px-4 py-3 text-left">Tgl Kunjungan</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($kunjungan as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-mono text-sm">{{ $item->kode_booking }}</td>
                                <td class="px-4 py-3">{{ $item->nama }}</td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $item->hp }}<br>
                                    <span class="text-gray-600">{{ $item->email }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    @if($item->status == 'pending')
                                        <span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded text-xs">⏳ Pending</span>
                                    @elseif($item->status == 'verified')
                                        <span class="bg-green-200 text-green-800 px-2 py-1 rounded text-xs">✅ Verified</span>
                                    @else
                                        <span class="bg-red-200 text-red-800 px-2 py-1 rounded text-xs">❌ Rejected</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('admin.kunjungan.show', $item->id) }}" 
                                       class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    Tidak ada data kunjungan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-4 py-3 bg-gray-50">
                    {{ $kunjungan->links() }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>