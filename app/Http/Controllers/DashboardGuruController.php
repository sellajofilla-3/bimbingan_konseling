<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PelanggaranSiswa; 
use App\Models\Konseling;   
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardGuruController extends Controller
{
    public function index(Request $request)
    {
        // 1. Logika Tahun Ajaran
        $tahunSekarang = date('Y');
        $bulanSekarang = date('n');
        $defaultTahunAjaran = ($bulanSekarang >= 7) ? $tahunSekarang . '/' . ($tahunSekarang + 1) : ($tahunSekarang - 1) . '/' . $tahunSekarang;
        
        $tahunTerpilih = $request->get('tahun_ajaran', $defaultTahunAjaran);

        $years = explode('/', $tahunTerpilih);
        $startDate = $years[0] . '-07-01';
        $endDate = $years[1] . '-06-30';

        // 2. DATA 3 CARD UTAMA
        $totalKasus = PelanggaranSiswa::whereBetween('Tanggal', [$startDate, $endDate])->count();

        $siswaMelanggar = PelanggaranSiswa::whereBetween('Tanggal', [$startDate, $endDate])
                            ->whereIn('Id_Siswa', function($query) {
                                $query->select('Id_Siswa')->from('data_siswa'); 
                            })
                            ->distinct()
                            ->count('Id_Siswa');

        $siswaKonseling = Konseling::whereBetween('Tanggal', [$startDate, $endDate])
                    ->distinct()
                    ->count('Id_Siswa');

        // 3. DATA GRAFIK KONSELING 
     // 3. DATA GRAFIK KONSELING 
$dataGrafikKonseling = Konseling::whereBetween('Tanggal', [$startDate, $endDate])
    ->selectRaw('Topik_Konseling, count(*) as total')
    ->groupBy('Topik_Konseling')
    ->pluck('total', 'Topik_Konseling');

        // 4. DATA GRAFIK PELANGGARAN (Mengurutkan terbanyak dan mengambil Top 5)
        $dataGrafikPelanggaran = PelanggaranSiswa::whereBetween('Tanggal', [$startDate, $endDate])
            ->selectRaw('Id_Data_Pelanggaran, count(DISTINCT Id_Siswa) as total')
            ->with('dataPelanggaran')
            ->groupBy('Id_Data_Pelanggaran')
            ->orderBy('total', 'desc') // Mengurutkan dari yang siswanya paling banyak
            ->limit(5)                 // Mengambil hanya 5 pelanggaran teratas
            ->get();

        // 5. GENERATE DAFTAR TAHUN AJARAN
        $listTahun = PelanggaranSiswa::selectRaw("YEAR(Tanggal) as tahun, MONTH(Tanggal) as bulan")
                        ->union(Konseling::selectRaw("YEAR(Tanggal) as tahun, MONTH(Tanggal) as bulan"))
                        ->get()
                        ->map(function($item) {
                            return ($item->bulan >= 7) 
                                ? $item->tahun . '/' . ($item->tahun + 1) 
                                : ($item->tahun - 1) . '/' . $item->tahun;
                        })
                        ->unique()
                        ->sortDesc()
                        ->values();

        if ($listTahun->isEmpty()) {
            $listTahun = collect([$defaultTahunAjaran]);
        }

        return view('guru.dashboard_guru', compact(
            'totalKasus', 
            'siswaMelanggar', 
            'siswaKonseling',
            'tahunTerpilih',
            'listTahun',
            'dataGrafikKonseling',
            'dataGrafikPelanggaran'
        ));
    }
}