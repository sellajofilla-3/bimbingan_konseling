<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DataSiswaController;
use App\Http\Controllers\DataPelanggaranController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PelanggaranSiswaController;
use App\Http\Controllers\TopikKonselingController;
use App\Http\Controllers\DataKonselingController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\KonselingController;
use App\Http\Controllers\WaliKelasController;

// Rute untuk akses utama http://127.0.0.1:8000
Route::get('/', function () {
    return redirect('/login');
});

// Rute untuk logout (Wajib POST)
Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

// --- AUTH & LOGIN ---

Route::get('/login', [LoginController::class, 'index'])->name('login'); // Wajib ada GET
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [LoginController::class, 'register'])->name('register');
Route::post('/register/simpan', [LoginController::class, 'registerSimpan'])->name('register.simpan');
// 1. Route Halaman Pilihan (Jembatan)
Route::get('/pilihan_daftar', function () {
    return view('pilihan_daftar');
});

// 2. Route Halaman Register Siswa 
Route::get('/register-siswa', function () {
    return view('register'); // Pastikan nama filenya 
});

// 3. Route Halaman Register Wali Kelas 
Route::get('/register-wali', function () {
    return view('register_wali');
}); 

Route::post('/register-wali/simpan', [LoginController::class, 'registerWaliSimpan'])->name('register.wali.simpan');


