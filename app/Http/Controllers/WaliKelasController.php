<?php

namespace App\Http\Controllers;
use App\Models\wali_kelas; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\PelanggaranSiswa;

class WaliKelasController extends Controller
{
    // 1. Fungsi Tampil Data & Search
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $search = $request->get('search');

        // UBAH DISINI: Panggil wali_kelas (huruf kecil)
        $wali_kelas = wali_kelas::when($search, function($query) use ($search) {
            $query->where('Nama_Lengkap', 'like', "%{$search}%")
                  ->orWhere('Mengampu_Kelas', 'like', "%{$search}%")
                  ->orWhere('Username', 'like', "%{$search}%");
        })->paginate($perPage);

        return view('guru.data_wali_kelas', compact('wali_kelas'));
    }
public function resetPassword($id)
    {
        try {
            // Gunakan Model wali_kelas (lebih aman daripada DB::table)
            $wali = wali_kelas::where('Id_Wali_Kelas', $id)->first();

            if ($wali) {
                // Update langsung lewat Model
                $wali->update([
                    'Password'   => bcrypt('walikelas123'),
                    'updated_at' => now()
                ]);

                
                return redirect('/data_wali_kelas')->with('success', 'Password berhasil direset ke walikelas123');
            }

            return redirect('/data_wali_kelas')->with('error', 'Data wali kelas tidak ditemukan.');
            
        } catch (\Exception $e) {
            return redirect('/data_wali_kelas')->with('error', 'Gagal mereset password: ' . $e->getMessage());
        }
    }

    // 3. Fungsi Hapus Data
    public function destroy($id)
    {
        // UBAH DISINI: Panggil wali_kelas
        $wali = wali_kelas::findOrFail($id);
        $wali->delete();

        return redirect()->back()->with('success', 'Data wali kelas berhasil dihapus.');
    }

    // 5. Form Edit Wali Kelas (Ikuti gaya Edit Siswa)
    public function edit(Request $request, $id) 
    {
        // Cari data wali kelas berdasarkan ID
        $wali = DB::table('wali_kelas')->where('Id_Wali_Kelas', $id)->first();
        
        if (!$wali) {
            return "Data tidak ditemukan untuk ID Wali Kelas: " . $id;
        }
        
        // Ambil info halaman (biar pas balik lagi nggak ke reset halamannya)
        $page = $request->query('page');
        
        // Arahkan ke file blade edit_wali_kelas 
        return view('guru.edit_wali_kelas', compact('wali', 'page'));
    }

    // 6. Proses Update Wali Kelas
    public function update(Request $request) 
    {
        // Update data ke tabel wali_kelas
        DB::table('wali_kelas')->where('Id_Wali_Kelas', $request->Id_Wali_Kelas)->update([
            'Nama_Lengkap'   => $request->nama_lengkap,
            'Mengampu_Kelas' => $request->mengampu_kelas,
            'Username'       => $request->username,
            // Jika ingin password ikut terupdate (misal direset ke username)
            // 'Password'       => Hash::make($request->username), 
        ]);
        
        $page = $request->input('page');
        $search = $request->input('search'); 
        
        // Balik ke halaman daftar wali kelas
        return redirect('/data_wali_kelas?page=' . $page . ($search ? '&search='.$search : ''))
                ->with('success', 'Data Wali Kelas berhasil diupdate');
    }

    // 3. EDIT PROFIL (VERSI WALI KELAS)
    public function showProfile()
    {
        // Mengambil data wali kelas yang sedang login
        $guru = Auth::guard('wali_kelas')->user();
        
        // Sesuaikan nama file blade kamu (misal: profile_wali_kelas)
        return view('wali kelas.profile_wali_kelas', compact('guru'));
    }

    public function updateProfile(Request $request)
    {
        
        // Ambil data user wali kelas yang sedang login
        $user = Auth::guard('wali_kelas')->user();

        // Siapkan data yang akan diupdate
        // Sesuaikan 'Nama_Lengkap' dan 'Email' dengan nama kolom di tabel wali_kelas kamu
        $dataUpdate = [
           'Nama_Lengkap'   => $request->nama,
           'Mengampu_Kelas' => $request->mengampu_kelas,
    ];

        // Logika Upload Foto (Sama dengan logika siswa kamu)
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_file = 'wali_' . time() . "_" . $file->getClientOriginalName();
            
            // Tentukan folder penyimpanan (public/storage/profile/guru)
            $tujuan_upload = public_path('storage/profile/wali');
            
            if (!file_exists($tujuan_upload)) {
                mkdir($tujuan_upload, 0777, true);
            }
            
            $file->move($tujuan_upload, $nama_file);
            $dataUpdate['Foto_Profil'] = $nama_file;
        }

        // Update ke database menggunakan Query Builder (Sama dengan gaya siswa)
        DB::table('wali_kelas')
            ->where('Id_Wali_Kelas', $user->Id_Wali_Kelas)
            ->update($dataUpdate);

        return redirect('/dashboard_wali_kelas')->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
{
    // Validasi input
    $request->validate([
        'password_baru' => 'required|min:6',
    ]);

    $user = Auth::guard('wali_kelas')->user();

    // Update password di tabel wali_kelas
    DB::table('wali_kelas')
        ->where('Id_Wali_Kelas', $user->Id_Wali_Kelas)
        ->update([
            'Password' => Hash::make($request->password_baru)
        ]);

    return redirect('/dashboard_wali_kelas')->with('success', 'Password berhasil diperbarui!');
}

