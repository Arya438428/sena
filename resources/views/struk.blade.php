
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pemesanan - Museum Brawijaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bree+Serif&display=swap" rel="stylesheet">
    <!-- Tambahkan html2pdf library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body { font-family: 'Bree Serif', serif; background-color: #FFFCD7; }
        .struk-container { max-width: 600px; margin: 2rem auto; background: white; border: 2px solid #663300; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .struk-header { background: #663300; color: white; padding: 1.5rem; text-align: center; }
        .struk-body { padding: 2rem; }
        .info-row { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px dashed #ccc; }
        .info-label { font-weight: 600; color: #663300; }
        .status-badge { display: inline-block; padding: 0.25rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
        .status-pending { background: #ffc107; color: #856404; }
        .status-verified { background: #28a745; color: white; }
        .status-rejected { background: #dc3545; color: white; }
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
        .btn-download {
            background: #663300;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Bree Serif', serif;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        .btn-download:hover {
            background: #4a2300;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .btn-download:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <!-- Header Struk -->
        <div class="struk-header">
            <h1 style="font-size: 1.8rem; margin: 0;">MUSEUM BRAWIJAYA</h1>
            <p style="margin: 0.5rem 0 0; font-size: 0.9rem;">Bukti Pemesanan Tiket</p>
        </div>

        <!-- Body Struk -->
        <div class="struk-body" id="struk-content">
            <!-- Kode Booking -->
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <div style="background: #f8f9fa; padding: 1rem; border: 2px dashed #663300; border-radius: 5px;">
                    <p style="margin: 0; color: #666; font-size: 0.85rem;">Kode Booking</p>
                    <h2 style="margin: 0.5rem 0 0; color: #663300; font-size: 1.8rem; letter-spacing: 2px;">{{ $kunjungan->kode_booking }}</h2>
                </div>
            </div>

            <!-- Informasi Pengunjung -->
            <div class="info-row">
                <span class="info-label">Nama Lengkap</span>
                <span>{{ $kunjungan->nama }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">No. HP/WhatsApp</span>
                <span>{{ $kunjungan->hp }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span>{{ $kunjungan->email }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Kunjungan</span>
                <span>{{ $kunjungan->tanggal_kunjungan->format('d F Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Pemesanan</span>
                <span>{{ $kunjungan->created_at->format('d F Y, H:i') }} WIB</span>
            </div>
            <div class="info-row" style="border-bottom: 2px solid #663300;">
                <span class="info-label">Harga Tiket</span>
                <span style="font-weight: 700; color: #663300;">Rp {{ number_format($kunjungan->harga, 0, ',', '.') }}</span>
            </div>

            <!-- Status -->
            <div style="margin-top: 1.5rem; text-align: center;">
                <p style="margin: 0 0 0.5rem; color: #666; font-size: 0.9rem;">Status Verifikasi</p>
                <span class="status-badge status-{{ $kunjungan->status }}">
                    @if($kunjungan->status == 'pending')
                        ⏳ Menunggu Verifikasi
                    @elseif($kunjungan->status == 'verified')
                        ✅ Terverifikasi
                    @else
                        ❌ Ditolak
                    @endif
                </span>
            </div>

            <!-- Catatan -->
            <div style="margin-top: 1.5rem; padding: 1rem; background: #fff8dc; border-left: 4px solid #663300;">
                <p style="margin: 0; font-size: 0.85rem; color: #333;">
                    <strong>📌 Catatan Penting:</strong><br>
                    • Simpan struk ini sebagai bukti pemesanan (Download Atau Screenshot)<br>
                    • Tunjukkan kode booking saat datang ke museum<br>
                    • Bukti pembayaran akan diverifikasi dalam 1x24 jam<br>
                    • Untuk pertanyaan hubungi WhatsApp: 0812-2345-6789
                </p>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="no-print" style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; padding: 0 2rem 2rem;">
            <button onclick="downloadPDF()" class="btn-download">
                📥 Download Struk PDF
            </button>
            <a href="{{ route('beranda') }}" style="background: #6c757d; color: white; padding: 0.75rem 2rem; border-radius: 5px; text-decoration: none; font-weight: 600; display: inline-block; transition: all 0.3s ease;" onmouseover="this.style.background='#5a6268'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#6c757d'; this.style.transform='translateY(0)'">
                🏠 Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        function downloadPDF() {
            // Ambil elemen yang akan di-download
            const element = document.getElementById('struk-content');
            
            // Konfigurasi html2pdf
            const options = {
                margin: 10,
                filename: 'Struk_{{ $kunjungan->kode_booking }}_Museum_Brawijaya.pdf',
                image: { 
                    type: 'jpeg', 
                    quality: 0.98 
                },
                html2canvas: { 
                    scale: 2,
                    useCORS: true
                },
                jsPDF: { 
                    orientation: 'portrait', 
                    unit: 'mm', 
                    format: 'a4',
                    compress: true
                }
            };

            // Generate dan download PDF
            html2pdf()
                .set(options)
                .from(element)
                .save()
                .catch(error => {
                    console.error('Error downloading PDF:', error);
                    alert('Terjadi kesalahan saat download. Silakan coba lagi.');
                });
        }

        // Optional: Trigger download dengan shortcut keyboard (Ctrl+D)
        document.addEventListener('keydown', function(event) {
            if (event.ctrlKey && event.key === 'd') {
                event.preventDefault();
                downloadPDF();
            }
        });
    </script>
    
</body>
</html>