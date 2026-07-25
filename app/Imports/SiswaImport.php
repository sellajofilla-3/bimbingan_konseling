<?php

namespace App\Imports;

use App\Models\data_siswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash; // Tambahkan ini untuk enkripsi password

class SiswaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Kita simpan hasil transformDate ke variabel dulu agar bisa dipakai dua kali
        $tanggalLahir = $this->transformDate($row['tanggal_lahir']);

        return new \App\Models\data_siswa([
            'Nama_Siswa'    => $row['nama_siswa'],
            'NISN'          => $row['nisn'],
            'Kelas'         => $row['kelas'],
            'Jenis_Kelamin' => $row['jenis_kelamin'],
            'Tanggal_Lahir' => $tanggalLahir,
            // TAMBAHKAN INI: Agar siswa yang di-import bisa langsung login pakai Tanggal Lahir
            'Password'      => Hash::make($tanggalLahir), 
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
    }

    private function transformDate($value)
    {
        if (empty($value)) return null;
        try {
            // Jika formatnya date dari Excel, ubah ke string Y-m-d
            $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
            return $date->format('Y-m-d');
        } catch (\Exception $e) {
            try {
                return \Carbon\Carbon::createFromFormat('d m Y', $value)->format('Y-m-d');
            } catch (\Exception $ex) {
                return $value;
            }
        }
    }

    public function prepareForValidation($data, $index)
    {
        $cleanData = [];
        foreach ($data as $key => $value) {
            $cleanKey = Str::slug(trim($key), '_');
            $cleanData[$cleanKey] = $value;
        }
        return $cleanData;
    }

    public function headingRow(): int
    {
        return 1;
    }
}