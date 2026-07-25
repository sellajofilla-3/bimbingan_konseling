<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pelanggaran - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; }
        
         .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.15); color: white; }
        .sidebar-header { padding: 20px 25px 10px; font-size: 10px; opacity: 0.5; text-transform: uppercase; font-weight: bold; }
        
        .submenu { list-style: none; padding-left: 55px; display: none; margin-bottom: 5px; }
        .submenu li a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; display: block; padding: 5px 0; transition: 0.3s; }
        .submenu li a:hover { color: white; }
        .rotate-icon { transition: 0.3s; margin-left: auto; }
        .menu-open .rotate-icon { transform: rotate(180deg); }
        .menu-open .submenu { display: block; }

        .main-content { margin-left: 250px; position: relative; z-index: 1; }
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; min-height: 70px; }
        
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 130px; display: none; overflow: hidden; border: 1px solid #eee; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; transition: 0.2s; border: none; background: none; width: 100%; text-align: left; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 12px; color: #777; margin-right: 8px; }

        .content-card { background: white; border-radius: 10px; padding: 0; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; position: relative; }
        .card-header-custom { padding: 25px 30px; border-bottom: 1px solid #eee; background-color: #fff; }
        .card-title-custom { font-size: 22px; font-weight: bold; color: #333; margin: 0; }
        
        .btn-close-form { position: absolute; top: 25px; right: 30px; font-size: 22px; color: #888; text-decoration: none; transition: 0.3s; z-index: 10; }
        .btn-close-form:hover { color: #dc3545; transform: scale(1.1); }

        .form-container { padding: 40px 60px; }
        .form-label { font-weight: 600; color: #333; font-size: 15px; }
        
        .form-control, .form-select { background-color: #fff; border: 1px solid #ced4da; padding: 10px 12px; border-radius: 4px; transition: 0.2s; }
        .form-control:focus, .form-select:focus { border-color: #ced4da; box-shadow: none; outline: none; }
        
        .btn-green { 
            background-color: #2E7D32; 
            color: white; 
            border: none; 
            padding: 10px 35px; 
            border-radius: 5px; 
            font-weight: bold; 
            transition: 0.3s; 
        }

        .btn-green:hover { 
            background-color: #388E3C; 
            color: white; 
            transform: translateY(-1px);
        }

        /* --- TAMBAHAN UNTUK RESPONSIVE HP --- */
@media (max-width: 768px) {
    .sidebar {
        left: -250px; /* Sembunyikan sidebar di HP */
        transition: 0.3s;
        z-index: 1200;
    }

    .sidebar.active {
        left: 0; /* Munculkan saat diklik */
    }

    .main-content {
        margin-left: 0 !important; /* Hilangkan jarak kiri */
    }

    .header-top {
        justify-content: space-between !important;
        padding: 10px 20px;
    }

    .form-container {
        padding: 20px; /* Perkecil padding form di HP */
    }

    .form-label {
        padding-left: 0 !important;
        margin-bottom: 5px;
        text-align: left !important;
    }

    .content-card {
        margin: 10px;
    }

    #menuToggle {
        display: block !important;
    }
    /* 1. Geser Judul ke Kiri & Beri Ruang untuk Ikon Silang */
    .card-header-custom {
        padding: 20px 15px !important; /* Perkecil padding agar teks bisa lebih ke kiri */
    }

    .card-title-custom {
        font-size: 18px !important;
        padding-right: 40px !important; /* Supaya teks tidak menabrak ikon silang */
        display: block !important;
    }

    /* 2. Pastikan Ikon Silang tetap di pojok kanan */
    .btn-close-form {
        top: 12px !important;    /* Turunkan sedikit dari pojok atas */
        right: 15px !important;  /* Geser ke pojok kanan */
    }

   /* --- PERBAIKAN JARAK AGAR TIDAK MEPET --- */
    .mb-4.row, .mb-5.row {
        display: block !important; 
        /* Jangan pakai margin: 0, tapi kasih jarak bawah */
        margin-left: 0 !important;
        margin-right: 0 !important;
        margin-bottom: 20px !important; /* Memberi jarak antar blok input */
    }

    .form-label {
        width: 100% !important;
        padding-left: 0 !important; 
        text-align: left !important;
        margin-bottom: 8px !important; 
        display: block !important; /* Pastikan label jadi blok biar bisa punya margin-bottom */
    }

    .col-sm-8 {
        width: 100% !important;
        padding: 0 !important; 
    }
    .btn-green {
        margin-top: 15px !important; /* Jarak dari kotak input atasnya */
        
        /* CARA GESER KE KANAN */
        margin-left: 10px !important; /* Menambah jarak dari sisi kiri kartu */
        width: auto !important;       /* Lebar tombol mengikuti isi teks, tidak penuh lagi */
        padding: 10px 30px !important; /* Sesuaikan ukuran tombol agar tetap proporsional */
    }
    
}
    


    </style>
</head>
<body>

    <div class="sidebar">
        <div class="pt-4 px-4 pb-2">
            <div class="d-flex align-items-center mb-3">
                 <i class="fas fa-bars me-3 fs-4" id="closeSidebar" style="cursor:pointer;"></i>
                <span class="fw-bold fs-5">Dashboard</span>
            </div>
            <small class="text-uppercase opacity-50 fw-bold" style="font-size: 10px;">DAFTAR MENU</small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="/dashboard_guru"><i class="fas fa-home fa-fw me-3"></i> Dashboard</a>
            <a class="nav-link" href="/data_siswa"><i class="fas fa-user-graduate fa-fw me-3"></i> Data Siswa</a>
             <a class="nav-link" href="/data_wali_kelas"><i class="fas fa-user-tie fa-fw me-3"></i> Data Wali Kelas</a>
            <a class="nav-link active" href="/data_pelanggaran"><i class="fas fa-file-alt fa-fw me-3"></i> Data Pelanggaran</a>
            <a class="nav-link" href="/pelanggaran_siswa"><i class="fas fa-exclamation-triangle fa-fw me-3"></i> Pelanggaran Siswa</a>
            
            <div class="menu-item">
              <div class="menu-item"> <div class="nav-link" onclick="toggleSidebarMenu(this)">
        <i class="fas fa-comments fa-fw me-3"></i> Layanan Konseling 
        <i class="fas fa-chevron-down rotate-icon" style="font-size: 10px;"></i>
    </div>
    <ul class="submenu">
        <li><a href="{{ route('topik.index') }}">Topik Konseling</a></li>
        
        <li><a href="{{ route('guru.konseling.index') }}">Konseling</a></li>
        
        <li><a href="{{ route('guru.data_konseling') }}">Data Konseling</a></li>
    </ul>
</div>
            <div class="menu-item">
                <div class="nav-link" onclick="toggleSidebarMenu(this)">
                    <i class="fas fa-chart-bar fa-fw me-3"></i> Rekap 
                    <i class="fas fa-chevron-down rotate-icon" style="font-size: 10px;"></i>
                </div>
                <ul class="submenu">
                    <li><a href="{{ route('rekap.pelanggaran') }}">Rekap Pelanggaran</a></li>
                    <li><a href="{{ route('rekap.konseling') }}">Rekap Konseling</a></li>
                    
                </ul>
            </div>
        </nav>
    </div>

     <div class="main-content">
       <div class="header-top d-flex align-items-center " style="padding: 10px 15px; min-height: 60px;">
    <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
        <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
    </button>
            <div class="user-dropdown-container">
                <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu()">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #2E7D32; overflow: hidden; color: white;">
                        @if(Auth::guard('guru')->user() && Auth::guard('guru')->user()->Foto_Profil)
                            <img src="{{ asset('storage/profile/' . Auth::guard('guru')->user()->Foto_Profil) }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <span class="fw-medium text-secondary me-2">{{ Auth::guard('guru')->user()->Nama_Guru ?? 'Guru BK' }}</span>
                    <i class="fas fa-chevron-down text-secondary" style="font-size: 10px;"></i>
                </div>
                <div class="dropdown-box" id="userMenuBox">
                    <a href="/profile-guru" class="dropdown-item-custom"><i class="fas fa-user-circle"></i> Profile</a>
                    <form action="/logout" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="content-card">
            <a href="/data_pelanggaran?page={{ request('page', 1) }}&per_page={{ request('per_page', 10) }}" class="btn-close-form"><i class="fas fa-times"></i></a>
            
            <div class="card-header-custom">
                <h1 class="card-title-custom">Tambah Data Pelanggaran</h1>
            </div>
            
            <div class="form-container">
                <form action="/simpan_pelanggaran" method="POST">
                    @csrf 
                    
                    <input type="hidden" name="page" value="{{ request('page', 1) }}">
                    <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Jenis Pelanggaran</label>
                        <div class="col-sm-8">
                            <select name="jenis_pelanggaran" class="form-select" required>
                                <option value="" selected disabled hidden>Pilih Jenis Pelanggaran</option>
                                <option value="Akademik">Akademik</option>
                                <option value="Non Akademik">Non Akademik</option>
                                <option value="Sosial">Sosial</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Pelanggaran</label>
                        <div class="col-sm-8">
                            <input type="text" name="pelanggaran" class="form-control" placeholder="Masukkan nama pelanggaran" required>
                        </div>
                    </div>

                    <div class="mb-5 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Poin</label>
                        <div class="col-sm-8">
                            <input type="number" name="poin" class="form-control" placeholder="Masukkan poin" min="0" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-8">
                            <button type="submit" class="btn btn-green">Simpan Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
       // Fungsi bawaan kamu
    function toggleSidebarMenu(element) { element.parentElement.classList.toggle('menu-open'); }
    function toggleUserMenu() { document.getElementById('userMenuBox').classList.toggle('show'); }

  
    // 1. Fungsi Buka Sidebar (Menggunakan ID menuToggle sesuai HTML kamu)
const btnBuka = document.getElementById('menuToggle');
if (btnBuka) {
    btnBuka.addEventListener('click', function() {
        document.querySelector('.sidebar').classList.add('active');
    });
}

// 2. Fungsi Tutup Sidebar (Menggunakan ID closeSidebar)
const btnTutup = document.getElementById('closeSidebar');
if (btnTutup) {
    btnTutup.addEventListener('click', function() {
        document.querySelector('.sidebar').classList.remove('active');
    });
}

// 3. Klik di luar sidebar untuk menutup (Khusus tampilan HP)
document.addEventListener('click', function(e) {
    const sidebar = document.querySelector('.sidebar');
    const menuToggle = document.getElementById('menuToggle');
    
    if (window.innerWidth <= 768 && sidebar && menuToggle) {
        // Jika klik bukan di sidebar dan bukan di tombol buka
        if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    }
});
</script>
</body>
</html>