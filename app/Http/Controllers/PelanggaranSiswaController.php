<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\data_siswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class PelanggaranSiswaController extends Controller
{
    // 1. Menampilkan Daftar Semua Siswa (Guru)
    public function index(Request $request)
    {
        $entries = $request->input('per_page', 10);
        $search = $request->input('search');

        $data_siswa = DB::table('data_siswa')
            ->when($search, function($query) use ($search) {
                return $query->where('Nama_Siswa', 'LIKE', "%{$search}%")
                             ->orWhere('NISN', 'LIKE', "%{$search}%")
                             ->orWhere('Kelas', 'LIKE', "%{$search}%");
            })
            ->paginate($entries)
            ->appends(['per_page' => $entries, 'search' => $search]); 

        return view('guru.pelanggaran_siswa', compact('data_siswa', 'entries'));
    }

    // 2. Form Input Pelanggaran (Guru)
    public function create($id)
    {
        $siswa = DB::table('data_siswa')->where('Id_Siswa', $id)->first();
        if (!$siswa) {
            return redirect('/pelanggaran_siswa')->with('error', 'Data siswa tidak ditemukan!');
        }
        // Menghitung poin lama siswa dari tabel pelanggaran_siswa dijumlahkan dengan poin dari data_pelanggaran
   $poin_lama = DB::table('pelanggaran_siswa')
        ->where('Id_Siswa', $id)
        ->sum('poin_tercatat'); // <-- KUNCINYA DI SINI!

        $jenis_pelanggaran = DB::table('data_pelanggaran')->select('Jenis_Pelanggaran')->distinct()->get();
        return view('guru.input_pelanggaran', compact('siswa', 'jenis_pelanggaran', 'poin_lama'));
    }

    public function getPelanggaran($jenis)
    {
        $data = DB::table('data_pelanggaran')->where('Jenis_Pelanggaran', $jenis)->get();
        return response()->json($data);
    }

    public function getPoin($id)
    {
        $data = DB::table('data_pelanggaran')->where('Id_Data_Pelanggaran', $id)->first();
        return response()->json($data);
    }

    // 3. Simpan Pelanggaran (Guru)
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'id_siswa' => 'required', 
            'id_pelanggaran' => 'required', 
            'sanksi' => 'required',
        ]);

        // --- TAMBAHKAN BARIS INI (DI SINI MASALAHNYA) ---
    $pelanggaran = DB::table('data_pelanggaran')
                        ->where('Id_Data_Pelanggaran', $request->id_pelanggaran)
                        ->first();
    // ------------------------------------------------

        DB::table('pelanggaran_siswa')->insert([
            'Id_Siswa' => $request->id_siswa,
            'Id_Data_Pelanggaran' => $request->id_pelanggaran,
            'Tanggal' => $request->tanggal,
            'Sanksi' => $request->sanksi,
            'created_at' => now(),
            'updated_at' => now(),
            'poin_tercatat' => $pelanggaran->Poin,
        ]);

        return redirect('/pelanggaran_siswa')->with('success', 'Pelanggaran siswa berhasil ditambahkan');
    }

    // 4. Riwayat Pelanggaran (Guru)
  public function riwayat(Request $request, $id)
{
    $siswa = DB::table('data_siswa')->where('Id_Siswa', $id)->first();
    $filter = $request->query('filter');

    $query = DB::table('pelanggaran_siswa')
        ->join('data_pelanggaran', 'pelanggaran_siswa.Id_Data_Pelanggaran', '=', 'data_pelanggaran.Id_Data_Pelanggaran')
        ->where('pelanggaran_siswa.Id_Siswa', $id);

    
    if ($filter) {
        $query->where('data_pelanggaran.Jenis_Pelanggaran', $filter);
    }

   $daftar_pelanggaran = $query->select(
        'pelanggaran_siswa.*', 
        'data_pelanggaran.Jenis_Pelanggaran', 
        'data_pelanggaran.Pelanggaran',
        'pelanggaran_siswa.poin_tercatat as Poin' // TAMBAHKAN INI
    )
    ->orderBy('pelanggaran_siswa.Id_Pelanggaran_Siswa', 'asc')
    ->get();

    $total_poin = $daftar_pelanggaran->sum('poin_tercatat');

    // Gunakan variabel daftar_pelanggaran yang sudah ada untuk hitung poin (lebih cepat)
    $total_poin = $daftar_pelanggaran->sum('poin_tercatat'); 

    return view('guru.riwayat_pelanggaran', compact('siswa', 'daftar_pelanggaran', 'total_poin'));
}

    // 5. Upload Surat (Guru)
    public function uploadSurat(Request $request)
    {
        $request->validate([
            'file_surat' => 'required|mimes:pdf,jpg,png,jpeg|max:2048',
            'id_siswa'   => 'required',
        ]);

        if ($request->hasFile('file_surat')) {
            $file = $request->file('file_surat');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/surat_sanksi'), $nama_file);

            $pelanggaran = DB::table('pelanggaran_siswa')
                ->where('Id_Siswa', $request->id_siswa)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($pelanggaran) {
                $nama_file_final = !empty($pelanggaran->File) ? $pelanggaran->File . ',' . $nama_file : $nama_file;
               DB::table('pelanggaran_siswa')
    ->where('Id_Pelanggaran_Siswa', $pelanggaran->Id_Pelanggaran_Siswa) // Ganti Id_Siswa menjadi Primary Key uniknya
    ->update(['File' => $nama_file_final, 'updated_at' => now()]);

    // 3. Masukkan data ke tabel Notifikasi agar muncul di akun Siswa
            DB::table('notifikasi')->insert([
                'Id_Siswa'     => $request->id_siswa,
                'Id_Konseling' => null, // Kosongkan karena ini dari menu Pelanggaran
                'Nama_Surat'   => 'Surat Sanksi',
                'Is_Read'      => 0, // Belum dibaca
                'Tanggal'      => now(),
                'File_Pdf'     => $nama_file, // Nama file yang bisa didownload siswa
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
                return back()->with('success', 'Surat berhasil ditambahkan!');
            }
        }
        return back()->with('error', 'Gagal upload.');
    }


    // --- TAMBAHKAN FUNGSI INI ---
 public function cetakPerjanjian($id)
{
    // 1. Ambil data pelanggaran
    $pelanggaran = DB::table('pelanggaran_siswa')
        ->join('data_siswa', 'pelanggaran_siswa.Id_Siswa', '=', 'data_siswa.Id_Siswa')
        ->join('data_pelanggaran', 'pelanggaran_siswa.Id_Data_Pelanggaran', '=', 'data_pelanggaran.Id_Data_Pelanggaran')
        ->where('pelanggaran_siswa.Id_Pelanggaran_Siswa', $id)
        ->first();

    if (!$pelanggaran) return back()->with('error', 'Data tidak ditemukan');

    \Carbon\Carbon::setLocale('id');

    // Inisialisasi variabel agar tidak error "undefined"
    $viewFile = '';
    $nama_surat_db = '';
    $dataPdf = ['siswa' => $pelanggaran, 'pelanggaran' => $pelanggaran];

    // 2. Logika Penentuan Template (DIPERBAIKI agar tidak tertukar)
    $sanksi = $pelanggaran->Sanksi;

    if (str_contains($sanksi, 'Panggilan Orang Tua')) {
        $viewFile = 'guru.panggilan_ortu'; 
        $nama_surat_db = 'Surat Panggilan Orang Tua';
        $tgl = \Carbon\Carbon::tomorrow();
        if ($tgl->isSunday()) { $tgl->addDay(); }
        $dataPdf['tanggalUndangan'] = $tgl;

    } elseif (str_contains($sanksi, 'Dikembalikan')) { 
        // INI BAGIAN YANG ANDA MINTA: Dikembalikan ke ortu = Surat Pernyataan
        $viewFile = 'guru.surat_pernyataan'; 
        $nama_surat_db = 'Surat Pernyataan';

    } elseif (str_contains($sanksi, 'Skorsing')) { 
        $viewFile = 'guru.skorsing_3_hari';
        $nama_surat_db = 'Surat Skorsing';
        $jumlahHari = str_contains($sanksi, '6') ? 6 : 3;
        
        $tanggalSkorsing = [];
        $currentDate = \Carbon\Carbon::tomorrow();
        while (count($tanggalSkorsing) < $jumlahHari) {
            if (!$currentDate->isSunday()) { $tanggalSkorsing[] = $currentDate->copy(); }
            $currentDate->addDay();
        }
        $dataPdf['tglMulaiSkorsing'] = $tanggalSkorsing[0];
        $dataPdf['tglSelesaiSkorsing'] = $tanggalSkorsing[$jumlahHari - 1];
        $dataPdf['tglMasuk'] = $tanggalSkorsing[$jumlahHari - 1]->copy()->addDay();

    } elseif (str_contains($sanksi, 'Perjanjian')) { 
        $viewFile = 'guru.surat_perjanjian'; 
        $nama_surat_db = 'Surat Perjanjian';

    } elseif (str_contains($sanksi, 'Pernyataan')) { 
        $viewFile = 'guru.surat_pernyataan'; 
        $nama_surat_db = 'Surat Pernyataan';

    } else {
        return back()->with('error', 'Sanksi ini tidak memiliki format surat.');
    }

    // 3. Nama file PDF unik
    $nama_file = str_replace(' ', '_', $nama_surat_db) . '_' . $pelanggaran->Nama_Siswa . '_' . time() . '.pdf';

    // 4. Generate & Simpan PDF
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($viewFile, $dataPdf);
    $path = public_path('uploads/surat_sanksi/' . $nama_file);
    $pdf->save($path);

    // 5. Update DB & Notifikasi
    $nama_file_final = !empty($pelanggaran->File) ? $pelanggaran->File . ',' . $nama_file : $nama_file;
    DB::table('pelanggaran_siswa')->where('Id_Pelanggaran_Siswa', $id)->update(['File' => $nama_file_final]);

    DB::table('notifikasi')->insert([
        'Id_Siswa' => $pelanggaran->Id_Siswa, 'Nama_Surat' => $nama_surat_db,
        'Is_Read' => 0, 'Tanggal' => now(), 'File_Pdf' => $nama_file,
        'created_at' => now(), 'updated_at' => now(),
    ]);

    return $pdf->stream($nama_file);
}
    // --- BAGIAN SISWA (RIWAYAT & LAYANAN) ---

    // 6. Riwayat Pelanggaran (Siswa)
   // 6. Riwayat Pelanggaran (Siswa) - UPDATE TERBARU
public function riwayatSiswa(Request $request) // Tambahkan Request $request
{
    $siswaLogin = Auth::guard('siswa')->user(); 
    if (!$siswaLogin) return redirect('/')->with('error', 'Silakan login.');

    // Ambil input filter dari URL
    $filter = $request->query('filter');

    // Ambil Notifikasi
    $notifData = $this->getNotifikasiSiswa($siswaLogin->Id_Siswa);

    // Query dasar
    $query = DB::table('pelanggaran_siswa')
        ->join('data_pelanggaran', 'pelanggaran_siswa.Id_Data_Pelanggaran', '=', 'data_pelanggaran.Id_Data_Pelanggaran')
        ->join('data_siswa', 'pelanggaran_siswa.Id_Siswa', '=', 'data_siswa.Id_Siswa')
        ->where('pelanggaran_siswa.Id_Siswa', $siswaLogin->Id_Siswa);

    // LOGIKA FILTER: Jika ada filter (Akademik/Sosial/dll), tambahkan WHERE
    if ($filter) {
        $query->where('data_pelanggaran.Jenis_Pelanggaran', $filter);
    }

   $daftar_pelanggaran = $query->select(
        'pelanggaran_siswa.*', 
        'data_pelanggaran.Jenis_Pelanggaran', 
        'data_pelanggaran.Pelanggaran',
        'pelanggaran_siswa.poin_tercatat' // TAMBAHKAN INI
    )
    ->orderBy('pelanggaran_siswa.Id_Pelanggaran_Siswa', 'asc')
    ->get();

    $total_poin = $daftar_pelanggaran->sum('poin_tercatat');

    return view('Siswa.riwayat', array_merge([
        'siswa' => $siswaLogin, 
        'daftar_pelanggaran' => $daftar_pelanggaran, 
       'total_poin' => $daftar_pelanggaran->sum('poin_tercatat')
    ], $notifData));
}

    // 7. Fungsi Layanan Konseling (Siswa)
    public function layananSiswa()
    {
        $siswaLogin = Auth::guard('siswa')->user();
        if (!$siswaLogin) return redirect('/')->with('error', 'Silakan login.');

        // AMBIL NOTIFIKASI (WAJIB ADA AGAR LONCENG MUNCUL)
        $notifData = $this->getNotifikasiSiswa($siswaLogin->Id_Siswa);

        // Ambil data lain jika diperlukan untuk halaman layanan
        $layanan = DB::table('layanan_konseling')->where('Id_Siswa', $siswaLogin->Id_Siswa)->get();

        return view('Siswa.layanan', array_merge([
            'siswa' => $siswaLogin,
            'layanan' => $layanan
        ], $notifData));
    }

    // FUNGSI PEMBANTU 
    private function getNotifikasiSiswa($idSiswa)
    {
        $notifikasi = collect(); 
        $jumlah_notif = 0;
        $namaTabel = 'notifikasi'; 

        if (Schema::hasTable($namaTabel)) {
            $notifikasi = DB::table($namaTabel)
                ->where('Id_Siswa', $idSiswa)
                ->orderBy('created_at', 'desc')
                ->get();
            $jumlah_notif = $notifikasi->where('Is_Read', 0)->count();
        }

        return [
            'notifikasi' => $notifikasi,
            'jumlah_notif' => $jumlah_notif
        ];
    }
}