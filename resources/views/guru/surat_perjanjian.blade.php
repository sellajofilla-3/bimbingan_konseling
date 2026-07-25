<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 16px; line-height: 1.4; }
        .header { text-align: center; border-bottom: 3px solid #000; margin-bottom: 20px; padding-bottom: 10px; }
        .header img { width: 100%; }
        .content { margin-top: 10px; }
        .ttd-area { margin-top: 40px; width: 100%; }
        .ttd-area table { width: 100%; }
        .ttd-area td { text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('kop-surat.png') }}" alt="Kop Surat">
    </div>

    <div class="content">
        <div style="text-align: center;">
            <h4 style="text-decoration: underline; margin-bottom: 20px;">SURAT PERJANJIAN</h4>
        </div>
        
        <p>Yang bertanda tangan di bawah ini :</p>
        <p style="margin-left: 20px;">
            Nama &nbsp;&nbsp;: {{ $siswa->Nama_Siswa }}<br>
            Kelas &nbsp;&nbsp;&nbsp;: {{ $siswa->Kelas }}
        </p>
        
        <p>Mengaku dengan sesungguhnya, bahwa saya telah melanggar Tata tertib sekolah berupa<br>
        <strong>{{ $pelanggaran->Pelanggaran }}</strong></p>

        <p>Selanjutnya saya berjanji untuk <strong>Tidak akan mengulangi perbuatan tersebut.</strong></p>
        
        <p>Surat perjanjian ini adalah surat perjanjian yang pernah saya buat dihadapan Guru BK MTs. Ma’arif 02 Kotagajah. Selanjutnya apabila saya melanggar kembali tata tertib sekolah tersebut, saya bersedia untuk <strong>Siap dinaikkan kasusnya ke waka kesiswaan dan siap menerima sanksi apapun dari sekolah.</strong></p>

        <p>Demikian perjanjian ini saya buat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="ttd-area">
        <p style="margin-left: 65%;">Kotagajah, {{ date('d F Y') }}</p>
        <table>
            <tr>
                <td style="width: 50%;">GURU BK</td>
                <td style="width: 50%;">Saya yang berjanji,</td>
            </tr>
            <tr>
                <td style="height: 80px;">
                </td>
                <td></td>
            </tr>
            <tr>
                <td><strong>(....................................)</strong></td>
                <td><strong>( {{ $siswa->Nama_Siswa }} )</strong></td>
            </tr>
        </table>
    </div>
</body>
</html>