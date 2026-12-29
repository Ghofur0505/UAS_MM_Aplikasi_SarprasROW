<?php

namespace App\Http\Controllers;

use App\Models\Peran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class DaftarController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'jenis_pengguna' => ['required', Rule::in(['mahasiswa', 'dosen', 'tendik', 'organisasi'])],
            'nomor_identitas' => ['required', 'string', 'max:50', 'unique:users,nomor_identitas'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'fakultas' => ['nullable', 'string', 'max:255'],
            'program_studi' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'confirmed' => 'Ulangi kata sandi tidak sama.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ], [
            'name' => 'Nama', 'email' => 'Email', 'jenis_pengguna' => 'Jenis pengguna',
            'nomor_identitas' => 'NIM/NIP', 'no_telepon' => 'Nomor telepon', 'password' => 'Kata sandi',
        ]);

        // Peran dan status ditentukan sistem, bukan dari isian form
        $peran = Peran::firstOrCreate(['nama' => 'user'], ['label' => 'Pengguna']);
        (new User($data))->forceFill(['peran_id' => $peran->id, 'status' => 'menunggu_verifikasi'])->save();

        return redirect('/login')->with('pesan', 'Pendaftaran terkirim. Akun bisa dipakai setelah disetujui Admin Sarpras.');
    }
}
