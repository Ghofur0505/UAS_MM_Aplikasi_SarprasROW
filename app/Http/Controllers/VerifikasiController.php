<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index()
    {
        $antrean = User::where('status', 'menunggu_verifikasi')->oldest()->get();

        return view('halaman.verifikasi-akun-pengguna', compact('antrean'));
    }

    public function setujui(Request $request, User $user)
    {
        return $this->putuskan($request, $user, 'aktif', null, 'disetujui');
    }

    public function tolak(Request $request, User $user)
    {
        $data = $request->validate(['alasan_penolakan' => ['required', 'string', 'max:500']]);

        return $this->putuskan($request, $user, 'ditolak', $data['alasan_penolakan'], 'ditolak');
    }

    private function putuskan(Request $request, User $user, string $status, ?string $alasan, string $kata)
    {
        abort_unless($user->status === 'menunggu_verifikasi', 409, 'Akun ini sudah diproses.');

        $user->forceFill([
            'status' => $status,
            'alasan_penolakan' => $alasan,
            'diverifikasi_oleh' => $request->user()->id,
            'diverifikasi_pada' => now(),
        ])->save();

        return redirect('/verifikasi-akun-pengguna')->with('pesan', "Akun {$user->name} {$kata}.");
    }
}
