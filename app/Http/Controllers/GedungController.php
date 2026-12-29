<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GedungController extends Controller
{
    public function store(Request $request)
    {
        Gedung::create($request->validate(['nama' => 'required|string|max:255|unique:gedung,nama']));

        return back()->with('pesan', 'Gedung ditambahkan.');
    }

    public function update(Request $request, Gedung $gedung)
    {
        $gedung->update($request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('gedung')->ignore($gedung)],
        ]));

        return back()->with('pesan', 'Gedung diperbarui.');
    }

    public function destroy(Gedung $gedung)
    {
        if ($gedung->lokasi()->exists() || $gedung->ruangan()->exists()) {
            return back()->with('pesan', 'Gedung masih dipakai, tidak bisa dihapus.');
        }
        $gedung->delete();

        return back()->with('pesan', 'Gedung dihapus.');
    }
}