/// --- DASHBOARD & PROFILE GURU ---
Route::middleware('auth:guru')->group(function () {
    
    Route::get('/dashboard_guru', [App\Http\Controllers\DashboardGuruController::class, 'index']);

    Route::get('/profile-guru', function() {
        return view('guru.profile'); 
    });
    Route::post('/update-profile-guru', [GuruController::class, 'updateProfile']);

    // --- MANAJEMEN DATA WALI KELAS (Oleh Guru BK) ---
    // Area ini khusus Guru BK yang mengelola akun-akun Wali Kelas
    Route::get('/data_wali_kelas', [WaliKelasController::class, 'index'])->name('wali.index');
    Route::get('/edit_wali_kelas/{id}', [WaliKelasController::class, 'edit']);
    Route::post('/update_wali_kelas', [WaliKelasController::class, 'update']);
    Route::get('/hapus_wali_kelas/{id}', [WaliKelasController::class, 'destroy']);
    Route::get('/reset_password_wali_kelas/{id}', [WaliKelasController::class, 'resetPassword']);
    
    //--- REKAP DATA DAN KIRIM REKAP
    Route::get('/guru-rekap-pelanggaran', [RekapController::class, 'rekapPelanggaran'])->name('guru.rekap.pelanggaran');
    Route::get('/guru-rekap-konseling', [RekapController::class, 'rekapKonseling'])->name('guru.rekap.konseling');
    Route::get('/rekap-pelanggaran', [RekapController::class, 'rekapPelanggaran'])->name('rekap.pelanggaran');
    Route::get('/rekap-konseling', [RekapController::class, 'rekapKonseling'])->name('rekap.konseling');
    Route::get('/kirim-rekap', [App\Http\Controllers\RekapController::class, 'kirimRekapIndex'])->name('rekap.kirim.index');
    Route::get('/kirim_rekap', [RekapController::class, 'kirimRekapIndex'])->name('rekap.kirim.index');
    Route::post('/kirim_rekap/simpan', [RekapController::class, 'kirimRekapStore'])->name('rekap.kirim.store');

//DATA SISWA 
// 1. Jalur untuk menampilkan tabel (Halaman Utama)
Route::get('/data_siswa', [DataSiswaController::class, 'index'])->name('siswa.index');
// 3. Jalur untuk PROSES KIRIM DATA (Kabel dari tombol Simpan ke Database)
Route::post('/simpan_siswa', [DataSiswaController::class, 'store'])->name('siswa.store');
// Route untuk Hapus
Route::get('/hapus_siswa/{Id}', [DataSiswaController::class, 'hapus']);
// Route untuk Edit
Route::get('/edit_siswa/{Id}', [DataSiswaController::class, 'edit']);
Route::post('/update_siswa', [DataSiswaController::class, 'update']);
Route::get('/reset_password_siswa/{id}', [SiswaController::class, 'resetPassword']);

    // --- DATA PELANGGARAN (Master Data) ---
// Untuk menampilkan halaman tabel data pelanggaran
Route::get('/data_pelanggaran', [DataPelanggaranController::class, 'index']);
// Untuk menampilkan halaman form tambah data
Route::get('/tambah_pelanggaran', [DataPelanggaranController::class, 'create']);
// Untuk memproses penyimpanan data dari form ke database
Route::post('/simpan_pelanggaran', [DataPelanggaranController::class, 'store']);
// Route untuk Hapus
Route::get('/hapus_pelanggaran/{Id}', [DataPelanggaranController::class, 'hapus']);
// Route untuk Edit
Route::get('/edit_pelanggaran/{Id}', [DataPelanggaranController::class, 'edit']);
Route::post('/update_pelanggaran/{Id}', [DataPelanggaranController::class, 'update']);

// --- PELANGGARAN SISWA (Input & Riwayat) ---
Route::get('/pelanggaran_siswa', [PelanggaranSiswaController::class, 'index'])->name('pelanggaran_siswa.index');
// Route untuk buka form input (+ Pelanggaran)
Route::get('/input_pelanggaran/{id}', [PelanggaranSiswaController::class, 'create'])->name('input_pelanggaran');
// Route untuk simpan hasil input ke database
Route::post('/simpan_pelanggaran_siswa', [PelanggaranSiswaController::class, 'store'])->name('pelanggaran_siswa.store');
// --- INI YANG SAYA TAMBAHKAN: Route untuk Lihat Riwayat ---
Route::get('/riwayat_pelanggaran/{id}', [PelanggaranSiswaController::class, 'riwayat'])->name('riwayat_pelanggaran');
// --- TAMBAHKAN INI (Wajib untuk fitur Dropdown Otomatis & Poin Otomatis) ---
Route::get('/get-pelanggaran/{jenis}', [PelanggaranSiswaController::class, 'getPelanggaran']);
Route::get('/get-poin/{id}', [PelanggaranSiswaController::class, 'getPoin']);
// --- TAMBAHAN BARU: Route untuk Upload Surat Sanksi ---
Route::post('/upload-surat', [PelanggaranSiswaController::class, 'uploadSurat'])->name('upload.surat');
// Tambahkan ini agar sistem tahu ke mana harus mencari data
Route::get('/cetak-perjanjian/{id}', [PelanggaranSiswaController::class, 'cetakPerjanjian'])->name('cetak.perjanjian');

// --- LAYANAN KONSELING (GURU BK) ---
// 1. Topik Konseling
Route::get('/guru/topik-konseling', [TopikKonselingController::class, 'index'])->name('topik.index');
Route::post('/simpan-topik', [TopikKonselingController::class, 'store'])->name('topik.store');
// 2. Halaman Utama Data Konseling (Tabel yang ada tombol + dan Lihat)
Route::get('/data_konseling', [DataKonselingController::class, 'index'])->name('guru.data_konseling');
// Route Post untuk proses upload
Route::post('/upload-surat-konseling', [DataKonselingController::class, 'uploadSurat'])->name('upload.surat.konseling');
// 3. PROSES TAMBAH KONSELING (Tombol + Konseling)
// Menampilkan form input
Route::get('/konseling/create/{id}', [DataKonselingController::class, 'create'])->name('konseling.create');
// Menyimpan data konseling ke database
Route::post('/konseling/store', [DataKonselingController::class, 'store'])->name('konseling.store');
// 4. RIWAYAT KONSELING (Tombol Lihat)
Route::get('/konseling/show/{id}', [DataKonselingController::class, 'show'])->name('konseling.show');
// 5. Arsip & Notifikasi
Route::post('/notifikasi/store', [DataKonselingController::class, 'storeNotifikasi'])->name('notifikasi.store');

// Route untuk Guru BK melihat daftar curhatan masuk
Route::get('/guru/konseling', [KonselingController::class, 'indexGuru'])->name('guru.konseling.index');

// Route untuk Guru BK membuka halaman balas (form balas)
Route::get('/guru/konseling_siswa/{id}/balas', [KonselingController::class, 'editGuru'])->name('guru.konseling.balas');

// Route untuk proses menyimpan balasan (update database)
Route::put('/guru/konseling_siswa/{id}/update', [KonselingController::class, 'updateGuru'])->name('guru.konseling.update');

});

