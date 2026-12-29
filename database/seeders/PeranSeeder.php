<?php

namespace Database\Seeders;

use App\Models\Peran;
use App\Models\User;
use Illuminate\Database\Seeder;

class PeranSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Peran::firstOrCreate(['nama' => 'admin'], ['label' => 'Admin Sarpras']);
        $user = Peran::firstOrCreate(['nama' => 'user'], ['label' => 'Pengguna']);

        // Akun tes: kata sandi password123
        foreach ([['Agus', 'agus@unirow.ac.id', $user], ['Admin', 'admin@unirow.ac.id', $admin], ['Admin 2', 'admin2@unirow.ac.id', $admin], ['Admin 3', 'admin3@unirow.ac.id', $admin]] as [$nama, $email, $peran]) {
            $akun = User::firstOrCreate(['email' => $email], ['name' => $nama, 'password' => 'password123']);
            $akun->forceFill(['peran_id' => $peran->id, 'status' => 'aktif'])->save();
        }
    }
}
