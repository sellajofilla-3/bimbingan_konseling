<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TopikKonseling;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 

class SiswaController extends Controller
{
    // 1. DASHBOARD SISWA
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();

        $notifikasi = DB::table('notifikasi')
            ->where('Id_Siswa', $siswa->Id_Siswa)
            ->orderBy('created_at', 'DESC')
            ->get();

        $jumlah_notif = DB::table('notifikasi')
            ->where('Id_Siswa', $siswa->Id_Siswa)
            ->where('Is_Read', 0)
            ->count();

        return view('Siswa.dashboard_siswa', compact('siswa', 'notifikasi', 'jumlah_notif'));
    }

    // 2. LAYANAN KONSELING 
    public function layanan()
    {
        $siswa = Auth::guard('siswa')->user();
        $topiks = TopikKonseling::all();
        $data_wa = TopikKonseling::first();

        // AMBIL DATA NOTIFIKASI AGAR LONCENG MUNCUL
        $notifikasi = DB::table('notifikasi')
            ->where('Id_Siswa', $siswa->Id_Siswa)
            ->orderBy('created_at', 'DESC')
            ->get();

        $jumlah_notif = DB::table('notifikasi')
            ->where('Id_Siswa', $siswa->Id_Siswa)
            ->where('Is_Read', 0)
            ->count();

        $no_wa = '';
        if ($data_wa && $data_wa->No_Whatsapp) {
            $raw_no = $data_wa->No_Whatsapp;
            if (substr($raw_no, 0, 2) == '08') {
                $no_wa = '62' . substr($raw_no, 1);
            } else {
                $no_wa = $raw_no;
            }
        }
        
        // Mengirimkan notifikasi dan jumlah_notif ke view
        return view('Siswa.layanan_konseling', compact('topiks', 'no_wa', 'siswa', 'notifikasi', 'jumlah_notif'));
    }

    // 3. EDIT PROFIL
    public function editProfile()
    {
        $siswa = Auth::guard('siswa')->user();
        
        // Ambil notif juga di sini jika di halaman edit profil ada header lonceng
        $notifikasi = DB::table('notifikasi')->where('Id_Siswa', $siswa->Id_Siswa)->get();
        $jumlah_notif = DB::table('notifikasi')->where('Id_Siswa', $siswa->Id_Siswa)->where('Is_Read', 0)->count();

        return view('Siswa.edit_profile', compact('siswa', 'notifikasi', 'jumlah_notif'));
    }

    public function updateProfile(Request $request)
    {
         
        
        $user = Auth::guard('siswa')->user();
        $dataUpdate = [
            'Nama_Siswa'    => $request->Nama_Siswa,
            'Jenis_Kelamin' => $request->Jenis_Kelamin,
            'Tanggal_Lahir' => $request->Tanggal_Lahir,
            'Alamat'        => $request->Alamat,
            'updated_at'    => now(),
        ];

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $nama_file = 'siswa_' . time() . "_" . $file->getClientOriginalName();
            $tujuan_upload = public_path('storage/profile/siswa');
            if (!file_exists($tujuan_upload)) {
                mkdir($tujuan_upload, 0777, true);
            }
            $file->move($tujuan_upload, $nama_file);
            $dataUpdate['Foto_Profil'] = $nama_file;
        }

        DB::table('data_siswa')
            ->where('Id_Siswa', $user->Id_Siswa)
            ->update($dataUpdate);

        return redirect()->route('siswa.dashboard')->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $id = Auth::guard('siswa')->id();
        
        DB::table('data_siswa')
            ->where('Id_Siswa', $id)
            ->update([
                'Password' => bcrypt($request->password_baru), // DIUBAH JADI 'Password' (P BESAR)
                'updated_at' => now()
            ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Password berhasil diubah!');
    }

    // 4. RESET PASSWORD OLEH GURU BK (DIUBAH KE TANGGAL LAHIR)
    public function resetPassword($id)
    {
        try {
            // Ambil data tanggal lahir siswa dulu
            $siswa = DB::table('data_siswa')->where('Id_Siswa', $id)->first();

            if ($siswa && $siswa->Tanggal_Lahir) {
                DB::table('data_siswa')
                    ->where('Id_Siswa', $id)
                    ->update([
                        'Password' => bcrypt($siswa->Tanggal_Lahir), // DIUBAH JADI 'Password' (P BESAR)
                        'updated_at' => now()
                    ]);

                return redirect()->back()->with('success', 'Password berhasil direset ke Tanggal Lahir!');
            }

            return redirect()->back()->with('error', 'Gagal reset: Tanggal lahir tidak ditemukan.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mereset password: ' . $e->getMessage());
        }
    }
}