<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balas Konseling - Dashboard Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS ASLI DARI DASHBOARD KAKAK (TETAP 100% SERAGAM) */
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
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; }
        .welcome-text { font-size: 18px; font-weight: 500; color: #4a4a4a; }
        
        /* DROPDOWN USER (SESUAI DASHBOARD) */
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 140px; display: none; overflow: hidden; border: 1px solid #eee; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; transition: 0.2s; border: none; background: none; width: 100%; text-align: left; cursor: pointer; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 12px; color: #777; margin-right: 8px; }

        /* CSS KHUSUS AREA FORM BALAS (Disesuaikan agar rapi di dalam layout) */
        .content-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .info-box-siswa { background-color: #f8f9fa; border-left: 5px solid #2E7D32; border-radius: 12px; padding: 25px; }
        .btn-balas-simpan { 
            background-color: #2E7D32; color: white; border: none; padding: 12px 30px;
            border-radius: 6px; font-size: 14px; font-weight: 500; display: inline-flex;
            align-items: center; transition: 0.3s; cursor: pointer; text-decoration: none;
        }
        .btn-balas-simpan:hover { opacity: 0.9; transform: translateY(-1px); color: white; }

        /* Menghilangkan garis biru saat input diklik (fokus) */
.form-control:focus {
    border-color: #ced4da !important; /* Balikin ke warna abu-abu standar */
    box-shadow: none !important;      /* Menghilangkan bayangan biru (glow) */
    outline: 0 !important;           /* Menghilangkan garis luar bawaan browser */
}

/* Samakan dengan gaya halaman riwayat */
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
    color: #dc3545; 
    transform: scale(1.1); 
}

/* Pastikan card-nya relatif agar tombol tidak lari ke pojok layar */
.content-card { 
    position: relative; 
}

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
   /* Geser posisi tombol silang di HP */
    .btn-close-form {
        top: 12px !important;    /* Turunkan sedikit dari pojok atas */
        right: 15px !important;  /* Geser ke pojok kanan */
    }

    /* Kasih jarak di kanan judul agar teks nama siswa mengalah (pindah baris) */
    .content-card h4 {
        padding-right: 35px !important; 
        font-size: 18px !important;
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
            
            <div class="menu-item menu-open"> 
                <div class="nav-link" onclick="toggleSidebarMenu(this)">
                    <i class="fas fa-comments fa-fw me-3"></i> Layanan Konseling 
                    <i class="fas fa-chevron-down rotate-icon" style="font-size: 10px;"></i>
                </div>
                <ul class="submenu">
                    <li><a href="{{ route('topik.index') }}">Topik Konseling</a></li>
                    <li><a href="{{ route('guru.konseling.index') }}" style="color: white; font-weight: bold;">Konseling</a></li>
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
    <div class="user-dropdown-container ms-auto">
        <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu()">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; background-color: #2E7D32; overflow: hidden; color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                @if(Auth::guard('guru')->user() && Auth::guard('guru')->user()->Foto_Profil)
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
            <form action="/logout" method="POST" class="m-0">
                @csrf
                <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>
</div>

        <div class="container-fluid p-4">
            <div class="content-card">
                <a href="{{ route('guru.konseling.index') }}" class="btn-close-form"><i class="fas fa-times"></i></a>

    <div class="d-flex align-items-center mb-4">
        <h4 class="mb-0 fw-bold">Balas Konseling: {{ $konseling->siswa->Nama_Siswa }}</h4>
    </div>
                <div class="row">
                    <div class="col-md-5 mb-4">
                        <div class="info-box-siswa">
                            <h6 class="text-success fw-bold mb-4">Detail Laporan Siswa</h6>
                            <div class="mb-3">
                                <label class="text-muted small d-block">Topik Permasalahan</label>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 mt-1" style="border-radius: 50px;">
                                    {{ $konseling->topik->Nama_Topik ?? 'Umum' }}
                                </span>
                            </div>
                            <div class="mb-0">
                                <label class="text-muted small d-block mb-2">Isi Peristiwa / Konseling</label>
                                <div class="p-3 bg-white rounded-3 border" style="font-style: italic; color: #555; line-height: 1.6; font-size: 14px;">
                                    "{{ $konseling->Peristiwa }}"
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <form action="{{ route('guru.konseling.update', $konseling->Id_Konseling) }}" method="POST">
                            @csrf
                            @method('PUT')

                              <div class="mb-4">
    <label class="fw-bold mb-2">Respon Guru :</label>
    <textarea name="Respon_Guru" class="form-control" rows="3" placeholder="Isi ini jika ingin memberikan respon awal atau memanggil siswa..."></textarea>
</div>

                         <div class="mb-3">
    <label class="fw-bold mb-2">Penyelesaian :</label>
    <textarea name="Penyelesaian" class="form-control" rows="6" placeholder="Isi ini jika sudah dilakukan/ ditemukan penyelesaian..." style="border-radius: 10px; border: 1px solid #ced4da;"></textarea>
</div>

<div class="mb-4">
    <label class="fw-bold mb-2">Keterangan :</label>
    <textarea name="Keterangan" class="form-control" rows="3" placeholder="Tuliskan keterangan tambahan..." style="border-radius: 10px; border: 1px solid #ced4da;"></textarea>
</div>

                           <div class="text-end mt-4">
    <button type="submit" class="btn-balas-simpan">
        Kirim Balasan
    </button>
</div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebarMenu(element) { 
            element.parentElement.classList.toggle('menu-open'); 
        }

        function toggleUserMenu() { 
            const menuBox = document.getElementById('userMenuBox');
            if(menuBox) menuBox.classList.toggle('show');
        }

        window.onclick = function(e) { 
            if (!e.target.closest('.user-dropdown-container')) { 
                const menu = document.getElementById('userMenuBox');
                if (menu && menu.classList.contains('show')) {
                    menu.classList.remove('show');
                }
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