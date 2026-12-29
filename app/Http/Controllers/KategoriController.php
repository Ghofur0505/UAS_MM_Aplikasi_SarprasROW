<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount('barang')->orderBy('kode')->get();

        return view('halaman.kategori-barang', compact('kategori'));
    }

    public function store(Request $request)
    {
        Kategori::create($this->validasi($request));

        return back()->with('pesan', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->validasi($request, $kategori));

        return back()->with('pesan', 'Kategori berhasil diperbarui.');
    }

    public function status(Kategori $kategori)
    {
        if ($kategori->aktif && $kategori->barang()->exists()) {
            return back()->with('pesan', 'Kategori masih digunakan barang.');
        }
        $kategori->update(['aktif' => ! $kategori->aktif]);

        return back()->with('pesan', 'Status kategori diubah.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->barang()->exists()) {
            return back()->with('pesan', 'Kategori masih digunakan barang, tidak bisa dihapus.');
        }
        $kategori->delete();

        return back()->with('pesan', 'Kategori berhasil dihapus.');
    }

    private function validasi(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('kategori')->ignore($kategori)],
            'nama' => ['required', 'string', 'max:255', Rule::unique('kategori')->ignore($kategori)],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah dipakai.',
            'max' => ':attribute maksimal :max karakter.',
        ]);
    }
}
