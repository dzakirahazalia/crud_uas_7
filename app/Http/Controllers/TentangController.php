<?php

namespace App\Http\Controllers;

use App\Models\Tentang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TentangController extends Controller
{
    // Menampilkan halaman Tentang pada website publik
    public function show()
    {
        $tentang = Tentang::first();

        return view('about', compact('tentang'));
    }

    // Menampilkan halaman edit tentang
    public function edit()
    {
        $tentang = Tentang::first();

        if (!$tentang) {
            $tentang = Tentang::create([
                'subjudul' => 'MENGENAL WARISAN KULINER',
                'judul' => 'Cerita di Balik Kelezatan Kuliner Sunda',
                'deskripsi' => 'Rasa Sunda merupakan platform informasi yang memperkenalkan kekayaan kuliner tradisional Jawa Barat.',
            ]);
        }

        return view('admin.tentang.edit', compact('tentang'));
    }

    // Memperbarui informasi halaman tentang
    public function update(Request $request)
    {
        $tentang = Tentang::first();

        if (!$tentang) {
            $tentang = new Tentang();
        }

        $validated = $request->validate([
            'subjudul' => 'nullable|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {

            if ($tentang->gambar) {
                Storage::disk('public')->delete($tentang->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('tentang', 'public');
        }

        $tentang->fill($validated);
        $tentang->save();

        return redirect()
            ->route('tentang.edit')
            ->with('success', 'Informasi halaman Tentang berhasil diperbarui!');
    }
}