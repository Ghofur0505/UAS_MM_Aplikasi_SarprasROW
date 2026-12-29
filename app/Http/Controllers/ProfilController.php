<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);
        $this->simpan($request, $data);

        return redirect('/profil-saya')->with('pesan', 'Profil berhasil disimpan.');
    }

    public function foto(Request $request)
    {
        $data = $request->validate(['foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048']]);
        $this->simpan($request, $data);

        return back()->with('pesan', 'Foto profil berhasil diperbarui.');
    }

    private function simpan(Request $request, array $data): void
    {
        $user = $request->user();
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete('profil/' . $user->foto);
            }
            $data['foto'] = basename($request->file('foto')->store('profil', 'public'));
        }
        $user->update($data);
    }
}
