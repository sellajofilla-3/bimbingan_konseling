<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TopikKonseling;
use Illuminate\Support\Facades\DB;

class TopikKonselingController extends Controller
{
    public function index()
    {
        $topiks = TopikKonseling::all();
        return view('guru.topik_konseling', compact('topiks'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            
            TopikKonseling::truncate();

            $adaData = false;
            for ($i = 1; $i <= 5; $i++) {
                $namaInput = 'topik_' . $i;
                
                if ($request->filled($namaInput)) {
                    TopikKonseling::create([
                        'Nama_Topik' => $request->$namaInput
                    ]);
                    $adaData = true;
                }
            }

            if (!$adaData) {
                DB::rollback();
                return back()->with('error', 'Minimal isi satu topik konseling!');
            }

            DB::commit();
            return back()->with('success', 'Layanan Konseling Berhasil Diaktifkan!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}