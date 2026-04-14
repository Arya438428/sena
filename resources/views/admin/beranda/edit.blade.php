
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Konten - Museum Brawijaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background: linear-gradient(135deg, #663300 0%, #8B4513 100%); }
        .nav-item { transition: all 0.3s ease; }
        .nav-item:hover { background: rgba(255,255,255,0.1); padding-left: 1.5rem; }
        .nav-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid #FFD700; }
        .input-focus { transition: all 0.3s ease; }
        .input-focus:focus { border-color: #8B4513; box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1); }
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
                <h2 class="text-3xl font-bold text-gray-800">✏️ Edit Konten</h2>
                <div class="flex gap-2">
                    <a href="{{ route('admin.beranda-kelola.index') }}" 
                       class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700 flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6">
                        <div class="flex gap-3 mb-3">
                            <i class="fas fa-exclamation-circle text-xl flex-shrink-0"></i>
                            <div>
                                <h3 class="font-bold">Validasi Gagal</h3>
                                <ul class="mt-2 space-y-1 text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Info -->
                <div class="bg-amber-50 border-l-4 border-amber-600 p-6 rounded-lg mb-8">
                    <p class="text-amber-800"><strong>Section:</strong> {{ $content->section_name }}</p>
                </div>

                <!-- Form -->
                <form action="{{ route('admin.beranda-kelola.update', $content->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nama Section -->
                    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <i class="fas fa-heading text-amber-600"></i> Nama Section
                        </h2>
                        <div>
                            <label class="block text-gray-800 font-bold mb-3">
                                <i class="fas fa-tag text-amber-600 mr-2"></i> Nama <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="section_name" value="{{ old('section_name', $content->section_name) }}" 
                                   class="input-focus w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none" required>
                            @error('section_name')
                                <p class="text-red-500 text-sm mt-2"><i class="fas fa-times-circle"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Konten Teks -->
                    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <i class="fas fa-align-left text-amber-600"></i> Konten Teks
                        </h2>
                        <textarea name="text_content" rows="10" 
                                  class="input-focus w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none font-mono text-sm">{{ old('text_content', $content->text_content) }}</textarea>
                        @error('text_content')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-times-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gambar -->
                    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <i class="fas fa-image text-green-600"></i> Kelola Gambar
                        </h2>

                        @if($content->image_path)
                            <div class="mb-8 p-6 bg-green-50 border-2 border-green-200 rounded-lg">
                                <p class="text-green-800 font-bold mb-4 flex items-center gap-2">
                                    <i class="fas fa-check-circle"></i> Gambar Saat Ini:
                                </p>
                                <img src="{{ asset('uploads/' . $content->image_path) }}" 
                                     alt="{{ $content->section_name }}" 
                                     class="max-w-sm rounded-lg shadow-md border-2 border-green-300">
                                <p class="text-green-700 text-sm mt-3">
                                    <i class="fas fa-file-image"></i> {{ basename($content->image_path) }}
                                </p>
                            </div>
                        @endif

                        <div class="border-2 border-dashed border-amber-300 rounded-lg p-8 text-center hover:border-amber-500 bg-amber-50 transition cursor-pointer" id="uploadArea">
                            <i class="fas fa-cloud-upload-alt text-5xl text-amber-400 mb-3 block"></i>
                            <p class="text-gray-700 font-bold mb-1">Seret gambar ke sini atau klik untuk memilih</p>
                            <p class="text-gray-500 text-sm">Format: JPG, PNG, GIF (Maksimal 2MB)</p>
                            <input type="file" name="image_path" class="hidden" id="fileInput" accept="image/*">
                        </div>

                        <div id="imagePreview" class="mt-6 hidden">
                            <img id="previewImg" src="" alt="Preview" class="max-w-full rounded-lg shadow-lg border-2 border-green-300">
                            <button type="button" onclick="removeImage()" class="mt-4 inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                                <i class="fas fa-trash"></i> Batalkan
                            </button>
                        </div>

                        @error('image_path')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-times-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4 mb-8">
                        <button type="submit" 
                                class="flex-1 bg-amber-600 hover:bg-amber-700 text-white px-6 py-4 rounded-lg transition font-bold flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.beranda-kelola.index') }}" 
                           class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-6 py-4 rounded-lg transition font-bold flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const imagePreview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');

        uploadArea.addEventListener('click', () => fileInput.click());
        uploadArea.addEventListener('dragover', (e) => { e.preventDefault(); uploadArea.classList.add('border-amber-500', 'bg-amber-100'); });
        uploadArea.addEventListener('dragleave', () => { uploadArea.classList.remove('border-amber-500', 'bg-amber-100'); });
        uploadArea.addEventListener('drop', (e) => { e.preventDefault(); uploadArea.classList.remove('border-amber-500', 'bg-amber-100'); const files = e.dataTransfer.files; if (files.length) { fileInput.files = files; showPreview(); } });
        fileInput.addEventListener('change', showPreview);

        function showPreview() {
            const file = fileInput.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => { previewImg.src = e.target.result; imagePreview.classList.remove('hidden'); uploadArea.classList.add('hidden'); };
                reader.readAsDataURL(file);
            }
        }

        function removeImage() {
            fileInput.value = '';
            imagePreview.classList.add('hidden');
            uploadArea.classList.remove('hidden');
        }
    </script>
</body>
</html>