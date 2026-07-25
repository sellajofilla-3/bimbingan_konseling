<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\GuruBk;

class GuruController extends Controller
{
    public function updateProfile(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        if ($request->hasFile('foto')) {
            $currentUser = Auth::guard('guru')->user();
            
            // Ambil data user dari database berdasarkan ID
            $user = GuruBk::find($currentUser->getAuthIdentifier()); 

            if (!$user) {
                return back()->with('error', 'Data guru tidak ditemukan.');
            }

            $file = $request->file('foto');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            
           
            // simpan ke folder 'profile' di dalam disk 'public'
            // Ini akan masuk ke storage/app/public/profile
            $file->storeAs('profile', $nama_file, 'public');

            // Hapus foto lama agar tidak memenuhi storage (jika bukan default)
            if ($user->Foto_Profil && !in_array($user->Foto_Profil, ['default.png', 'user.png'])) {
                Storage::disk('public')->delete('profile/' . $user->Foto_Profil);
            }

            // Update kolom Foto_Profil di database
            $user->Foto_Profil = $nama_file;
            $user->save();

            return back()->with('success', 'Foto profil berhasil diperbarui!');
        }

        return back()->with('error', 'Gagal mengunggah foto.');
    }
}