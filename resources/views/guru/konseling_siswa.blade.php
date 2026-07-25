<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Konseling - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* CSS ASLI KAKAK - TETAP KONSISTEN */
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
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 130px; display: none; overflow: hidden; border: 1px solid #eee; }
        .dropdown-box.show { display: block; }
        /* Update CSS Dropdown agar tidak rapat */
.dropdown-item-custom { 
    padding: 10px 15px; 
    font-size: 13px; 
    color: #444; 
    display: flex; 
    align-items: center; 
    text-decoration: none; 
    transition: 0.2s; 
    border: none; 
    background: none; 
    width: 100%; 
    text-align: left; 
    cursor: pointer; 
}

.dropdown-item-custom i { 
    width: 20px;       /* Ini kuncinya: memberi ruang tetap untuk ikon */
    font-size: 14px; 
    color: #777; 
    margin-right: 10px; /* Jarak antara ikon dan tulisan */
}

.dropdown-item-custom:hover { 
    background: #f8f9fa; 
    color: #2E7D32; 
}

        /* CONTENT STYLE */
        .content-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; }
        .table-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 25px; }
        
        /* TABLE STYLE - MENYESUAIKAN GAMBARAN SEBELUMNYA */
        .table thead th { background-color: #ffffff; color: #333; border: 1px solid #dee2e6; font-weight: 600; text-align: center; font-size: 14px; padding: 12px; }
        .table tbody td { vertical-align: middle; text-align: center; font-size: 14px; padding: 12px; border: 1px solid #dee2e6; background-color: #ffffff; }
        
      /* GANTI .badge-pending KAKAK DENGAN INI */
.badge-menunggu { 
    background-color: #fff3cd; 
    color: #856404; 
    border: 1px solid #ffeeba; 
    padding: 5px 12px; 
    border-radius: 50px; 
    font-size: 12px; 
    display: inline-block;
}

.badge-success { 
    background-color: #d4edda; 
    color: #155724; 
    border: 1px solid #c3e6cb; 
    padding: 5px 12px; 
    border-radius: 50px; 
    font-size: 12px; 
    display: inline-block;
}
.btn-balas { 
    background-color: #2E7D32; 
    color: white; 
    border: none; 
    padding: 8px 15px; 
    border-radius: 4px; 
    font-size: 13px; 
    text-decoration: none; 
    display: inline-flex;
    align-items: center;
    transition: 0.3s; 
    cursor: pointer;
}

/* Tambahkan ini di bawah .badge-success Kakak */
.badge-diproses { 
    background-color: #e0f7fa; /* Biru muda yang soft */
    color: #006064;           /* Tulisan biru gelap */
    border: 1px solid #b2ebf2; 
    padding: 5px 12px; 
    border-radius: 50px; 
    font-size: 12px; 
    display: inline-block;
    min-width: 85px;          /* Supaya lebar ovalnya mirip dengan 'Menunggu' */
    text-align: center;
}

/* Supaya 'Menunggu' dan 'Selesai' juga punya lebar minimal yang sama */
.badge-menunggu, .badge-success {
    min-width: 85px;
    text-align: center;
}

/* PAS KURSOR DIARAHIN (HOVER) - MUNCUL PUTIH TIPIS */
.btn-balas:hover { 
    /* Kita pakai linear-gradient supaya warna hijaunya ketimpa putih tipis */
    background-image: linear-gradient(rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.2));
    background-color: #2E7D32; 
    color: white; 
    transform: translateY(-1px); 
}

/* PAS DIKLIK (ACTIVE) - TETAP HIJAU (Gak berubah apa-apa) */
.btn-balas:active { 
    background-color: #2E7D32 !important; 
    background-image: none !important;
    color: white !important;
    transform: translateY(0); /* Balik ke posisi semula pas ditekan */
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
      .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 15px;
    }

    .table {
        min-width: 600px; /* Memaksa tabel punya lebar minimal agar tidak sempit */
    }

    /* Mencegah teks (Nama, Tanggal, dll) melakukan wrap/enter ke bawah */
    .table th, .table td {
        white-space: nowrap !important; 
        vertical-align: middle;
        font-size: 13px; /* Sedikit dikecilkan agar proporsional di HP */
        padding: 10px 8px !important;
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
            <div class="menu-item">
               
            <div class="menu-item menu-open"> <div class="nav-link" onclick="toggleSidebarMenu(this)">
        <i class="fas fa-comments fa-fw me-3"></i> Layanan Konseling 
        <i class="fas fa-chevron-down rotate-icon" style="font-size: 10px;"></i>
    </div>
    <ul class="submenu">
        <li><a href="{{ route('topik.index') }}">Topik Konseling</a></li>
        
        <li><a href="{{ route('guru.konseling.index') }}"style="color: white; font-weight: bold;">Konseling</a></li>
        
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
        <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form>
</div>
            </div>
        </div>

        <div class="content-card">
            <div class="table-title">Daftar Konseling Siswa</div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="50">NO</th>
                            <th>Tanggal</th>
                            <th>Nama Siswa</th>
                            <th>Topik</th>
                            <th>Status</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($konselings as $index => $item)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>{{ date('d/m/Y', strtotime($item->Tanggal)) }}</td>
    <td class="text-start">
        <span>{{ $item->siswa->Nama_Siswa }}</span>
    </td>
    <td>{{ $item->topik->Nama_Topik ?? 'Topik Tidak Ditemukan' }}</td>
    
   <td>
    @if($item->Status == 'Menunggu' || $item->Status == 'Pending')
        <span class="badge-menunggu">Menunggu</span>
    @elseif($item->Status == 'Selesai')
        <span class="badge-success">Selesai</span>
    @elseif($item->Status == 'Diproses')
        {{-- Sekarang pakai class yang baru kita buat tadi --}}
        <span class="badge-diproses">Diproses</span>
    @else
        <span class="badge bg-secondary text-white px-3 py-1" style="border-radius: 50px; font-size: 12px;">
            {{ $item->Status }}
        </span>
    @endif
</td>

    <td>
        @if($item->Status != 'Selesai')
            <a href="{{ route('guru.konseling.balas', $item->Id_Konseling) }}" class="btn-balas">
                <i class="fas fa-reply me-1"></i> Balas
            </a>
        @else
            <span class="text-muted small">
                <i class="fas fa-check-double text-success"></i> Terbalas
            </span>
        @endif
    </td>
</tr>
@empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada konseling dari siswa.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebarMenu(element) { element.parentElement.classList.toggle('menu-open'); }
        function toggleUserMenu() { document.getElementById('userMenuBox').classList.toggle('show'); }
        window.onclick = function(e) { 
            if (!e.target.closest('.user-dropdown-container')) { 
                const menu = document.getElementById('userMenuBox');
                if(menu) menu.classList.remove('show'); 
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