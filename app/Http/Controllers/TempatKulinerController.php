<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class TempatKulinerController extends Controller
{
    // ==========================================
    // HALAMAN PUBLIK
    // ==========================================

    public function publicIndex()
    {
        // Menampilkan 4 data kuliner per halaman
        $tempatKuliner = TempatKuliner::latest()->paginate(4);

        return view('kuliner', compact('tempatKuliner'));
    }

    public function detail($id)
    {
        $tempatKuliner = TempatKuliner::findOrFail($id);

        return view('detail', compact('tempatKuliner'));
    }

    // ==========================================
    // HALAMAN ADMIN - CRUD
    // ==========================================

    // Menampilkan daftar tempat kuliner
    public function index()
    {
        $tempatKuliner = TempatKuliner::latest()->get();

        return view(
            'admin.tempat-kuliner.index',
            compact('tempatKuliner')
        );
    }

    // Form tambah kuliner
    public function create()
    {
        return view('admin.tempat-kuliner.create');
    }

    // Menyimpan data kuliner
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_tempat' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'jenis_makanan' => 'required|string|max:255',
            'jam_operasional' => 'required|string|max:255',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('tempat-kuliner', 'public');

        TempatKuliner::create($validated);

        return redirect()
            ->route('tempat-kuliner.index')
            ->with('success', 'Data kuliner berhasil ditambahkan!');
    }

    // Menampilkan detail kuliner
    public function show($id)
    {
        $tempatKuliner = TempatKuliner::findOrFail($id);

        return view(
            'admin.tempat-kuliner.show',
            compact('tempatKuliner')
        );
    }

    // Form edit kuliner
    public function edit($id)
    {
        $tempatKuliner = TempatKuliner::findOrFail($id);

        return view(
            'admin.tempat-kuliner.edit',
            compact('tempatKuliner')
        );
    }

    // Memperbarui data kuliner
    public function update(Request $request, $id)
    {
        $tempatKuliner = TempatKuliner::findOrFail($id);

        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_tempat' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'jenis_makanan' => 'required|string|max:255',
            'jam_operasional' => 'required|string|max:255',
        ]);

        if ($request->hasFile('gambar')) {

            if ($tempatKuliner->gambar) {
                Storage::disk('public')->delete(
                    $tempatKuliner->gambar
                );
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('tempat-kuliner', 'public');
        }

        $tempatKuliner->update($validated);

        return redirect()
            ->route('tempat-kuliner.index')
            ->with('success', 'Data kuliner berhasil diperbarui!');
    }

    // Menghapus data kuliner
    public function destroy($id)
    {
        $tempatKuliner = TempatKuliner::findOrFail($id);

        if ($tempatKuliner->gambar) {
            Storage::disk('public')->delete(
                $tempatKuliner->gambar
            );
        }

        $tempatKuliner->delete();

        return redirect()
            ->route('tempat-kuliner.index')
            ->with('success', 'Data kuliner berhasil dihapus!');
    }

    // ==========================================
    // CETAK DAN UNDUH PDF
    // ==========================================

    public function pdf()
    {
        $tempatKuliner = TempatKuliner::orderBy('id_tempat', 'asc')
            ->get();

        $pdf = Pdf::loadView(
            'admin.tempat-kuliner.pdf',
            compact('tempatKuliner')
        );

        $pdf->setPaper('A4', 'landscape');

        // Menampilkan PDF di browser terlebih dahulu
        return $pdf->stream('Laporan-Data-Tempat-Kuliner.pdf');
    }
}