<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem BK</title>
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
            
            /* Kunci Perbaikan Posisi */
            display: flex;
            flex-direction: column;
            align-items: center; /* Ini yang membuat Logo ke tengah */
            max-height: 90vh;
        }

        .logo-sekolah {
            width: 80px;
            margin-bottom: 20px;
            mix-blend-mode: multiply;
            flex-shrink: 0;
            display: block; /* Memastikan logo diperlakukan sebagai blok */
        }

        .form-scroll {
            overflow-y: auto;
            flex-grow: 1;
            width: 100%; /* Penting: agar form mengisi lebar kartu */
            padding-right: 5px;
            text-align: left; /* Agar label tetap di kiri sesuai desain Kakak */
            
            scrollbar-width: none; 
            -ms-overflow-style: none;
        }
        .form-scroll::-webkit-scrollbar { display: none; }

        .btn-masuk {
            background-color: #2E7D32 !important;
            border: none !important;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold !important;
            color: white !important;
            transition: 0.3s !important;
            cursor: pointer;
            width: 100%;
        }

        .btn-masuk:hover {
            background-color: #2E7D32 !important;
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3), inset 0 0 100px rgba(255, 255, 255, 0.1); 
            transform: translateY(-1px);
            color: white !important;
        }

        .form-group { margin-bottom: 15px; text-align: left; }
        
        label {
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
            font-weight: 600;
        }

        .text-center {
        text-align: center !important;
         }

         .form-control:focus {
    border-color: #ced4da !important;
    box-shadow: none !important;
    outline: none !important;
}
/* --- KODE AMAN KHUSUS HP --- */
@media (max-width: 576px) {
    .login-card {
        width: 92% !important; /* Biar ada jarak sedikit di kiri kanan layar HP */
        padding: 30px 20px !important; /* Ruang dalam kotak lebih sempit biar lega */
        margin: auto; /* Biar tetap di tengah */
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
    
    <div class="form-scroll">
       <h2 class="fw-bold mb-4 text-center">Daftar</h2>
        <form action="{{ route('register.simpan') }}" method="POST" autocomplete="off">
            @csrf
            
            <div class="form-group">
                <label>Nama Siswa</label>
                <input type="text" name="nama_siswa" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label>NISN</label>
                <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN" required>
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" class="form-control" placeholder="Contoh: VII B" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="" disabled selected hidden>Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-masuk">Daftar</button>
        </form>

       <p class="mt-3" style="font-size: 14px; color: #666; text-align: center;">
    Sudah punya akun? 
    <a href="{{ route('login') }}" style="color: #2E7D32; font-weight: bold; text-decoration: none;">Login</a>
</p>
    </div>
</div>

</body>
</html>