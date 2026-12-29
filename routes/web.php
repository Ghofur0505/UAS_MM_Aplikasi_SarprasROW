<?php

use App\Http\Controllers\DaftarController;
use App\Http\Controllers\GedungController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiPenyimpananController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\VerifikasiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::view('/detail-fasilitas-publik', 'halaman.detail-fasilitas-publik');
Route::view('/faq', 'halaman.faq');
Route::view('/katalog-fasilitas-publik', 'halaman.katalog-fasilitas-publik');
Route::view('/kebijakan-privasi', 'halaman.kebijakan-privasi');
Route::view('/kontak-bantuan', 'halaman.kontak-bantuan');
Route::view('/', 'halaman.landing-page-utama');
Route::view('/layanan', 'halaman.layanan');
Route::view('/panduan-penggunaan', 'halaman.panduan-penggunaan');
Route::view('/syarat-ketentuan', 'halaman.syarat-ketentuan');
Route::view('/tentang-sistem', 'halaman.tentang-sistem');

// Login dan logout
Route::view('/login', 'halaman.login')->name('login')->middleware('guest');

Route::post('/login', function (Request $request) {
    $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

    if (Auth::attempt($data + ['status' => 'aktif'], $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended($request->user()->isAdmin() ? '/dashboard-admin' : '/dashboard-user');
    }

    // Status hanya diberitahukan kalau kata sandinya benar
    $pesan = 'Email atau kata sandi salah.';
    if (Auth::validate($data)) {
        $akun = User::where('email', $data['email'])->first();
        $pesan = match ($akun->status) {
            'menunggu_verifikasi' => 'Akun masih menunggu verifikasi Admin Sarpras.',
            'ditolak' => 'Pendaftaran ditolak: ' . $akun->alasan_penolakan,
            default => 'Akun tidak aktif. Hubungi Admin Sarpras.',
        };
    }

    return back()->withErrors(['email' => $pesan])->onlyInput('email');
})->middleware('throttle:5,1');

// Pendaftaran akun
Route::middleware('guest')->group(function () {
    Route::view('/daftar', 'halaman.daftar');
    Route::post('/daftar', [DaftarController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
});

// Semua pengguna yang login
Route::middleware('auth')->group(function () {
    Route::view('/ajukan-pengembalian', 'halaman.ajukan-pengembalian');
    Route::view('/cek-status-permohonan', 'halaman.cek-status-permohonan');
    Route::view('/dashboard-user', 'halaman.dashboard-user');
    Route::view('/detail-barang', 'halaman.detail-barang');
    Route::view('/detail-pengembalian', 'halaman.detail-pengembalian');
    Route::view('/detail-permohonan', 'halaman.detail-permohonan');
    Route::view('/detail-ruangan', 'halaman.detail-ruangan');
    Route::view('/edit-profil-saya', 'halaman.edit-profil-saya');
    Route::view('/form-laporan-kerusakan', 'halaman.form-laporan-kerusakan');
    Route::view('/form-peminjaman-barang', 'halaman.form-peminjaman-barang');
    Route::view('/form-reservasi-ruangan', 'halaman.form-reservasi-ruangan');
    Route::view('/jadwal-fasilitas', 'halaman.jadwal-fasilitas');
    Route::view('/kalender-kegiatan-peminjaman', 'halaman.kalender-kegiatan-peminjaman');
    Route::view('/kalender-reservasi-ruangan', 'halaman.kalender-reservasi-ruangan');
    Route::view('/katalog-fasilitas', 'halaman.katalog-fasilitas');
    Route::view('/konfirmasi-permohonan', 'halaman.konfirmasi-permohonan');
    Route::view('/notifikasi', 'halaman.notifikasi');
    Route::view('/peminjaman-aktif', 'halaman.peminjaman-aktif');
    Route::view('/profil-saya', 'halaman.profil-saya');
    Route::post('/profil-saya', [ProfilController::class, 'update']);
    Route::post('/profil-saya/foto', [ProfilController::class, 'foto']);
    Route::view('/riwayat-pengembalian', 'halaman.riwayat-pengembalian');
    Route::view('/riwayat-permohonan', 'halaman.riwayat-permohonan');
    Route::view('/scan-qr-code', 'halaman.scan-qr-code');
});

// Khusus admin
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::view('/aktivitas-pengguna', 'halaman.aktivitas-pengguna');
    Route::view('/barang-rusak-hilang', 'halaman.barang-rusak-hilang');
    Route::view('/biaya-pemeliharaan', 'halaman.biaya-pemeliharaan');
    Route::view('/daftar-laporan-kerusakan', 'halaman.daftar-laporan-kerusakan');
    Route::view('/daftar-pengguna', 'halaman.daftar-pengguna');
    Route::view('/dashboard-admin', 'halaman.dashboard-admin');
    Route::view('/dashboard-laporan-analitik', 'halaman.dashboard-laporan-analitik');
    Route::view('/dashboard-manajemen-pengguna', 'halaman.dashboard-manajemen-pengguna');
    Route::view('/dashboard-pemeliharaan', 'halaman.dashboard-pemeliharaan');
    Route::view('/dashboard-pengembalian', 'halaman.dashboard-pengembalian');
    Route::view('/detail-dan-form-pekerjaan-perbaikan', 'halaman.detail-dan-form-pekerjaan-perbaikan');
    Route::view('/detail-inventaris-barang', 'halaman.detail-inventaris-barang');
    Route::view('/detail-pemeriksaan-permohonan', 'halaman.detail-pemeriksaan-permohonan');
    Route::view('/detail-pengguna', 'halaman.detail-pengguna');
    Route::view('/detail-qr-code', 'halaman.detail-qr-code');
    Route::view('/detail-statistik-analitik', 'halaman.detail-statistik-analitik');
    Route::view('/detail-transaksi-inventaris', 'halaman.detail-transaksi-inventaris');
    Route::view('/form-tambah-barang', 'halaman.form-tambah-barang');
    Route::view('/form-tambah-edit-pengguna', 'halaman.form-tambah-edit-pengguna');
    Route::view('/generate-qr-code', 'halaman.generate-qr-code');
    Route::view('/inventaris-barang', 'halaman.inventaris-barang');
    Route::view('/jadwal-pemeliharaan-preventif', 'halaman.jadwal-pemeliharaan-preventif');
    Route::resource('kategori-barang', KategoriController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['kategori-barang' => 'kategori']);
    Route::patch('/kategori-barang/{kategori}/status', [KategoriController::class, 'status']);
    Route::view('/konfirmasi-pengembalian', 'halaman.konfirmasi-pengembalian');
    Route::view('/konfirmasi-penyelesaian-pengembalian', 'halaman.konfirmasi-penyelesaian-pengembalian');
    Route::view('/konfirmasi-penyelesaian-perbaikan', 'halaman.konfirmasi-penyelesaian-perbaikan');
    Route::view('/laporan-operasional', 'halaman.laporan-operasional');
    Route::resource('lokasi-penyimpanan', LokasiPenyimpananController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['lokasi-penyimpanan' => 'lokasi']);
    Route::resource('gedung', GedungController::class)->only(['store', 'update', 'destroy']);
    Route::view('/manajemen-keterlambatan-denda', 'halaman.manajemen-keterlambatan-denda');
    Route::view('/manajemen-pengembalian', 'halaman.manajemen-pengembalian');
    Route::view('/manajemen-perbaikan', 'halaman.manajemen-perbaikan');
    Route::view('/manajemen-permohonan', 'halaman.manajemen-permohonan');
    Route::view('/manajemen-qr-code', 'halaman.manajemen-qr-code');
    Route::view('/manajemen-role-hak-akses', 'halaman.manajemen-role-hak-akses');
    Route::view('/manajemen-suku-cadang', 'halaman.manajemen-suku-cadang');
    Route::view('/mutasi-lokasi-barang', 'halaman.mutasi-lokasi-barang');
    Route::view('/pemeriksaan-dan-diagnosis-kerusakan', 'halaman.pemeriksaan-dan-diagnosis-kerusakan');
    Route::view('/pemeriksaan-kondisi-barang', 'halaman.pemeriksaan-kondisi-barang');
    Route::view('/pengaturan-ketersediaan-fasilitas', 'halaman.pengaturan-ketersediaan-fasilitas');
    Route::view('/pengembalian-sebagian', 'halaman.pengembalian-sebagian');
    Route::view('/rekomendasi-penghapusan-aset', 'halaman.rekomendasi-penghapusan-aset');
    Route::view('/riwayat-keputusan-pemeriksaan', 'halaman.riwayat-keputusan-pemeriksaan');
    Route::view('/riwayat-pemeliharaan-barang', 'halaman.riwayat-pemeliharaan-barang');
    Route::view('/riwayat-transaksi-inventaris', 'halaman.riwayat-transaksi-inventaris');
    Route::view('/transaksi-barang-keluar', 'halaman.transaksi-barang-keluar');
    Route::view('/transaksi-barang-masuk', 'halaman.transaksi-barang-masuk');
    Route::get('/verifikasi-akun-pengguna', [VerifikasiController::class, 'index']);
    Route::patch('/verifikasi-akun-pengguna/{user}/setujui', [VerifikasiController::class, 'setujui']);
    Route::patch('/verifikasi-akun-pengguna/{user}/tolak', [VerifikasiController::class, 'tolak']);
});
