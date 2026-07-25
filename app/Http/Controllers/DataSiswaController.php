<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; 
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;

class DataSiswaController extends Controller
{
    // 1. Menampilkan daftar siswa 
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $search = $request->get('search'); 

        $siswa = DB::table('data_siswa')
            ->when($search, function($query) use ($search) {
                return $query->where('Nama_Siswa', 'LIKE', "%{$search}%")
                             ->orWhere('NISN', 'LIKE', "%{$search}%")
                             ->orWhere('Kelas', 'LIKE', "%{$search}%");
            })
            ->paginate($perPage);

        $siswa->appends($request->all());

        return view('guru.data_siswa', compact('siswa'));
    }

    // 2. Menampilkan form tambah siswa 
    public function create(Request $request)
    {
        $page = $request->query('page', 1);
        return view('guru.tambah_siswa', compact('page'));
    }

    // 3. Proses Simpan Siswa Baru 
    public function store(Request $request)
    {
        DB::table('data_siswa')->insert([
            'Nama_Siswa'    => $request->nama_siswa,
            'NISN'          => $request->nisn,
            'Kelas'         => $request->kelas,
            'Jenis_Kelamin' => $request->jenis_kelamin,
            'Tanggal_Lahir' => $request->tanggal_lahir, 
            'Alamat'        => null, 
            'Foto_Profil'  => null,
            'Password'      => Hash::make($request->tanggal_lahir), 
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $page = $request->input('page', 1);
        return redirect('/data_siswa?page=' . $page)->with('success', 'Data Berhasil Masuk');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls',
        ]);

        try {
            Excel::import(new SiswaImport, $request->file('file_excel'));
            return redirect('/data_siswa')->with('success', 'Data Excel Berhasil Diimport!');
        } catch (\Exception $e) {
            return redirect('/data_siswa')->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    // 4. Proses Hapus 
    public function hapus(Request $request, $id) 
    {
        DB::table('data_siswa')->where('Id_Siswa', $id)->delete();
        
        $page = $request->query('page', 1);
        $search = $request->query('search');
        
        return redirect('/data_siswa?page=' . $page . ($search ? '&search='.$search : ''))
                ->with('success', 'Data berhasil dihapus');
    }

    // 5. Form Edit 
    public function edit(Request $request, $id) 
    {
        $siswa = DB::table('data_siswa')->where('Id_Siswa', $id)->first();
        
        if (!$siswa) {
            return "Data tidak ditemukan untuk ID_Siswa: " . $id;
        }
        
        $page = $request->query('page');
        
        return view('guru.edit_siswa', compact('siswa', 'page'));
    }

    // 6. Proses Update 
    public function update(Request $request) 
    {
        DB::table('data_siswa')->where('Id_Siswa', $request->Id)->update([
            'Nama_Siswa'    => $request->nama_siswa,
            'NISN'          => $request->nisn,
            'Kelas'         => $request->kelas,
            'Jenis_Kelamin' => $request->jenis_kelamin,
            'Tanggal_Lahir' => $request->tanggal_lahir, 
            // TAMBAHKAN BARIS INI KAK AGAR PASSWORD BERUBAH DI DB
            'Password'      => Hash::make($request->tanggal_lahir), 
            'updated_at'    => now(),
        ]);
        
        $page = $request->input('page');
        $search = $request->input('search'); 
        
        return redirect('/data_siswa?page=' . $page . ($search ? '&search='.$search : ''))
                ->with('success', 'Data berhasil diupdate');
    }
}