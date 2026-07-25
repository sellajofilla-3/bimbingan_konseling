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
        .info-table td { padding: 2px 0; vertical-align: top; }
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
            <h4 style="text-decoration: underline; margin-bottom: 20px;">SURAT PANGGILAN ORANG TUA</h4>
        </div>
        
        <p>Yth. Bapak/Ibu Orang Tua/Wali Murid dari:</p>
        <table class="info-table">
            <tr><td style="width: 80px;">Nama</td><td>: {{ $siswa->Nama_Siswa }}</td></tr>
            <tr><td>Kelas</td><td>: {{ $siswa->Kelas }}</td></tr>
        </table>
        
        <p>Sehubungan dengan pelanggaran tata tertib sekolah berupa <strong>{{ $pelanggaran->Pelanggaran }}</strong>, maka dengan ini kami mengharap kehadiran Bapak/Ibu untuk menghadap Guru BK pada:</p>

        <table class="info-table">
            <tr><td style="width: 120px;">Hari / Tanggal</td><td>: {{ $tanggalUndangan->isoFormat('dddd, D MMMM Y') }}</td></tr>
            <tr><td>Waktu</td><td>: 08.30 WIB s.d. Selesai</td></tr>
            <tr><td>Tempat</td><td>: Ruang BK MTS Ma'arif 02 Kotagajah</td></tr>
        </table>

        <p>Demikian surat panggilan ini kami sampaikan. Mengingat pentingnya permasalahan tersebut, kami mengharapkan kehadiran Bapak/Ibu tepat pada waktunya.</p>
        <p>Atas perhatian dan kerja samanya, kami ucapkan terima kasih.</p>
    </div>

    <div class="ttd-area">
        <p style="margin-left: 65%;">Kotagajah, {{ date('d F Y') }}</p>
        <table class="ttd-table">
            <tr>
                <td style="width: 50%;">Kepala Sekolah</td>
                <td style="width: 50%;">Guru BK</td>
            </tr>
            <tr>
                <td style="height: 80px;">
                </td>
                <td style="height: 80px;">
                </td>
            </tr>
            <tr>
                <td>(....................................)</td>
                <td>(....................................)</td>
            </tr>
        </table>
    </div>
</body>
</html>