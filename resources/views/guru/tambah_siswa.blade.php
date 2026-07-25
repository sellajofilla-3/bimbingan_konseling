<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* SINKRONISASI CSS DENGAN HALAMAN DATA SISWA */
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        /* SIDEBAR - DISESUAIKAN DENGAN DATA SISWA */
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1100; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover { background-color: rgba(255, 255, 255, 0.15); color: white; }
        
        .submenu { list-style: none; padding-left: 55px; display: none; margin-bottom: 5px; }
        .submenu li a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; display: block; padding: 5px 0; transition: 0.3s; }
        .submenu li a:hover { color: white; }
        
        .rotate-icon { transition: 0.3s; margin-left: auto; }
        .menu-open .rotate-icon { transform: rotate(180deg); }
        .menu-open .submenu { display: block; }

        /* MAIN CONTENT */
        .main-content { margin-left: 250px; }
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; min-height: 70px; }
        
        /* DROPDOWN USER - DISESUAIKAN DENGAN DATA SISWA */
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 130px; display: none; overflow: hidden; border: 1px solid #eee; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; border: none; background: none; width: 100%; text-align: left; transition: 0.2s; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 12px; color: #777; margin-right: 8px; }

        /* FORM CARD STYLE */
        .content-card { background: white; border-radius: 10px; padding: 0; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; position: relative; }
        .card-header-custom { padding: 25px 30px; border-bottom: 1px solid #eee; }
        .form-container { padding: 40px 60px; }
        .form-label { font-weight: 600; color: #333; font-size: 15px; }
        
        /* --- CSS TOMBOL DISESUAIKAN DENGAN DATA PELANGGARAN --- */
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

        .btn-green:focus {
            box-shadow: none;
            color: white;
        }
        
        .btn-close-form { position: absolute; top: 25px; right: 30px; font-size: 22px; color: #888; text-decoration: none; transition: 0.3s; z-index: 10; }
        .btn-close-form:hover { color: #dc3545; transform: scale(1.1); }
        
        .form-control:focus, .form-select:focus { border-color: #dee2e6; box-shadow: none; outline: 0; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="pt-4 px-4 pb-2">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-bars me-3 fs-4"></i>
                <span class="fw-bold fs-5">Dashboard</span>
            </div>
            <small class="text-uppercase opacity-50 fw-bold" style="font-size: 10px;">DAFTAR MENU</small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="/dashboard_guru"><i class="fas fa-home me-3"></i> Dashboard</a>
            <a class="nav-link" href="/data_siswa"><i class="fas fa-user-graduate me-3"></i> Data Siswa</a>
             <a class="nav-link" href="/data_wali_kelas"><i class="fas fa-user-tie me-3"></i> Data Wali Kelas</a>
            <a class="nav-link" href="/data_pelanggaran"><i class="fas fa-file-alt me-3"></i> Data Pelanggaran</a>
            <a class="nav-link" href="/pelanggaran_siswa"><i class="fas fa-exclamation-triangle me-3"></i> Pelanggaran Siswa</a>
            
          <div class="menu-item"> <div class="nav-link" onclick="toggleSidebarMenu(this)">
        <i class="fas fa-comments me-3"></i> Layanan Konseling 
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
                    <i class="fas fa-chart-bar me-3"></i> Rekap 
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
        <div class="header-top">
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
            <a href="/data_siswa?page={{ $page }}" class="btn-close-form"><i class="fas fa-times"></i></a>
            
            <div class="card-header-custom">
                <h1 style="font-size: 22px; font-weight: bold; margin: 0; color: #333;">Tambah Data Siswa</h1>
            </div>
            
            <div class="form-container">
                <form action="/simpan_siswa" method="POST">
                    @csrf 
                    
                    <input type="hidden" name="page" value="{{ $page }}">
                    
                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label ps-lg-5">Nama Siswa</label>
                        <div class="col-sm-8">
                            <input type="text" name="nama_siswa" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label ps-lg-5">NISN</label>
                        <div class="col-sm-8">
                            <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN" required>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label ps-lg-5">Kelas</label>
                        <div class="col-sm-8">
                            <input type="text" name="kelas" class="form-control" placeholder="Contoh: VII B" required>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label ps-lg-5">Jenis Kelamin</label>
                        <div class="col-sm-8">
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-5 row align-items-center">
                        <label class="col-sm-3 form-label ps-lg-5">Tanggal Lahir</label>
                        <div class="col-sm-8">
                            <input type="date" name="tanggal_lahir" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-8 text-start">
                            <button type="submit" class="btn btn-green">Simpan Data</button>
                        </div>
                    </div>
                </form>
            </div>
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
    </script>
</body>
</html>