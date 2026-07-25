<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Auth;

class RekapController extends Controller
{
    public function rekapPelanggaran(Request $request)
    {
        // 1. Ambil semua tanggal unik untuk daftar pilihan
        $semuaTanggal = DB::table('pelanggaran_siswa')
                        ->select('Tanggal')
                        ->distinct()
                        ->orderBy('Tanggal', 'desc')
                        ->get();

        $daftarPeriode = [];

        // 2. Olah tanggal jadi label Ganjil/Genap
        foreach ($semuaTanggal as $item) {
            $tgl = strtotime($item->Tanggal);
            $tahun = date('Y', $tgl);
            $bulan = date('m', $tgl);

            if ($bulan >= 7) {
                $label = $tahun . "/" . ($tahun + 1) . " Ganjil";
                $value = $tahun . "/" . ($tahun + 1) . "-Ganjil";
            } else {
                $label = ($tahun - 1) . "/" . $tahun . " Genap";
                $value = ($tahun - 1) . "/" . $tahun . "-Genap";
            }
            $daftarPeriode[$value] = $label;
        }

        // --- AMBIL DAFTAR KELAS ---
        $daftarKelas = DB::table('data_siswa')
                        ->select('Kelas')
                        ->distinct()
                        ->whereNotNull('Kelas')
                        ->orderBy('Kelas', 'asc')
                        ->get();

        // 3. Siapkan Query (Variabelnya kita kasih nama $query biar nyambung ke bawah)
        $query = DB::table('pelanggaran_siswa')
                    ->join('data_siswa', 'pelanggaran_siswa.Id_Siswa', '=', 'data_siswa.Id_Siswa')
                    ->join('data_pelanggaran', 'pelanggaran_siswa.Id_Data_Pelanggaran', '=', 'data_pelanggaran.Id_Data_Pelanggaran')
                    ->select(
                        'pelanggaran_siswa.*', 
                        'data_siswa.Nama_Siswa', 
                        'data_siswa.Kelas', 
                        'data_siswa.NISN',
                        'data_siswa.Jenis_Kelamin',
                        'data_pelanggaran.Jenis_Pelanggaran', 
                        'data_pelanggaran.Pelanggaran',
                        'data_pelanggaran.Poin'
                    );

                    // ================= LOGIKA FILTER PERIODE TAHUN AJARAN =================
        if ($request->has('periode') && $request->periode != '') {
            $pecahPeriode = explode('-', $request->periode);
            $tahunAjaran  = $pecahPeriode[0]; // Isinya "2025/2026"
            $semester     = $pecahPeriode[1]; // Isinya "Genap" atau "Ganjil"

            $tahunPecah = explode('/', $tahunAjaran);
            $tahunAwal  = $tahunPecah[0]; // 2025
            $tahunAkhir = $tahunPecah[1]; // 2026

            if ($semester == 'Ganjil') {
                // Ganjil: Juli s.d Desember di tahun awal ajaran
                $query->whereYear('pelanggaran_siswa.Tanggal', $tahunAwal)
                      ->whereBetween(DB::raw('MONTH(pelanggaran_siswa.Tanggal)'), [7, 12]);
            } else {
                // Genap: Januari s.d Juni di tahun akhir ajaran
                $query->whereYear('pelanggaran_siswa.Tanggal', $tahunAkhir)
                      ->whereBetween(DB::raw('MONTH(pelanggaran_siswa.Tanggal)'), [1, 6]);
            }
        }

                    // --- TAMBAHAN FILTER KATEGORI (Akademik, Sosial, Non-Akademik) ---
if ($request->has('kategori') && $request->kategori != '') {
    $query->where('data_pelanggaran.Jenis_Pelanggaran', $request->kategori);
}

        // LOGIKA FILTER KELAS (Sekarang variabel $query sudah ada)
        if ($request->has('kelas') && $request->kelas != '') {
            $query->where('data_siswa.Kelas', $request->kelas);
        }

        // Ambil data hasil akhir
        $dataPelanggaran = $query->orderBy('pelanggaran_siswa.Tanggal', 'asc')->get();
        
        // Jika bukan Wali Kelas (Guru BK), buka folder guru
        return view('guru.rekap.pelanggaran', compact('daftarPeriode', 'dataPelanggaran', 'daftarKelas'));
    }

