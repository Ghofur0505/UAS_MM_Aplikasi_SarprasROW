<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use App\Models\LokasiPenyimpanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LokasiPenyimpananController extends Controller
{
    public function index()
    {
        return view('halaman.lokasi-penyimpanan', [
            'gedung' => Gedung::orderBy('nama')->get(),
            'lokasi' => LokasiPenyimpanan::orderBy('kode')->get(),
        ]);
    }

    public function store(Request $request)
    {
        LokasiPenyimpanan::create($this->validasi($request));

        return back()->with('pesan', 'Lokasi ditambahkan.');
    }

    public function update(Request $request, LokasiPenyimpanan $lokasi)
    {
        $lokasi->update($this->validasi($request, $lokasi) + ['aktif' => $request->boolean('aktif')]);

        return back()->with('pesan', 'Lokasi diperbarui.');
    }

    public function destroy(LokasiPenyimpanan $lokasi)
    {
        if ($lokasi->barang()->exists()) {
            return back()->with('pesan', 'Lokasi masih dipakai barang, tidak bisa dihapus.');
        }
        $lokasi->delete();

        return back()->with('pesan', 'Lokasi dihapus.');
    }

    private function validasi(Request $request, ?LokasiPenyimpanan $lokasi = null): array
    {
        return $request->validate([
            'gedung_id' => 'required|exists:gedung,id',
            'kode' => ['required', 'string', 'max:20', Rule::unique('lokasi_penyimpanan')->ignore($lokasi)],
            'nama' => 'required|string|max:255',
            'lantai' => 'nullable|string|max:10',
            'penanggung_jawab' => 'nullable|string|max:255',
        ]);
    }
}
