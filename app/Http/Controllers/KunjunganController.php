<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KunjunganController extends Controller
{
    public function index()
    {
        return view('kunjungan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'hp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'tanggal' => 'required|date|after_or_equal:today',
            'bukti' => 'required|image|mimes:jpeg,jpg,png|max:2048'
        ], [
            'nama.required' => 'Nama lengkap wajib diisi',
            'hp.required' => 'Nomor HP wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'tanggal.required' => 'Tanggal kunjungan wajib diisi',
            'tanggal.after_or_equal' => 'Tanggal kunjungan tidak boleh kurang dari hari ini',
            'bukti.required' => 'Bukti pembayaran wajib diupload',
            'bukti.image' => 'File harus berupa gambar',
            'bukti.mimes' => 'Format gambar harus JPG, JPEG, atau PNG',
            'bukti.max' => 'Ukuran file maksimal 2MB'
        ]);

        // Generate kode booking
        $kodeBooking = Kunjungan::generateKodeBooking();

        // Upload bukti pembayaran
        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $fileName = $kodeBooking . '_' . time() . '.' . $file->getClientOriginalExtension();
            $buktiPath = $file->storeAs('bukti_pembayaran', $fileName, 'public');
        }

        // Simpan data
        $kunjungan = Kunjungan::create([
            'kode_booking' => $kodeBooking,
            'nama' => $validated['nama'],
            'hp' => $validated['hp'],
            'email' => $validated['email'],
            'tanggal_kunjungan' => $validated['tanggal'],
            'harga' => 10000,
            'bukti_pembayaran' => $buktiPath,
            'status' => 'pending'
        ]);

        return redirect()->route('kunjungan.struk', $kunjungan->id);
    }

    public function struk($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        return view('struk', compact('kunjungan'));
    }
}