public function rekapMasuk()
{
    // 1. Pastikan Guard-nya benar (Wali Kelas login pake guard apa)
    $id_wali = Auth::guard('wali_kelas')->user()->Id_Wali_Kelas;

    // 2. Ambil data dengan nama tabel dan kolom yang benar
    $daftar_rekap = DB::table('daftar_rekap') // Sesuaikan dengan nama tabel di database
        ->where('Id_Wali_Kelas', $id_wali)
        ->orderBy('timestamps', 'desc') // Sesuai nama kolom di screenshot database Kakak
        ->get();

    // 3. Kirim ke folder view yang tepat
    return view('wali kelas.rekap_masuk', compact('daftar_rekap'));
}
// FUNGSI BARU UNTUK REKAP MANDIRI WALI KELAS
    public function rekapMandiri(Request $request)
    {
        // 1. Ambil info kelas dari wali kelas yang sedang login
        $wali = Auth::guard('wali_kelas')->user();
        $kelasDiampu = $wali->Mengampu_Kelas; // Sesuaikan dengan nama kolom di tabel wali_kelas

        // 2. Ambil data Pelanggaran berdasarkan kelas tersebut
        $rekap = \App\Models\PelanggaranSiswa::whereHas('siswa', function($query) use ($kelasDiampu) {
            $query->where('kelas', $kelasDiampu); // Asumsi nama kolom di tabel siswa adalah 'kelas'
        })
        ->when($request->tahun_ajaran, function($q) use ($request) {
            $q->where('tahun_ajaran', $request->tahun_ajaran);
        })
        ->when($request->jenis_pelanggaran, function($q) use ($request) {
            $q->where('Id_Data_Pelanggaran', $request->jenis_pelanggaran);
        })
        ->get();

        // 3. Tampilkan ke view baru
        return view('wali_kelas.rekap_mandiri', compact('rekap'));
    }
 public function rekapPelanggaran(Request $request) 
{
    $guru = Auth::guard('wali_kelas')->user();
    $kelasGuru = trim($guru->Mengampu_Kelas);

    // 1. Memulai Query
    $query = \App\Models\PelanggaranSiswa::join('data_siswa', 'pelanggaran_siswa.id_siswa', '=', 'data_siswa.Id_Siswa')
                ->join('data_pelanggaran', 'pelanggaran_siswa.Id_Data_Pelanggaran', '=', 'data_pelanggaran.Id_Data_Pelanggaran')
                ->whereRaw('TRIM(data_siswa.Kelas) = ?', [$kelasGuru]);

    // 2. Logika Filter Periode (Ganjil/Genap)
    if ($request->has('periode') && $request->periode != '') {
        $pecahPeriode = explode('-', $request->periode);
        $tahunAjaran  = $pecahPeriode[0]; 
        $semester     = $pecahPeriode[1]; 
        $tahunPecah   = explode('/', $tahunAjaran);
        $tahunAwal    = $tahunPecah[0];
        $tahunAkhir   = $tahunPecah[1];

        if ($semester == 'Ganjil') {
            $query->whereYear('pelanggaran_siswa.Tanggal', $tahunAwal)
                  ->whereMonth('pelanggaran_siswa.Tanggal', '>=', 7);
        } else {
            $query->whereYear('pelanggaran_siswa.Tanggal', $tahunAkhir)
                  ->whereMonth('pelanggaran_siswa.Tanggal', '<=', 6);
        }
    }

    // 3. Filter Kategori
    if ($request->kategori) { 
        $query->where('data_pelanggaran.Jenis_Pelanggaran', $request->kategori); 
    }
    // Ambil daftar kategori unik dari tabel data_pelanggaran
$daftarKategori = \App\Models\PelanggaranSiswa::join('data_pelanggaran', 'pelanggaran_siswa.Id_Data_Pelanggaran', '=', 'data_pelanggaran.Id_Data_Pelanggaran')
                        ->select('data_pelanggaran.Jenis_Pelanggaran')
                        ->distinct()
                        ->pluck('Jenis_Pelanggaran');

    // 4. Eksekusi Data
    $dataPelanggaran = $query->select(
        'pelanggaran_siswa.*', 
        'data_siswa.Nama_Siswa',
        'data_pelanggaran.Jenis_Pelanggaran',
        'data_pelanggaran.Pelanggaran',
        'data_pelanggaran.Poin'
    )->get();

    // 5. Mengambil daftar periode untuk dropdown
    $semuaTanggal = \App\Models\PelanggaranSiswa::join('data_siswa', 'pelanggaran_siswa.id_siswa', '=', 'data_siswa.Id_Siswa')
                        ->whereRaw('TRIM(data_siswa.Kelas) = ?', [$kelasGuru])
                        ->select('Tanggal')->distinct()->get();
    
    $daftarPeriode = [];
    foreach ($semuaTanggal as $item) {
        $tgl = strtotime($item->Tanggal);
        $thn = date('Y', $tgl);
        $bln = date('m', $tgl);
        if ($bln >= 7) {
            $key = $thn . "/" . ($thn + 1) . "-Ganjil";
            $daftarPeriode[$key] = $thn . "/" . ($thn + 1) . " Ganjil";
        } else {
            $key = ($thn - 1) . "/" . $thn . "-Genap";
            $daftarPeriode[$key] = ($thn - 1) . "/" . $thn . " Genap";
        }
    }
    krsort($daftarPeriode); 

    // 6. Kirim ke View
    return view('wali kelas.rekap_masuk', compact('dataPelanggaran', 'daftarPeriode', 'daftarKategori'));
}
public function rekapKonseling(Request $request) 
{
    $guru = Auth::guard('wali_kelas')->user();
    $kelasGuru = trim($guru->Mengampu_Kelas);

    // 1. Tambahkan JOIN ke 'topik_konseling' agar bisa ambil Nama_Topik
    $query = \App\Models\Konseling::join('data_siswa', 'konseling.id_siswa', '=', 'data_siswa.Id_Siswa')
                ->join('topik_konseling', 'konseling.Topik_Konseling', '=', 'topik_konseling.Id_Topik_Konseling') // <--- TAMBAH INI
                ->whereRaw('TRIM(data_siswa.Kelas) = ?', [$kelasGuru]);

    // ... (Logika filter periode tetap sama) ...

    // 3. Filter Topik
  if ($request->has('topik') && $request->topik != '') {
    $query->where('topik_konseling.Nama_Topik', $request->topik); // <--- UBAH INI
}

    // 4. Eksekusi Data (Tambahkan 'topik_konseling.Nama_Topik' di sini)
    $dataKonseling = $query->select(
        'konseling.*', 
        'data_siswa.Nama_Siswa',
        'topik_konseling.Nama_Topik' // <--- TAMBAH INI
    )->get();

    // 5. Mengambil daftar periode untuk dropdown
    $semuaTanggal = \App\Models\Konseling::join('data_siswa', 'konseling.id_siswa', '=', 'data_siswa.Id_Siswa')
                        ->whereRaw('TRIM(data_siswa.Kelas) = ?', [$kelasGuru])
                        ->select('Tanggal')->distinct()->get();
    
   $daftarPeriode = [];
    foreach ($semuaTanggal as $item) {
        $tgl = strtotime($item->Tanggal);
        $tahun = (int)date('Y', $tgl);
        $bulan = (int)date('m', $tgl);

        if ($bulan >= 7) {
            // Semester Ganjil: Juli-Desember
            // Contoh: 2025/08 -> 2025/2026-Ganjil
            $key = $tahun . "/" . ($tahun + 1) . "-Ganjil";
            $label = $tahun . "/" . ($tahun + 1) . " Ganjil";
        } else {
            // Semester Genap: Januari-Juni
            // Contoh: 2026/01 -> 2025/2026-Genap
            $key = ($tahun - 1) . "/" . $tahun . "-Genap";
            $label = ($tahun - 1) . "/" . $tahun . " Genap";
        }
        $daftarPeriode[$key] = $label;
    }
    krsort($daftarPeriode);

    // 6. Kirim ke View (Buat file view rekap_konseling.blade.php)
    return view('wali kelas.rekap_konseling', compact('dataKonseling', 'daftarPeriode'));
}
}