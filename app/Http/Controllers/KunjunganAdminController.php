<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KunjunganAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::query()->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal kunjungan
        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                  ->orWhere('kode_booking', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('hp', 'like', "%$search%");
            });
        }

        $kunjungan = $query->paginate(20);

        return view('admin.kunjungan.index', compact('kunjungan'));
    }

    public function show($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        return view('admin.kunjungan.show', compact('kunjungan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,rejected'
        ]);

        $kunjungan = Kunjungan::findOrFail($id);
        $kunjungan->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status berhasil diupdate');
    }

    public function destroy($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        
        // Hapus file bukti pembayaran
        if ($kunjungan->bukti_pembayaran) {
            Storage::disk('public')->delete($kunjungan->bukti_pembayaran);
        }
        
        $kunjungan->delete();

        return redirect()->route('admin.kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus');
    }
}