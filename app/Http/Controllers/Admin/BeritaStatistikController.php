<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeritaStatistik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaStatistikController extends Controller
{
    public function index()
    {
        $berita = BeritaStatistik::latest()->paginate(10);
        return view('admin.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'bulan' => 'required|integer',
            'tahun' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'link_download' => 'required|url',
            'deskripsi' => 'required',
        ]);

        $imagePath = $request->file('image')->store('berita-images', 'public');

        BeritaStatistik::create([
            'judul' => $request->judul,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'image_path' => $imagePath,
            'link_download' => $request->link_download,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan');
    }

    // ========== METHOD EDIT ==========
    public function edit($id)
    {
        $berita = BeritaStatistik::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    // ========== METHOD UPDATE ==========
    public function update(Request $request, $id)
    {
        $berita = BeritaStatistik::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'link_download' => 'required|url',
            'deskripsi' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($berita->image_path) {
                Storage::disk('public')->delete($berita->image_path);
            }

            $imagePath = $request->file('image')->store('berita-images', 'public');
            $validated['image_path'] = $imagePath;
        }

        // Update data berita
        $berita->update([
            'judul' => $validated['judul'],
            'bulan' => $validated['bulan'],
            'tahun' => $validated['tahun'],
            'link_download' => $validated['link_download'],
            'deskripsi' => $validated['deskripsi'],
            'image_path' => $validated['image_path'] ?? $berita->image_path
        ]);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui!');
    }

    // ========== METHOD DESTROY (DIPERBAIKI) ==========
    public function destroy($id)
    {
        try {
            // Cari berita berdasarkan ID
            $berita = BeritaStatistik::findOrFail($id);

            // Simpan judul untuk pesan
            $judul = $berita->judul;

            // Delete image if exists
            if ($berita->image_path && Storage::disk('public')->exists($berita->image_path)) {
                Storage::disk('public')->delete($berita->image_path);
            }

            // Hapus data dari database
            $berita->delete();

            return redirect()->route('admin.berita.index')
                ->with('success', 'Berita "' . $judul . '" berhasil dihapus!');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.berita.index')
                ->with('error', 'Berita tidak ditemukan!');
        } catch (\Exception $e) {
            return redirect()->route('admin.berita.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
