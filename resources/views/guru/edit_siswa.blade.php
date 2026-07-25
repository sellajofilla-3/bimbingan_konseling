<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS SIDEBAR & HEADER DARI KODE TAMBAH SISWA */
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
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
        .main-content { margin-left: 250px; }
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; min-height: 70px; }
        
        /* PERBAIKAN DROPDOWN USER AGAR RAPI SEPERTI DATA SISWA */
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 130px; display: none; overflow: hidden; border: 1px solid #eee; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; border: none; background: none; width: 100%; text-align: left; transition: 0.2s; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 12px; color: #777; margin-right: 8px; }

        /* KONTEN EDIT & CUSTOM INPUT */
        .content-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; }
        .form-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 25px; }
        
        /* HILANGKAN WARNA BIRU SAAT KLIK */
        .form-control:focus, .form-select:focus {
            border-color: #ced4da;
            box-shadow: none;
            outline: none;
        }

        /* HILANGKAN DROPDOWN/SPINNER PADA NISN */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }

        .btn-green { background-color: #2E7D32; color: white; border: none; padding: 10px 20px; border-radius: 5px; transition: 0.3s; text-decoration: none; }
        .btn-green:hover { background-color: #388E3C; color: white; }
        .btn-secondary { background-color: #6c757d; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; border: none; }
        .btn-secondary:hover { background-color: #5a6268; color: white; }

        /* CSS untuk ikon silang (X) */
.content-card { 
    position: relative; /* Wajib ada agar ikon silang menempel di kartu ini */
}

.btn-close-form { 
    position: absolute; 
    top: 25px; 
    right: 30px; 
    font-size: 22px; 
    color: #888; 
    text-decoration: none; 
    transition: 0.3s; 
    z-index: 10; 
}

.btn-close-form:hover { 
    color: #dc3545; /* Warna berubah merah saat kursor di atasnya */
    transform: scale(1.1); 
}

        /* --- PERBAIKAN RESPONSIVE HP --- */
@media (max-width: 768px) {
    .sidebar {
        left: -250px; /* Sembunyikan sidebar di HP */
        transition: 0.3s;
        z-index: 1200; /* Pastikan di atas segalanya */
    }

    .sidebar.active {
        left: 0; /* Munculkan saat tombol diklik */
    }

    .main-content {
        margin-left: 0 !important; /* Hilangkan jarak kiri di HP */
        width: 100%;
    }

    .header-top {
        justify-content: space-between !important; /* Agar tombol hamburger di kiri */
        padding: 10px 15px;
    }

    .content-card {
        margin: 10px;
        padding: 15px;
    }

    /* Paksa tombol hamburger muncul di HP */
    #menuToggle {
        display: block !important;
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
            <a class="nav-link active" href="/data_siswa"><i class="fas fa-user-graduate fa-fw me-3"></i> Data Siswa</a>
             <a class="nav-link" href="/data_wali_kelas"><i class="fas fa-user-tie fa-fw me-3"></i> Data Wali Kelas</a>
            <a class="nav-link" href="/data_pelanggaran"><i class="fas fa-file-alt fa-fw me-3"></i> Data Pelanggaran</a>
            <a class="nav-link" href="/pelanggaran_siswa"><i class="fas fa-exclamation-triangle fa-fw me-3"></i> Pelanggaran Siswa</a>
            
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
       <div class="header-top d-flex align-items-center" style="padding: 10px 15px; min-height: 60px;">
    <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
        <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
    </button>
            <div class="user-dropdown-container">
                <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu()">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #2E7D32; overflow: hidden; color: white;">
                        @if(Auth::guard('guru')->check() && Auth::guard('guru')->user()->Foto_Profil)
                            <img src="{{ asset('storage/profile/' . Auth::guard('guru')->user()->Foto_Profil) }}?v={{ time() }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <span class="fw-medium text-secondary me-2">{{ Auth::guard('guru')->user()->Nama_Guru ?? 'Guru BK' }}</span>
                    <i class="fas fa-chevron-down text-secondary" style="font-size: 10px;"></i>
                </div>
                <div class="dropdown-box" id="userMenuBox">
                    <a href="/profile-guru" class="dropdown-item-custom"><i class="fas fa-user-circle"></i> Profile</a>
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="content-card">
            <a href="{{ route('siswa.index') }}" class="btn-close-form"><i class="fas fa-times"></i></a>
            <div class="form-title">Edit Data Siswa</div>

            <form action="/update_siswa" method="POST">
                @csrf
                <input type="hidden" name="page" value="{{ request('page') }}">
                <input type="hidden" name="Id" value="{{ $siswa->Id_Siswa }}">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Siswa</label>
                        <input type="text" name="nama_siswa" class="form-control" value="{{ $siswa->Nama_Siswa }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">NISN</label>
                        <input type="number" name="nisn" class="form-control" value="{{ $siswa->NISN }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kelas</label>
                        <input type="text" name="kelas" class="form-control" value="{{ $siswa->Kelas }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="Laki-laki" {{ $siswa->Jenis_Kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ $siswa->Jenis_Kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Lahir</label>
                        @php 
                            $rawDate = $siswa->Tanggal_lahir ?? $siswa->Tanggal_Lahir ?? '';
                            $formattedDate = $rawDate ? date('Y-m-d', strtotime($rawDate)) : '';
                        @endphp
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ $formattedDate }}" required>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-green">
                       Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebarMenu(element) { element.parentElement.classList.toggle('menu-open'); }
        function toggleUserMenu() { document.getElementById('userMenuBox').classList.toggle('show'); }
        window.onclick = function(e) { 
            if (!e.target.closest('.user-dropdown-container')) { 
                const menu = document.getElementById('userMenuBox');
                if(menu) menu.classList.remove('show'); 
            } 
        }

        // Ambil elemen untuk sidebar mobile
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.sidebar');

  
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
        
        // Logika dropdown profil kamu yang sudah ada
        if (!e.target.closest('.user-dropdown-container')) { 
            const box = document.getElementById('userMenuBox');
            if(box) box.classList.remove('show'); 
        } 
    </script>
</body>
</html>