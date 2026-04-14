<?php

namespace App\Http\Controllers;

use App\Models\MuseumContent;
use Illuminate\Http\Request;

class MuseumAdminController extends Controller
{
    // Menampilkan daftar semua konten museum
    public function index()
    {
        $museums = MuseumContent::orderBy('order')->get();
        return view('admin.museum.index', compact('museums'));
    }

    // Menampilkan form create konten baru
    public function create()
    {
        return view('admin.museum.create');
    }

    // Menyimpan konten museum baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_name' => 'required|string|max:255',
            'text_content' => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['image_path'] = $filename;
        }

        MuseumContent::create($validated);

        return redirect()->route('admin.museum.index')
                       ->with('success', 'Konten museum berhasil ditambahkan!');
    }

    // Menampilkan form edit konten
    public function edit($id)
    {
        $museum = MuseumContent::findOrFail($id);
        return view('admin.museum.edit', compact('museum'));
    }

    // Menyimpan update konten museum
    public function update(Request $request, $id)
    {
        $museum = MuseumContent::findOrFail($id);

        $validated = $request->validate([
            'section_name' => 'required|string|max:255',
            'text_content' => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            // Hapus gambar lama jika ada
            if ($museum->image_path && file_exists(public_path('uploads/' . $museum->image_path))) {
                unlink(public_path('uploads/' . $museum->image_path));
            }

            $file = $request->file('image_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['image_path'] = $filename;
        }

        $museum->update($validated);

        return redirect()->route('admin.museum.index')
                       ->with('success', 'Konten museum berhasil diperbarui!');
    }

    // Menghapus konten museum
    public function destroy($id)
    {
        $museum = MuseumContent::findOrFail($id);

        // Hapus gambar jika ada
        if ($museum->image_path && file_exists(public_path('uploads/' . $museum->image_path))) {
            unlink(public_path('uploads/' . $museum->image_path));
        }

        $museum->delete();

        return redirect()->route('admin.museum.index')
                       ->with('success', 'Konten museum berhasil dihapus!');
    }
}