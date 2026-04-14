<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kunjungan | Museum Brawijaya</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Bree+Serif&display=swap" rel="stylesheet">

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
      height: 150%;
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
      outline-offset: -1px;
      margin-right: 0;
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
      margin-left: 0;
      border-left: 1px solid #9D8484;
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

  <main class="w-full mx-auto py-10 px-12 z-0 overflow-x-hidden">
    <!-- Judul di luar kotak -->
    <div style="text-align:center; margin:2.5rem auto;">
      <h3 class="section-title" style="margin:1.2rem 0 1.5rem; color:#6b4e3b; letter-spacing:1px; font-size:1.5rem;">
        BERIKUT PEMESANAN TIKET ONLINE
      </h3>

      <!-- Kotak instruksi -->
      <div class="title-box"
        style="display:inline-block; padding:1.2rem 1.6rem; background:#d1cfcf; border:2px solid #333033; color:#4b3b3b; text-align:left; box-shadow: inset 0 0 0 4px rgba(255,255,255,0.05);">
        <ol style="list-style:none; color:#4b3b3b; text-align:center; max-width:780px; margin:0; line-height:1.8;">
          <li>1. Masuk kedalam tab kunjungan untuk membeli tiket kunjungan ke museum</li>
          <li>2. Isi data diri sesuai kolom yang tersedia</li>
          <li>3. Scan QR untuk pembayaran tiket setelah mengisi data diri</li>
          <li>4. Bukti pembayaran akan masuk ke whatsapp</li>
        </ol>
      </div>
    </div>

    <h3 class="section-title"
      style="text-align:center; margin:2rem 0; color:#6b4e3b; letter-spacing:1px; font-size:1.5rem;">PENGISIAN DATA DIRI
    </h3>

    <div class="form-container bg-transparent" style="max-width:900px; margin:0 auto 3rem; padding:1rem 2rem;">

      @if($errors->any())
        <div
          style="background:#f8d7da; border:1px solid #f5c6cb; color:#721c24; padding:1rem; border-radius:3px; margin-bottom:1.5rem;">
          <strong>❌ Error:</strong>
          <ul style="margin:0.5rem 0 0; padding-left:1.5rem;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('kunjungan.store') }}" method="POST" enctype="multipart/form-data" id="formPesan">
        @csrf

        <label for="nama"
          style="display:block; font-size:0.95rem; margin-bottom:0.5rem; color:#4b3b3b; font-weight:500;">Nama
          Lengkap*</label>
        <input id="nama" name="nama" value="{{ old('nama') }}" type="text" required
          style="width:100%; background:#d7cfd3; border:1px solid #9d8484; padding:0.85rem 0.9rem; margin-bottom:1.1rem; border-radius:2px; color:#2b2b2b; box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);">
        @error('nama')
          <small style="color:#dc3545; display:block; margin-bottom:0.5rem;">{{ $message }}</small>
        @enderror

        <label for="hp"
          style="display:block; font-size:0.95rem; margin-bottom:0.5rem; color:#4b3b3b; font-weight:500;">Nomor
          HP/WhatsApp*</label>
        <input id="hp" name="hp" value="{{ old('hp') }}" type="tel" required placeholder="08xxxxxxxxxx"
          style="width:100%; background:#d7cfd3; border:1px solid #9d8484; padding:0.85rem 0.9rem; margin-bottom:1.1rem; border-radius:2px; color:#2b2b2b; box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);">
        @error('hp')
          <small style="color:#dc3545; display:block; margin-bottom:0.5rem;">{{ $message }}</small>
        @enderror

        <label for="email"
          style="display:block; font-size:0.95rem; margin-bottom:0.5rem; color:#4b3b3b; font-weight:500;">Email*</label>
        <input id="email" name="email" value="{{ old('email') }}" type="email" required placeholder="contoh@email.com"
          style="width:100%; background:#d7cfd3; border:1px solid #9d8484; padding:0.85rem 0.9rem; margin-bottom:1.1rem; border-radius:2px; color:#2b2b2b; box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);">
        @error('email')
          <small style="color:#dc3545; display:block; margin-bottom:0.5rem;">{{ $message }}</small>
        @enderror

        <label for="tanggal"
          style="display:block; font-size:0.95rem; margin-bottom:0.5rem; color:#4b3b3b; font-weight:500;">Tanggal
          Kunjungan*</label>
        <input id="tanggal" name="tanggal" value="{{ old('tanggal') }}" type="date" required min="{{ date('Y-m-d') }}"
          style="width:100%; background:#d7cfd3; border:1px solid #9d8484; padding:0.85rem 0.9rem; margin-bottom:1.1rem; border-radius:2px; color:#2b2b2b; box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);">
        @error('tanggal')
          <small style="color:#dc3545; display:block; margin-bottom:0.5rem;">{{ $message }}</small>
        @enderror

        <div class="price"
          style="text-align:center; margin:1.5rem 0; color:#2b2b2b; font-weight:600; letter-spacing:2px; font-size:1.2rem;">
          RP 10.000
        </div>

        <!-- QR Code QRIS -->
        <div class="qr-box"
          style="display:flex; flex-direction:column; justify-content:center; align-items:center; margin-top:1.5rem;">
          <h4 style="color:#663300; margin-bottom:1rem; font-weight:600;">Scan QR untuk Pembayaran QRIS</h4>
          <div style="padding:0.5rem; background:#fff; border:6px solid #fff; box-shadow:0 2px 6px rgba(0,0,0,0.15);">
            <img src="{{ asset('uploads/QRIS.JPEG') }}" alt="QR QRIS"
              style="width:300px; height:300px; object-fit:cover;">
          </div>
          <p style="text-align:center; margin-top:1rem; color:#4b3b3b; font-size:0.9rem; max-width:400px;">
            Scan QR di atas menggunakan aplikasi e-banking/e-wallet untuk membayar tiket.
          </p>
        </div>

        <!-- Upload Bukti Pembayaran -->
        <div style="margin-top:2rem;">
          <label for="bukti"
            style="display:block; font-size:0.95rem; margin-bottom:0.5rem; color:#4b3b3b; font-weight:600;">Upload Bukti
            Pembayaran*</label>
          <div
            style="position:relative; border:2px dashed #9d8484; padding:2rem; border-radius:3px; text-align:center; background:#fff; cursor:pointer; transition:all 0.3s;"
            id="dropZone" ondrop="handleDrop(event)" ondragover="handleDragOver(event)"
            ondragleave="handleDragLeave(event)">
            <input id="bukti" name="bukti" type="file" accept="image/png,image/jpeg,image/jpg" required
              style="display:none;" onchange="handleFileSelect(event)">
            <label for="bukti" style="cursor:pointer; display:block;">
              <p style="color:#4b3b3b; font-weight:600; margin:0;">📁 Klik atau drag file di sini</p>
              <small style="color:#666;">Format: PNG/JPG, maksimal 2MB</small>
            </label>
          </div>

          <!-- Preview gambar -->
          <div id="previewContainer" style="margin-top:1.5rem; display:none; text-align:center;">
            <p style="color:#4b3b3b; font-weight:600; margin-bottom:0.5rem;">Preview Bukti:</p>
            <img id="preview"
              style="max-width:300px; max-height:300px; border-radius:4px; border:2px solid #663300; box-shadow:0 2px 6px rgba(0,0,0,0.15);">
          </div>
          @error('bukti')
            <small style="color:#dc3545; display:block; margin-top:0.5rem;">{{ $message }}</small>
          @enderror
        </div>

        <div style="text-align:center; margin-top:2.5rem;">
          <button type="submit"
            style="background:#663300; color:#fff; padding:1rem 3rem; border:none; border-radius:3px; font-size:1.1rem; cursor:pointer; font-family:'Bree Serif',serif; box-shadow:0 3px 8px rgba(0,0,0,0.2); font-weight:600; letter-spacing:1px; transition:all 0.3s; hover:background:#4d2600;">
            Pesan Tiket
          </button>
        </div>
      </form>
    </div>

    <!-- Script Preview & Drag Drop -->
    <script>
      const dropZone = document.getElementById('dropZone');
      const buktiInput = document.getElementById('bukti');

      function handleDragOver(e) {
        e.preventDefault();
        dropZone.style.background = '#f0ede8';
        dropZone.style.borderColor = '#663300';
      }

      function handleDragLeave(e) {
        dropZone.style.background = '#fff';
        dropZone.style.borderColor = '#9d8484';
      }

      function handleDrop(e) {
        e.preventDefault();
        dropZone.style.background = '#fff';
        dropZone.style.borderColor = '#9d8484';

        const files = e.dataTransfer.files;
        if (files.length > 0) {
          buktiInput.files = files;
          handleFileSelect({ target: { files } });
        }
      }

      function handleFileSelect(e) {
        const file = e.target.files[0];
        if (file) {
          // Validasi ukuran
          if (file.size > 2048 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            buktiInput.value = '';
            document.getElementById('previewContainer').style.display = 'none';
            return;
          }

          // Validasi tipe file
          const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
          if (!allowedTypes.includes(file.type)) {
            alert('Hanya file PNG/JPG yang diperbolehkan!');
            buktiInput.value = '';
            document.getElementById('previewContainer').style.display = 'none';
            return;
          }

          // Preview
          const reader = new FileReader();
          reader.onload = function (event) {
            document.getElementById('preview').src = event.target.result;
            document.getElementById('previewContainer').style.display = 'block';
          }
          reader.readAsDataURL(file);
        }
      }

      // Prevent default drag and drop behavior on document
      document.addEventListener('dragover', (e) => e.preventDefault());
      document.addEventListener('drop', (e) => e.preventDefault());
    </script>