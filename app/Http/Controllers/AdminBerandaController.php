<?php

namespace App\Http\Controllers;

use App\Models\BerandaContent;
use App\Models\MuseumContent;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class AdminBerandaController extends Controller
{
    public function index()
    {
        $totalKunjungan = Kunjungan::count();
        $pendingKunjungan = Kunjungan::where('status', 'pending')->count();
        $verifiedKunjungan = Kunjungan::where('status', 'verified')->count();
        $rejectedKunjungan = Kunjungan::where('status', 'rejected')->count();
        
        $berandaContents = BerandaContent::count();
        $museumContents = MuseumContent::count();

        return view('admin.beranda.index', compact(
            'totalKunjungan',
            'pendingKunjungan',
            'verifiedKunjungan',
            'rejectedKunjungan',
            'berandaContents',
            'museumContents'
        ));
    }
}