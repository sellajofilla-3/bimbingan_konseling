<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 16px; line-height: 1.6; }
        .header { text-align: center; border-bottom: 3px solid #000; margin-bottom: 20px; padding-bottom: 10px; }
        .header img { width: 100%; }
        .content { margin-top: 10px; padding: 0 20px; }
        .ttd-area { margin-top: 40px; width: 100%; }
        .info-table { width: 100%; border: none; margin-left: 20px; }
        .ttd-table { width: 100%; margin-top: 20px; }
        .ttd-table td { text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('kop-surat.png') }}" alt="Kop Surat">
    </div>

    <div class="content">
        <div style="text-align: center;">
            <h4 style="text-decoration: underline; margin-bottom: 20px;">SURAT SKORSING</h4>
        </div>
        
        <p>Yang bertanda tangan di bawah ini Kepala MTs. Ma’arif 02 Kotagajah memberitahukan bahwa:</p>
        <table class="info-table">
            <tr><td style="width: 80px;">Nama</td><td>: {{ $siswa->Nama_Siswa }}</td></tr>
            <tr><td>Kelas</td><td>: {{ $siswa->Kelas }}</td></tr>
        </table>
        
        {{-- Durasi skorsing diambil dinamis dari kolom Sanksi di database --}}
        <p>Sehubungan dengan pelanggaran tata tertib sekolah berupa: <strong>{{ $pelanggaran->Pelanggaran }}</strong>, maka dengan ini pihak sekolah memberikan sanksi <strong>{{ $pelanggaran->Sanksi }}</strong> kepada siswa tersebut untuk tidak mengikuti kegiatan belajar mengajar di sekolah, terhitung dari tanggal <strong>{{ $tglMulaiSkorsing->isoFormat('D-MM-Y') }}</strong> sampai dengan tanggal <strong>{{ $tglSelesaiSkorsing->isoFormat('D-MM-Y') }}</strong>.</p>

        <p>Dengan tujuan memberi sanksi terhadap siswa atas pelanggaran yang dilakukan dan sekaligus memberikan kesempatan kepada Orang tua siswa untuk lebih dekat dengan putra/putrinya dan memberikan pembinaan di rumah.</p>

        <p>Siswa tersebut dapat hadir kembali pada hari {{ $tglMasuk->isoFormat('dddd') }}, tanggal <strong>{{ $tglMasuk->isoFormat('D-MM-Y') }}</strong> dengan persyaratan datang bersama orang tua/wali.</p>

        <p>Demikian surat ini kami sampaikan atas perhatian dan kerjasama Bapak/Ibu kami ucapkan terimakasih.</p>
    </div>

    <div class="ttd-area">
        <table class="ttd-table">
            <tr>
                <td style="width: 50%;">Mengetahui,<br>WAKA Kesiswaan</td>
                <td style="width: 50%;">Kotagajah, {{ date('d F Y') }}<br>Guru BK</td>
            </tr>
            <tr>
                <td style="height: 80px;"></td>
                <td style="height: 80px;"></td>
            </tr>
            <tr>
                <td>(....................................)</td>
                <td>(....................................)</td>
            </tr>
        </table>
    </div>
</body>
</html>