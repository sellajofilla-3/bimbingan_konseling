<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Konseling; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KonselingController extends Controller
{
    
    // Menampilkan form curhat siswa
public function create(Request $request)
{
    $siswa = Auth::guard('siswa')->user();
    $id_siswa = $siswa->Id_Siswa; // Ambil ID untuk filter notif
    $topik_terpilih = $request->query('topik'); 
    
    $topiks = \App\Models\TopikKonseling::all(); 
    
    // --- Tambahkan 2 baris ini ---
    $notifikasi = DB::table('notifikasi')->where('Id_Siswa', $id_siswa)->orderBy('created_at', 'DESC')->get();
    $jumlah_notif = DB::table('notifikasi')->where('Id_Siswa', $id_siswa)->where('Is_Read', 0)->count();
    // -----------------------------

    // Tambahkan 'notifikasi' dan 'jumlah_notif' di dalam compact
    return view('siswa.tambah_konseling', compact('siswa', 'topik_terpilih', 'topiks', 'notifikasi', 'jumlah_notif'));
}

    // Menyimpan curhat siswa
   public function store(Request $request)
{
    // 1. Validasi data (Nama field harus sama dengan 'name' di form Langkah 1)
    $request->validate([
        'Topik_Konseling' => 'required',
        'Peristiwa'       => 'required',
    ]);

    // 2. Simpan data ke database
    // Pastikan kolom di kiri (database) dan request di kanan (form) sudah sinkron
    Konseling::create([
        'Id_Siswa'        => Auth::guard('siswa')->user()->Id_Siswa, // Ambil ID siswa yang login
        'Tanggal'         => $request->Tanggal ?? now(),
        'Topik_Konseling' => $request->Topik_Konseling, 
        'Peristiwa'       => $request->Peristiwa,
        'Status'          => 'Menunggu', // Status awal default
    ]);

    // 3. Redirect kembali dengan pesan sukses
  return redirect()->route('siswa.layanan')->with('success', 'Konseling berhasil dikirim!');
}

public function updateGuru(Request $request, $id)
{
    $konseling = Konseling::findOrFail($id);

    // Cek dulu: Kolom Penyelesaian diisi atau kosong?
    if (empty($request->Penyelesaian)) {
        $status = 'Diproses'; // Kalau kosong, statusnya masih diproses
    } else {
        $status = 'Selesai';  // Kalau ada isinya, berarti sudah selesai
    }

    // Simpan semua data ke database
    $konseling->update([
        'Respon_Guru'  => $request->Respon_Guru,
        'Penyelesaian' => $request->Penyelesaian,
        'Keterangan'   => $request->Keterangan,
        'Status'       => $status,
    ]);

    \DB::table('notifikasi')->insert([
        'Id_Siswa'   => $konseling->Id_Siswa, // ID siswa yang punya konseling ini
        'Id_Konseling' => $konseling->Id_Konseling,
        'Nama_Surat' => 'Balasan Konseling : ' . ($konseling->topik->Nama_Topik ?? 'Umum'),
        'Is_Read'    => 0, // 0 berarti belum dibaca (lonceng akan bertambah)
        'Tanggal'    => now(),
        'File_Pdf'   => '',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Kembali ke halaman sebelumnya dengan pesan sukses
    return redirect()->route('guru.konseling.index')->with('success', 'Balasan berhasil dikirim!');
}

    
   // Menampilkan daftar konseling masuk (Guru BK)
public function indexGuru()
{
    $konselings = Konseling::with('siswa') 
        ->orderBy('created_at', 'desc')
        ->get();
    
  
    return view('guru.konseling_siswa', compact('konselings'));
}

public function editGuru($id)
{
    $konseling = Konseling::with('siswa')->findOrFail($id);
    
   
    return view('guru.balas', compact('konseling'));
}

// Menampilkan riwayat konseling pribadi milik siswa
public function indexSiswa()
{
    $siswa = Auth::guard('siswa')->user();

    // 1. Ambil data riwayat konseling (untuk isi tabel)
    $riwayat = Konseling::where('Id_Siswa', $siswa->Id_Siswa)
                        ->orderBy('created_at', 'desc')
                        ->get();

    // 2. AMBIL DATA NOTIFIKASI (Tambahkan ini agar lonceng muncul)
    $notifikasi = \DB::table('notifikasi')
        ->where('Id_Siswa', $siswa->Id_Siswa)
        ->orderBy('created_at', 'DESC')
        ->get();

    // 3. HITUNG JUMLAH NOTIFIKASI (Untuk angka merah di lonceng)
    $jumlah_notif = \DB::table('notifikasi')
        ->where('Id_Siswa', $siswa->Id_Siswa)
        ->where('Is_Read', 0)
        ->count();

    // 4. Masukkan $notifikasi dan $jumlah_notif ke compact
    return view('siswa.riwayat_konseling', compact('riwayat', 'notifikasi', 'jumlah_notif'));
}


// Fungsi untuk menampilkan detail isi balasan dari Guru BK
public function showSiswa($id)
{
    // 1. Ambil ID siswa yang sedang login
    $id_siswa = Auth::guard('siswa')->user()->Id_Siswa;

    // 2. Ambil data konseling
    $konseling = Konseling::where('Id_Siswa', $id_siswa)
                          ->findOrFail($id);

    // --- 3. TAMBAHKAN KODE NOTIFIKASI DI SINI JUGA ---
    $notifikasi = DB::table('notifikasi')
                    ->where('Id_Siswa', $id_siswa)
                    ->orderBy('created_at', 'DESC')
                    ->get();

    $jumlah_notif = DB::table('notifikasi')
                    ->where('Id_Siswa', $id_siswa)
                    ->where('Is_Read', 0)
                    ->count();
    // ------------------------------------------------

    // 4. Masukkan ke compact
    return view('siswa.detail_riwayat', compact('konseling', 'notifikasi', 'jumlah_notif'));
}

public function showDetail($id) 
{
    $id_siswa = Auth::guard('siswa')->user()->Id_Siswa;
    
    $konseling = Konseling::where('Id_Siswa', $id_siswa)
                          ->findOrFail($id); 

    
    $notifikasi = DB::table('notifikasi')->where('Id_Siswa', $id_siswa)->orderBy('created_at', 'DESC')->get();
    $jumlah_notif = DB::table('notifikasi')->where('Id_Siswa', $id_siswa)->where('Is_Read', 0)->count();
    // -----------------------------

    // Lalu tambahkan 'notifikasi' dan 'jumlah_notif' di dalam compact
    return view('siswa.detail_riwayat', compact('konseling', 'notifikasi', 'jumlah_notif'));
}
}