    public function rekapKonseling(Request $request)
    {
        // 1. Ambil semua tanggal unik dari data_konseling
        $semuaTanggal = DB::table('konseling') 
                        ->select('Tanggal')
                        ->distinct()
                        ->orderBy('Tanggal', 'desc')
                        ->get();

        $daftarPeriode = [];

        foreach ($semuaTanggal as $item) {
            $tgl = strtotime($item->Tanggal);
            $tahun = date('Y', $tgl);
            $bulan = date('m', $tgl);

            if ($bulan >= 7) {
                $label = $tahun . "/" . ($tahun + 1) . " Ganjil";
                $value = $tahun . "/" . ($tahun + 1) . "-Ganjil";
            } else {
                $label = ($tahun - 1) . "/" . $tahun . " Genap";
                $value = ($tahun - 1) . "/" . $tahun . "-Genap";
            }
            $daftarPeriode[$value] = $label;
        }

        // --- AMBIL DAFTAR KELAS ---
        $daftarKelas = DB::table('data_siswa')
                        ->select('Kelas')
                        ->distinct()
                        ->whereNotNull('Kelas')
                        ->orderBy('Kelas', 'asc')
                        ->get();

        // 2. Siapkan Query Konseling (Pakai nama $query)
        $query = DB::table('konseling')
            ->join('data_siswa', 'konseling.Id_Siswa', '=', 'data_siswa.Id_Siswa')
            ->join('topik_konseling', 'konseling.Topik_Konseling', '=', 'topik_konseling.Id_Topik_Konseling') 
            ->select(
                'konseling.*', 
                'data_siswa.Nama_Siswa', 
                'data_siswa.Kelas', 
                'data_siswa.NISN',
                'data_siswa.Jenis_Kelamin',
                'topik_konseling.Nama_Topik' 
            );
            
            // ================= LOGIKA FILTER PERIODE TAHUN AJARAN (KONSELING) =================
        if ($request->has('periode') && $request->periode != '') {
            $pecahPeriode = explode('-', $request->periode);
            $tahunAjaran  = $pecahPeriode[0]; // Isinya "2025/2026"
            $semester     = $pecahPeriode[1]; // Isinya "Genap" atau "Ganjil"

            $tahunPecah = explode('/', $tahunAjaran);
            $tahunAwal  = $tahunPecah[0]; // 2025
            $tahunAkhir = $tahunPecah[1]; // 2026

            if ($semester == 'Ganjil') {
                // Ganjil: Juli s.d Desember di tahun awal ajaran
                $query->whereYear('konseling.Tanggal', $tahunAwal)
                      ->whereBetween(DB::raw('MONTH(konseling.Tanggal)'), [7, 12]);
            } else {
                // Genap: Januari s.d Juni di tahun akhir ajaran
                $query->whereYear('konseling.Tanggal', $tahunAkhir)
                      ->whereBetween(DB::raw('MONTH(konseling.Tanggal)'), [1, 6]);
            }
        }
       
        // --- PERBAIKAN FILTER TOPIK (Menggunakan Nama_Topik) ---
if ($request->has('topik') && $request->topik != '') {
    $query->where('topik_konseling.Nama_Topik', $request->topik);
}
        // LOGIKA FILTER KELAS
        if ($request->has('kelas') && $request->kelas != '') {
            $query->where('data_siswa.Kelas', $request->kelas);
        }

        // Ambil data hasil akhir
        $dataKonseling = $query->orderBy('konseling.Tanggal', 'asc')->get();

        // Kirim ke view (daftarKelas harus ikut)
        return view('guru.rekap.konseling', compact('daftarPeriode', 'dataKonseling', 'daftarKelas'));
    }

  public function kirimRekapIndex(Request $request)
    {
        // 1. Ambil input dari user (per_page dan search)
        $per_page = $request->get('per_page', 10);
        $search = $request->get('search');

        // 2. Query data Wali Kelas dengan fitur Search
        // Query akan mencari berdasarkan Nama Lengkap atau Mengampu Kelas
        $wali_kelas = \App\Models\Wali_Kelas::query()
            ->when($search, function ($query) use ($search) {
                $query->where('Nama_Lengkap', 'like', "%{$search}%")
                      ->orWhere('Mengampu_Kelas', 'like', "%{$search}%")
                      ->orWhere('Username', 'like', "%{$search}%");
            })
            ->paginate($per_page); 
        
        // 3. Tambahkan parameter url agar saat klik 'Next' filternya tidak hilang
        $wali_kelas->appends($request->all());

        return view('guru.kirim_rekap', compact('wali_kelas'));
    }

 public function kirimRekapStore(Request $request)
{
    $request->validate([
        'id_wali_kelas' => 'required',
        'file_rekap' => 'required|mimes:pdf,xlsx,xls|max:2048',
        'jenis_rekap' => 'required',
    ]);

    if ($request->hasFile('file_rekap')) {
        $file = $request->file('file_rekap');
        $nama_file = time() . '_' . $file->getClientOriginalName();
        
        // 1. Simpan file fisik
        $file->move(public_path('rekap'), $nama_file);
        
        // 2. Simpan ke database (Pastikan nama tabel rekap_simpan)
        DB::table('rekap_simpan')->insert([
            'Id_Wali_Kelas' => $request->id_wali_kelas,
            'Nama_File'     => $nama_file,
            'Jenis_Rekap'   => $request->jenis_rekap,
            'timestamps'    => now(), 
            'File_Path'     => 'public/rekap/' . $nama_file,
        ]);

        return redirect()->back()->with('success', 'File rekap berhasil dikirim!');
    }

    return redirect()->back()->with('error', 'Gagal mengupload file.');
} // <--- KURUNG INI UNTUK MENUTUP kirimRekapStore

public function rekapMasuk()
{
    // Ambil data wali kelas yang sedang login
    $guru = Auth::guard('wali_kelas')->user();

    // Pastikan pakai rekap_simpan
    $daftar_rekap = DB::table('rekap_simpan')
                    ->where('Id_Wali_Kelas', $guru->Id_Wali_Kelas)
                    ->orderBy('timestamps', 'desc')
                    ->get();

    return view('wali kelas.rekap_masuk', compact('daftar_rekap'));
}
}