<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; 
use App\Models\GuruBK; 
use App\Models\data_siswa; 
use App\Models\wali_kelas; 

class LoginController extends Controller
{
    
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // 2. Cek login Guru BK
        $guru = GuruBK::where('Username', $request->username)->first();
        if ($guru && Hash::check($request->password, $guru->Password)) {
            Auth::guard('guru')->login($guru);
            $request->session()->regenerate(); //
            return redirect()->intended('/dashboard_guru'); // Pastikan ini sesuai web.php
        }

        // 3. Cek login Siswa
        $siswa = data_siswa::where('NISN', $request->username)->first();
        
        if ($siswa && Hash::check($request->password, $siswa->Password)) {
            Auth::guard('siswa')->login($siswa);
            $request->session()->regenerate(); //
            return redirect()->intended('/dashboard_siswa');
        }

        // 4. Cek login Wali Kelas
        $wali = wali_kelas::where('Username', $request->username)->first();
        if ($wali && Hash::check($request->password, $wali->Password)) {
            Auth::guard('wali_kelas')->login($wali);
           $request->session()->regenerate(); //
            return redirect()->intended('/dashboard_wali_kelas');
        }

        // 5. Jika semua di atas tidak ada yang cocok
        return back()->with('loginError', 'Username atau Password salah!');
    }

   public function logout(Request $request)
{
    if (Auth::guard('guru')->check()) {
        Auth::guard('guru')->logout();
    } elseif (Auth::guard('siswa')->check()) {
        Auth::guard('siswa')->logout();
    } elseif (Auth::guard('wali_kelas')->check()) { // TAMBAHKAN INI
        Auth::guard('wali_kelas')->logout();
    }

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
}
    public function register()
    {
        return view('register'); 
    }

    public function registerSimpan(Request $request)
    {
        // //1. Validasi input
       // $request->validate([
         //   'nama_siswa'    => 'required|string|max:255',
           // 'nisn'          => 'required|unique:data_siswa,NISN', // NISN harus unik
           // 'kelas'         => 'required',
           // 'jenis_kelamin' => 'required',
           // 'tanggal_lahir' => 'required|date',
           // 'password'      => 'required|min:6',
       // ]);

        // 2. Simpan ke database
        $siswa = new data_siswa();
        $siswa->Nama_Siswa    = $request->nama_siswa;
        $siswa->NISN          = $request->nisn;
        $siswa->Kelas         = $request->kelas;
        $siswa->Jenis_Kelamin = $request->jenis_kelamin;
        $siswa->Tanggal_Lahir = $request->tanggal_lahir;
        // Password harus di-hash agar aman
        $siswa->Password      = Hash::make($request->password); 
        $siswa->save();

        
       // Di dalam registerSimpan, saat redirect sukses:
       return redirect()->route('login')->with('success', 'Akun berhasil dibuat!');
    }

    public function registerWaliSimpan(Request $request)
{
        // 1. TAMBAHKAN VALIDASI INI AGAR USERNAME KEMBAR DICEGAT LARAVEL
        $request->validate([
            'username' => 'required|unique:wali_kelas,Username', // Cek ke tabel wali_kelas kolom Username
            'nama_lengkap' => 'required',
            'mengampu_kelas' => 'required',
            'password' => 'required|min:5',
        ], [
            // Custom pesan error jika username sudah ada yang punya
            'username.unique' => 'Username ini sudah digunakan, silakan pilih username lain!',
            'username.required' => 'Username tidak boleh kosong!',
        ]);
    // 1. Simpan ke database menggunakan model wali_kelas
    $wali = new wali_kelas();
    $wali->Nama_Lengkap   = $request->nama_lengkap;
    $wali->Mengampu_Kelas = $request->mengampu_kelas;
    $wali->Username       = $request->username;
    $wali->Password       = Hash::make($request->password); // Wajib di-hash!
    $wali->save();

    // 2. Arahkan ke halaman login
    return redirect()->route('login')->with('success', 'Akun berhasil dibuat!');
}
}