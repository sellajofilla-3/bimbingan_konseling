<!DOCTYPE html>
<html>
<head>
    <style>
        /* Tambahkan @page untuk mengatur margin kertas agar tidak terpotong */
        @page { size: A4; margin: 1cm; }
        body { font-family: 'Arial', sans-serif; font-size: 16px; line-height: 1.4; color: #000; }
        
        .header { text-align: center; margin-bottom: 10px; }
        .header img { width: 100%; height: auto; max-height: 150px; } /* Membatasi tinggi kop */
        
        .content { padding: 0 10px; }
        h4 { margin: 10px 0; text-decoration: underline; }
        
        .ttd-table { width: 100%; margin-top: 15px; border-collapse: collapse; }
        .ttd-table td { text-align: center; vertical-align: top; padding: 5px; }
        
        /* Memastikan elemen tidak terpotong halaman */
        .no-break { page-break-inside: avoid; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('kop-surat.png') }}" alt="Kop Surat">
    </div>

    <div class="content">
        <h4 style="text-align: center;">SURAT PERNYATAAN</h4>
        
        <p>Yang bertanda tangan di bawah ini Kepala MTs. Ma’arif 02 Kotagajah memberitahukan bahwa:</p>
        <p style="margin-left: 20px;">
            Nama : {{ $siswa->Nama_Siswa }}<br>
            Kelas : {{ $siswa->Kelas }}
        </p>
        
        <p>Sehubungan dengan pelanggaran Tata Tertib sekolah yang dilakukan oleh siswa tersebut di atas yaitu <strong>{{ $pelanggaran->Pelanggaran }}</strong>. Maka dengan ini saya <strong>{{ $siswa->Nama_Siswa }}</strong> bersedia dikeluarkan dari MTs Ma’arif 02 Kotagajah dan dikembalikan kepada Orang Tua/Wali Murid.</p>

       <p>Demikian surat pernyataan ini kami sampaikan atas perhatian dan kerjasama Bapak/Ibu kami ucapkan terimakasih.</p>
        
        <table class="ttd-table" style="margin-top: 20px;">
            <tr>
                <td style="width: 50%;"></td> <td style="width: 50%; text-align: center;">
                    Kotagajah, {{ date('d F Y') }}
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">Orang Tua/Wali Murid</td>
                <td style="text-align: center;">Yang Menyatakan</td>
            </tr>
            <tr>
                <td style="height: 70px;"></td>
                <td style="height: 70px;"></td>
            </tr>
            <tr>
                <td style="text-align: center;">(..........................)</td>
                <td style="text-align: center;"><strong>( {{ $siswa->Nama_Siswa }} )</strong></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center; padding-top: 20px;">
                    Mengetahui,<br>Kepala Madrasah
                </td>
            </tr>
            <tr>
                <td colspan="2" style="height: 70px;"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">(..........................)</td>
            </tr>
        </table>
    </div>
</body>
</html>