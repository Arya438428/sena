<?php

namespace App\Http\Controllers;

use App\Models\BerandaContent;
use Illuminate\Http\Request;

class BerandaAdminController extends Controller
{
    // Menampilkan daftar semua konten
    public function index()
    {
        $contents = BerandaContent::orderBy('order')->get();
        return view('admin.beranda.kelola', compact('contents'));
    }

    // Menampilkan form create
    public function create()
    {
        return view('admin.beranda.create');
    }

    // Menyimpan konten baru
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

        BerandaContent::create($validated);

        return redirect()->route('admin.beranda-kelola.index')
                       ->with('success', 'Konten berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $content = BerandaContent::findOrFail($id);
        return view('admin.beranda.edit', compact('content'));
    }

    // Menyimpan update konten
    public function update(Request $request, $id)
    {
        $content = BerandaContent::findOrFail($id);

        $validated = $request->validate([
            'section_name' => 'required|string|max:255',
            'text_content' => 'nullable|string',
            'image_path' => 'nullable|image|mimes:jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image_path')) {
            // Hapus gambar lama jika ada
            if ($content->image_path && file_exists(public_path('uploads/' . $content->image_path))) {
                unlink(public_path('uploads/' . $content->image_path));
            }

            $file = $request->file('image_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['image_path'] = $filename;
        }

        $content->update($validated);

        return redirect()->route('admin.beranda-kelola.index')
                       ->with('success', 'Konten berhasil diperbarui!');
    }

    // Menghapus konten
    public function destroy($id)
    {
        $content = BerandaContent::findOrFail($id);

        // Hapus gambar jika ada
        if ($content->image_path && file_exists(public_path('uploads/' . $content->image_path))) {
            unlink(public_path('uploads/' . $content->image_path));
        }

        $content->delete();

        return redirect()->route('admin.beranda-kelola.index')
                       ->with('success', 'Konten berhasil dihapus!');
    }
}