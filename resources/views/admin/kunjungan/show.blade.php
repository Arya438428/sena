
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kunjungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen p-6">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-800">Detail Kunjungan</h1>
                    <a href="{{ route('admin.kunjungan.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                        ← Kembali
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- Informasi Pemesanan -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4 text-gray-800">Informasi Pemesanan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600 text-sm">Kode Booking</p>
                        <p class="font-bold text-lg">{{ $kunjungan->kode_booking }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Status</p>
                        @if($kunjungan->status == 'pending')
                            <span class="bg-yellow-200 text-yellow-800 px-3 py-1 rounded">⏳ Pending</span>
                        @elseif($kunjungan->status == 'verified')
                            <span class="bg-green-200 text-green-800 px-3 py-1 rounded">✅ Verified</span>
                        @else
                            <span class="bg-red-200 text-red-800 px-3 py-1 rounded">❌ Rejected</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Nama Lengkap</p>
                        <p class="font-semibold">{{ $kunjungan->nama }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">No. HP/WhatsApp</p>
                        <p class="font-semibold">{{ $kunjungan->hp }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Email</p>
                        <p class="font-semibold">{{ $kunjungan->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Tanggal Kunjungan</p>
                        <p class="font-semibold">{{ $kunjungan->tanggal_kunjungan->format('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Tanggal Pemesanan</p>
                        <p class="font-semibold">{{ $kunjungan->created_at->format('d F Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Harga Tiket</p>
                        <p class="font-bold text-green-600">Rp {{ number_format($kunjungan->harga, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Bukti Pembayaran -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4 text-gray-800">Bukti Pembayaran</h2>
                @if($kunjungan->bukti_pembayaran)
                    <img src="{{ asset('storage/' . $kunjungan->bukti_pembayaran) }}" 
                         alt="Bukti Pembayaran" 
                         class="max-w-md mx-auto border-2 border-gray-300 rounded">
                @else
                    <p class="text-gray-500">Tidak ada bukti pembayaran</p>
                @endif
            </div>

            <!-- Update Status -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4 text-gray-800">Update Status</h2>
                <form action="{{ route('admin.kunjungan.updateStatus', $kunjungan->id) }}" method="POST" class="flex gap-4">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="flex-1 px-4 py-2 border rounded" required>
                        <option value="pending" {{ $kunjungan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ $kunjungan->status == 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ $kunjungan->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Delete -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4 text-red-600">Danger Zone</h2>
                <form action="{{ route('admin.kunjungan.destroy', $kunjungan->id) }}" method="POST" 
                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700">
                        🗑️ Hapus Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>