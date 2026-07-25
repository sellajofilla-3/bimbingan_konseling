<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Topik Konseling - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover { background-color: rgba(255, 255, 255, 0.15); color: white; }
        .submenu { list-style: none; padding-left: 55px; display: none; margin-bottom: 5px; }
        .submenu li a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; display: block; padding: 5px 0; transition: 0.3s; }
        .submenu li a:hover { color: white; }
        .rotate-icon { transition: 0.3s; margin-left: auto; }
        .menu-open .rotate-icon { transform: rotate(180deg); }
        .menu-open .submenu { display: block; }
        .main-content { margin-left: 250px; }
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; min-height: 70px; }
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 130px; display: none; overflow: hidden; border: 1px solid #eee; z-index: 1001; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; border: none; background: none; width: 100%; text-align: left; transition: 0.2s; cursor: pointer; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 12px; color: #777; margin-right: 8px; }
        .content-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; }
        .table-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 10px; }
        .btn-green { background-color: #2E7D32; color: white; border: none; font-size: 14px; padding: 10px 25px; transition: 0.3s; border-radius: 4px; text-decoration: none; display: inline-block; font-weight: 600; }
        .btn-green:hover { background-color: #388E3C; color: white; transform: translateY(-1px); }
        .form-label { font-weight: 600; color: #444; font-size: 14px; }
        .form-control { background-color: #f8f9fa; border: 1px solid #eee; padding: 10px 15px; font-size: 14px; color: #333; }
        .form-control:focus { outline: none !important; box-shadow: none !important; background-color: #fff; border-color: #ced4da; } 
        .whatsapp-box { background: #f1f8e9; border: 1px dashed #2E7D32; border-radius: 10px; padding: 20px; margin-top: 30px; }

              /* --- KODE KHUSUS TAMPILAN HP (RESPONSIF) --- */
@media (max-width: 768px) {
    .sidebar {
        left: -250px; /* Sembunyikan sidebar ke kiri luar layar */
        transition: 0.3s;
    }

   .sidebar.active {
    left: 0 !important; /* Gunakan !important agar pasti menang */
}

    .main-content {
        margin-left: 0 !important; /* Hilangkan margin kiri agar konten penuh ke layar */
    }

    .header-top {
        padding: 10px 15px;
        justify-content: space-between; /* Agar tombol menu dan profil berjauhan */
    }

    .content-card {
        margin: 10px;
        padding: 15px; /* Perkecil padding kartu agar muat di layar sempit */
    }

    .table-title {
        font-size: 20px;
    }

    /* Merapikan filter show entries dan search agar tidak tumpuk */
    .d-flex.justify-content-between.align-items-center.mb-3 {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 10px;
    }

    .search-input {
        width: 100% !important;
        margin-left: 0 !important;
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
            <a class="nav-link" href="/data_pelanggaran"><i class="fas fa-file-alt fa-fw me-3"></i> Data Pelanggaran</a>
            <a class="nav-link" href="/pelanggaran_siswa"><i class="fas fa-exclamation-triangle fa-fw me-3"></i> Pelanggaran Siswa</a>
            
          <div class="menu-item menu-open"> <div class="nav-link" onclick="toggleSidebarMenu(this)">
        <i class="fas fa-comments fa-fw me-3"></i> Layanan Konseling 
        <i class="fas fa-chevron-down rotate-icon" style="font-size: 10px;"></i>
    </div>
    <ul class="submenu">
        <li><a href="{{ route('topik.index') }}"style="color: white; font-weight: bold;">Topik Konseling</a></li>
        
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
       <div class="header-top d-flex align-items-center" style="padding: 10px 15px; min-height: 60px;">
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
                    <a href="/profile-guru" class="dropdown-item-custom">
                        <i class="fas fa-user-circle"></i> Profile
                    </a>
                    <form action="/logout" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item-custom w-100">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="content-card">
            @if($topiks->count() > 0)
                <div class="table-title">Daftar Layanan Konseling</div>
                <p class="text-muted small mb-4">Berikut adalah topik layanan aktif yang dapat dipilih oleh siswa.</p>
            @else
                <div class="table-title">Input Topik Konseling</div>
                <p class="text-muted small mb-4">Silahkan masukkan topik yang tersedia untuk layanan konseling siswa.</p>
            @endif
            
            <hr class="mb-4">

            @if(session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: "{{ session('success') }}",
                            showConfirmButton: false,
                            timer: 2000
                        });
                    });
                </script>
            @endif

            @if(session('error'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: "{{ session('error') }}",
                            showConfirmButton: false,
                            timer: 2000
                        });
                    });
                </script>
            @endif

            @if($topiks->count() > 0)
                <div class="row">
                    <div class="col-md-9">
                        <table class="table table-bordered table-hover shadow-sm">
                            <thead class="table-light">
                                <tr class="text-secondary">
                                    <th width="60" class="text-center">No</th>
                                    <th>Topik Konseling</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topiks as $index => $t)
                                <tr>
                                    <td class="text-center fw-bold text-secondary">{{ $index + 1 }}</td>
                                    <td>{{ $t->Nama_Topik }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <form action="{{ route('topik.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            @for ($i = 1; $i <= 5; $i++)
                            <div class="mb-3 row align-items-center">
                                <label class="col-sm-4 form-label">Topik Konseling ({{ $i }})</label>
                                <div class="col-sm-8">
                                    <input type="text" name="topik_{{ $i }}" 
                                           class="form-control" 
                                           placeholder="Masukkan topik ke-{{ $i }}..." required>
                                </div>
                            </div>
                            @endfor
                            <div class="mt-4 pt-2">
                                <button type="submit" class="btn-green">
                                    <i class="fas fa-save me-2"></i> Simpan Layanan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebarMenu(element) { 
            element.parentElement.classList.toggle('menu-open'); 
        }
        function toggleUserMenu() { 
            document.getElementById('userMenuBox').classList.toggle('show'); 
        }
        window.onclick = function(e) { 
            if (!e.target.closest('.user-dropdown-container')) { 
                const box = document.getElementById('userMenuBox');
                if(box) box.classList.remove('show'); 
            } 
        }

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