// --- KHUSUS WALI KELAS (Guard: wali_kelas) ---
Route::middleware('auth:wali_kelas')->group(function () {
    
    // Rute Dashboard Wali
    Route::get('/dashboard_wali_kelas', function () {
        return view('wali kelas.dashboard_wali_kelas'); 
    })->name('dashboard.wali');

    // Rute Profile Wali (Hanya bisa diakses Wali Kelas yang sudah login)
    Route::get('/profile-wali-kelas', [WaliKelasController::class, 'showProfile']);
    Route::post('/update-profile-wali', [WaliKelasController::class, 'updateProfile']);
    Route::post('/update-password-wali', [WaliKelasController::class, 'updatePassword']);
    // Ganti WaliKelasController jadi RekapController
Route::get('/wali-kelas/rekap-masuk', [RekapController::class, 'rekapMasuk'])->name('wali kelas.rekap_masuk');
Route::get('/rekap_mandiri', [App\Http\Controllers\WaliKelasController::class, 'rekapMandiri'])->name('rekap.mandiri');
// Tambahkan rute ini:
   Route::get('/wali-kelas/rekap-masuk', [WaliKelasController::class, 'rekapPelanggaran'])->name('rekap.wali.pelanggaran');
   Route::get('/wali-kelas/rekap-konseling', [WaliKelasController::class, 'rekapKonseling'])->name('rekap.wali.konseling');
});

// --- DASHBOARD SISWA ---
Route::middleware('auth:siswa')->group(function () {
    
    // 1. Route untuk Halaman Utama (Profil Siswa)
    // GANTI ke underscore (_) agar sama dengan LoginController
    Route::get('/dashboard_siswa', [SiswaController::class, 'index'])
        ->name('siswa.dashboard');

    // 2. Route untuk Halaman Layanan Konseling
    Route::get('/layanan_konseling', [SiswaController::class, 'layanan'])
        ->name('siswa.layanan');
    Route::get('/profile-siswa', [SiswaController::class, 'editProfile'])->name('siswa.profile.edit');
    Route::post('/profile-siswa/update', [SiswaController::class, 'updateProfile'])->name('siswa.profile.update');
    Route::post('/update-password-siswa', [SiswaController::class, 'updatePassword'])->name('siswa.update_password');
    // Di dalam group middleware auth:siswa
    Route::get('/riwayat_pelanggaran_saya', [PelanggaranSiswaController::class, 'riwayatSiswa'])->name('siswa.riwayat');

    Route::get('/riwayat-konseling', [KonselingController::class, 'indexSiswa'])->name('siswa.riwayat_konseling');
    Route::get('/riwayat-konseling/detail/{id}', [KonselingController::class, 'showSiswa'])->name('siswa.riwayat_detail');
    Route::get('/siswa/tambah_konseling', [KonselingController::class, 'create'])->name('siswa.tambah_konseling');
    Route::post('/siswa/simpan-konseling', [KonselingController::class, 'store'])->name('siswa.konseling.store');

    Route::post('/siswa/notifikasi/read/{id}', function($id) {
    DB::table('notifikasi')->where('Id_Notifikasi', $id)->update(['Is_Read' => 1]);
    return response()->json(['success' => true]);

});
// Pastikan namanya 'showDetail' (D besar, tanpa garis bawah)
Route::get('/siswa/konseling/detail/{id}', [KonselingController::class, 'showDetail'])->name('siswa.show_detail');

});



















