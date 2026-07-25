<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\data_siswa;
use App\Models\TopikKonseling; 
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Auth;

class DataKonselingController extends Controller
{
    // 1. Menampilkan Tabel Utama (Daftar Siswa)
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $search = $request->get('search'); 

        $data_siswa = data_siswa::query()
            ->when($search, function($query) use ($search) {
                return $query->where('Nama_Siswa', 'LIKE', "%{$search}%")
                             ->orWhere('NISN', 'LIKE', "%{$search}%")
                             ->orWhere('Kelas', 'LIKE', "%{$search}%");
            })
            ->paginate($perPage);

        $data_siswa->appends($request->all());

        return view('guru.data_konseling', compact('data_siswa'));
    }

    // 2. Menampilkan Form Tambah Konseling
    public function create($id)
    {
        $siswa = data_siswa::findOrFail($id);
        $topik = TopikKonseling::all(); 

        return view('guru.tambah_konseling', compact('siswa', 'topik'));
    }

    // 3. Menyimpan Data Konseling ke Database
    public function store(Request $request)
    {
        $request->validate([
            'Id_Siswa' => 'required',
            'Tanggal' => 'required|date',
            'Id_Topik_Konseling' => 'required',
            'Peristiwa' => 'required',
            'Penyelesaian' => 'required',
        ]);

        $cekTopik = DB::table('topik_konseling')
            ->where('nama_topik', $request->Id_Topik_Konseling)
            ->first();

        $idTopikFix = $cekTopik ? $cekTopik->Id_Topik_Konseling : $request->Id_Topik_Konseling;

        DB::table('data_konseling')->insert([
            'Id_Siswa'            => $request->Id_Siswa,
            'Id_Topik_Konseling'  => $idTopikFix, 
            'Tanggal'             => $request->Tanggal,
            'Peristiwa'           => $request->Peristiwa,
            'Penyelesaian'        => $request->Penyelesaian,
            'Keterangan'          => $request->Keterangan,
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);

        return redirect()->route('guru.data_konseling')
                         ->with('success', 'Konseling siswa berhasil ditambahkan');
    }

    // 4. Menampilkan Riwayat Konseling (Tombol Lihat)
    public function show($id)
{
    $siswa = data_siswa::findOrFail($id);

    // Ambil data dari model Konseling yang statusnya SUDAH SELESAI
    $riwayat = \App\Models\Konseling::with('topik')
        ->where('Id_Siswa', $id)
        ->where('Status', 'Selesai') // Kunci: Hanya yang Selesai
        ->orderBy('Tanggal', 'DESC')
        ->get();

    $list_surat = DB::table('notifikasi')
        ->where('Id_Siswa', $id)
        ->orderBy('created_at', 'DESC')
        ->get();

    return view('guru.lihat_konseling', compact('siswa', 'riwayat', 'list_surat'));
}

    // 5. FUNGSI UPLOAD SURAT 
    public function uploadSurat(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required',
            'file_surat' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('file_surat')) {
            $file = $request->file('file_surat');
            $originalName = $file->getClientOriginalName();
            $namaFile = time() . '_' . $originalName;
            
            // Simpan file fisik
            $file->move(public_path('uploads/surat_konseling'), $namaFile);

            // A. UPDATE TABEL data_konseling
            // Cari data konseling terakhir yang BENAR-BENAR milik siswa tersebut
            $konselingTerbaru = DB::table('data_konseling')
                ->where('Id_Siswa', $request->id_siswa)
                ->orderBy('Id_Data_Konseling', 'desc') // Menggunakan ID Terbesar sebagai penentu data terakhir
                ->first();

            if ($konselingTerbaru) {
                // Gunakan nama kolom File_Pdf sesuai foto database Kakak (Huruf P besar)
                $fileLama = $konselingTerbaru->File_Pdf;

                if (!empty($fileLama)) {
                    $namaFileFinal = $fileLama . ',' . $namaFile;
                } else {
                    $namaFileFinal = $namaFile;
                }

                DB::table('data_konseling')
                    ->where('Id_Data_Konseling', $konselingTerbaru->Id_Data_Konseling)
                    ->update([
                        'File_Pdf' => $namaFileFinal, 
                        'updated_at' => now()
                    ]);
            }

            // B. INSERT KE TABEL notifikasi
            DB::table('notifikasi')->insert([
                'Id_Siswa'   => $request->id_siswa,
                'Nama_Surat' => 'Surat Konseling',
                'Tanggal'    => now()->format('Y-m-d'), 
                'File_Pdf'   => $namaFile,               
                'Is_Read'    => 0, 
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Surat konseling berhasil diunggah');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah file.');
    }
}