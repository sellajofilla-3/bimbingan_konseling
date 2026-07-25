<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sebagai - Sistem BK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('{{ asset('gedung.png') }}');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }

        .login-card {
            background: rgba(255, 255, 255, 1);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            margin-bottom: 35px !important; /* Tambahkan jarak yang cukup di sini */
        }

        .logo-sekolah {
            width: 80px;
            margin-bottom: 20px;
            mix-blend-mode: multiply;
        }

 /* 2. Modifikasi pada Tombol Pilihan */
.btn-pilihan {
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex; /* Menggunakan inline-flex agar ikon & teks rapi di tengah */
    align-items: center;
    justify-content: center;
    transition: 0.3s;
    margin: 0 auto 15px auto; /* Jarak antar tombol (bawah) tetap 15px */
    width: 65%;
    font-size: 15px;
}

/* 3. Khusus Tombol Siswa (Paling Atas) */
.btn-siswa {
    background-color: #2E7D32;
    color: white;
    border: none;
    /* Kita pastikan ada margin tambahan jika margin h2 dirasa kurang */
    margin-top: 10px; 
}

/* 4. Pastikan Ikon Tetap Sejajar Sempurna */
.btn-pilihan i {
    width: 25px; /* Kunci lebar ikon agar teks di bawahnya lurus sejajar */
    margin-right: 8px;
    display: flex;
    justify-content: center;
}

        .btn-siswa:hover {
            background-color: #1B5E20;
            color: white;
            transform: translateY(-2px);
        }

        /* Tombol Wali Kelas (Warna Garis Hijau) */
        .btn-wali {
            background-color: transparent;
            color: #2E7D32;
            border: 2px solid #2E7D32;
        }

        .btn-wali:hover {
            background-color: #f1f8e9;
            transform: translateY(-2px);
        }
/* --- KODE AMAN KHUSUS HP --- */
@media (max-width: 576px) {
   .login-card {
        width: 90% !important; /* Agar kotak tidak menempel ke pinggir layar HP */
        padding: 30px 15px !important; /* Ruang dalam dipersempit agar konten lebih luas */
        margin: 20px auto !important;
    }
    
    .logo-sekolah {
        width: 70px !important; /* Logo dikecilkan dikit di HP */
    }

    h2 {
        font-size: 1.5rem !important; /* Tulisan "Masuk" tidak kegedean */
    }

    .btn-masuk {
        padding: 10px !important; /* Tombol pas buat jempol */
    }
}
        
    </style>
</head>
<body>

<div class="login-card">
    <img src="{{ asset('logo.png') }}" alt="Logo" class="logo-sekolah">
    <h2 class="fw-bold mb-4">Daftar Sebagai</h2>
    
    <div class="d-grid">
        <a href="/register-siswa" class="btn-pilihan btn-siswa">
            <i class="bi bi-person-badge me-2 fs-5"></i> Siswa
        </a>

        <a href="/register-wali" class="btn-pilihan btn-wali">
            <i class="bi bi-person-vcard me-2 fs-5"></i> Wali Kelas
        </a>
    </div>

    <p class="mt-3" style="font-size: 14px; color: #666;">
        Sudah punya akun? <a href="/login" style="color: #2E7D32; font-weight: bold; text-decoration: none;">Login</a>
    </p>
</div>

</body>
</html>