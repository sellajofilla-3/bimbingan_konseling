<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataPelanggaranController extends Controller
{
    public function index(Request $request)
    {
        $entries = $request->input('per_page', 10);
        $search = $request->input('search'); // Menangkap input search

        $pelanggaran = DB::table('data_pelanggaran')
            ->when($search, function($query) use ($search) {
                // Mencari di seluruh kolom tanpa merusak struktur data
                return $query->where('Jenis_Pelanggaran', 'LIKE', "%{$search}%")
                             ->orWhere('Pelanggaran', 'LIKE', "%{$search}%")
                             ->orWhere('Poin', 'LIKE', "%{$search}%");
            })
            ->paginate($entries)
            ->appends(['per_page' => $entries, 'search' => $search]); // Tetap ingat per_page dan search

        return view('guru.data_pelanggaran', compact('pelanggaran', 'entries'));
    }

    public function create()
    {
        return view('guru.tambah_pelanggaran');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_pelanggaran' => 'required',
            'pelanggaran'       => 'required', 
            'poin'              => 'required|numeric',
        ]);

        DB::table('data_pelanggaran')->insert([
            'Jenis_Pelanggaran' => $request->jenis_pelanggaran,
            'Pelanggaran'       => $request->pelanggaran,
            'Poin'              => $request->poin,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $page = $request->input('page', 1);
        $per_page = $request->input('per_page', 10);
        $search = $request->input('search'); // Ambil search agar redirect balik ke filter semula

        return redirect('/data_pelanggaran?page=' . $page . '&per_page=' . $per_page . ($search ? '&search='.$search : ''))
               ->with('success', 'Data Berhasil Masuk!');
    }

    public function edit($id)
    {
        $data = DB::table('data_pelanggaran')->where('Id_Data_Pelanggaran', $id)->first();
        
        if (!$data) {
            return redirect('/data_pelanggaran')->with('error', 'Data tidak ditemukan!');
        }

        return view('guru.edit_pelanggaran', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_pelanggaran' => 'required',
            'pelanggaran'       => 'required', 
            'poin'              => 'required|numeric',
        ]);

        DB::table('data_pelanggaran')
            ->where('Id_Data_Pelanggaran', $id)
            ->update([
                'Jenis_Pelanggaran' => $request->jenis_pelanggaran,
                'Pelanggaran'       => $request->pelanggaran,
                'Poin'              => $request->poin,
                'updated_at'        => now(),
            ]);

        $page = $request->input('page', 1);
        $per_page = $request->input('per_page', 10);
        $search = $request->input('search');

        return redirect('/data_pelanggaran?page=' . $page . '&per_page=' . $per_page . ($search ? '&search='.$search : ''))
               ->with('success', 'Data Berhasil Diperbarui!');
    }

    public function hapus(Request $request, $id)
    {
        DB::table('data_pelanggaran')->where('Id_Data_Pelanggaran', $id)->delete();
        
        $page = $request->input('page', 1);
        $per_page = $request->input('per_page', 10);
        $search = $request->input('search');

        return redirect('/data_pelanggaran?page=' . $page . '&per_page=' . $per_page . ($search ? '&search='.$search : ''))
               ->with('success', 'Data Berhasil Dihapus!');
    }
}