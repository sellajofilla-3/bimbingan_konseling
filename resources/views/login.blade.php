<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem BK</title>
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
        }

        .login-card {
            background: rgba(255, 255, 255, 1);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        .logo-sekolah {
            width: 80px;
            margin-bottom: 10px;
            mix-blend-mode: multiply;
        }

        /* TOMBOL MASUK - DISERAGAMKAN DENGAN DASHBOARD */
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
            background-color: #2E7D32 !important; /* Tetap hijau dasar */
            /* Efek putih sedikit di dalam (hover menyala) */
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3), inset 0 0 100px rgba(255, 255, 255, 0.1); 
            transform: translateY(-1px);
            color: white !important;
        }

        .btn-masuk:active {
            /* Saat diklik, warna putih lebih terlihat (sesuai permintaan) */
            box-shadow: inset 0 0 100px rgba(255, 255, 255, 0.25) !important;
            transform: scale(0.98);
        }

        .input-group-text {
            background-color: transparent;
            border-right: none;
            color: #ccc;
        }

        .form-control {
            border-left: none;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
            background-color: #f8f9fa;
        }

        label {
            display: block;
            text-align: left;
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
            font-weight: 600;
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
    <h2 class="fw-bold mb-4">Masuk</h2>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    @if(session('loginError'))
        <div class="alert alert-danger py-2" style="font-size: 14px;">
            {{ session('loginError') }}
        </div>
    @endif

    <form action="/login" method="POST" autocomplete="off">
        @csrf
        <div class="mb-3 text-start">
            <label>Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
               <input type="text" name="username" class="form-control" placeholder="Masukkan username/NISN" required 
    oninvalid="this.setCustomValidity('Data wajib diisi')" 
    oninput="this.setCustomValidity('')" autocomplete="off">
            </div>
        </div>

        <div class="mb-4 text-start">
            <label>Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required 
    oninvalid="this.setCustomValidity('Data wajib diisi')" 
    oninput="this.setCustomValidity('')" autocomplete="new-password">
            </div>
        </div>

        <button type="submit" class="btn btn-masuk">Masuk</button>

    <p class="mt-3" style="font-size: 14px; color: #666;">
    Belum punya akun? <a href="/pilihan_daftar" style="color: #2E7D32; font-weight: bold; text-decoration: none;">Daftar</a>
</p>
    </form>
</div>
</body>
</html>