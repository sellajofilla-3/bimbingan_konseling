<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS ASLI KAKAK (TETAP 100%) */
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
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; }
        .welcome-text { font-size: 18px; font-weight: 500; color: #4a4a4a; }
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 140px; display: none; overflow: hidden; border: 1px solid #eee; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; transition: 0.2s; border: none; background: none; width: 100%; text-align: left; cursor: pointer; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 12px; color: #777; margin-right: 8px; }
        .stat-card { background: white; border-radius: 10px; padding: 20px; display: flex; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-bottom: 4px solid #2E7D32; }
        .stat-icon { width: 50px; height: 50px; background: #e8f5e9; color: #2E7D32; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-right: 15px; }
        .chart-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; min-height: 480px; }
        .chart-area { position: relative; height: 250px; margin-left: 30px; border-bottom: 1px solid #ccc; background-image: linear-gradient(#eee 1.1px, transparent 1.1px); background-size: 100% 50px; }
        .y-axis { position: absolute; left: -30px; height: 100%; display: flex; flex-direction: column-reverse; justify-content: space-between; font-size: 10px; color: #999; padding-bottom: 5px; }
        .chart-wrapper { display: flex; align-items: flex-end; justify-content: space-around; height: 100%; position: relative; z-index: 2; }
        .bar-group { display: flex; flex-direction: column; align-items: center; width: 60px; }
        .bar { width: 35px; background: #2E7D32; border-radius: 4px 4px 0 0; }
        .bar-label { font-size: 9px; text-align: center; margin-top: 10px; color: #333; font-weight: 500; white-space: nowrap; position: absolute; bottom: -25px; }
        
        /* VIOLATION-TITLE FIX */
        .violation-item { margin-bottom: 22px; }
        .violation-title { 
            font-size: 13px; color: #333; font-weight: 500; display: block; 
            margin-bottom: 8px; margin-left: 35px; line-height: 1.5;
            max-width: 80%; word-wrap: break-word; overflow-wrap: break-word;
        }

        .progress-row { display: flex; align-items: center; }
        .q-tag { font-size: 12px; color: #adb5bd; width: 30px; }
        .progress { flex-grow: 1; background-color: #a3cfbb !important; height: 16px !important; border-radius: 4px; }
        .progress-bar { background-color: #2E7D32 !important; }
        .score-label { width: 30px; text-align: right; font-size: 13px; font-weight: bold; margin-left: 10px; color: #333; }
        .form-select:focus { border-color: #dee2e6 !important; box-shadow: none !important; outline: 0 !important; }

        /* --- KODE KHUSUS TAMPILAN HP --- */
@media (max-width: 768px) {
    /* Merapikan Card Putih Profil */
    .profile-card { /* Sesuaikan dengan class card profil Kakak */
        width: 90% !important;
        margin: 20px auto !important;
        padding: 20px !important;
        border-radius: 15px !important;
    }

    /* Merapikan Foto Profil Besar */
    .profile-image-large { 
        width: 120px !important;
        height: 120px !important;
    }

    /* Merapikan Tombol Simpan agar Full Width di HP */
    .btn-save {
        width: 100% !important;
        padding: 12px !important;
    }
}

/* --- PERBAIKAN TAMPILAN HP (RESPONSIF) --- */
@media (max-width: 768px) {
    .sidebar {
        left: -250px; /* Sembunyikan sidebar di HP secara default */
        transition: 0.3s;
    }
    
    .sidebar.active {
        left: 0; /* Munculkan jika tombol menu diklik */
    }

    .main-content {
        margin-left: 0 !important; /* Hilangkan jarak kiri di HP */
        width: 100%;
    }

    .welcome-text {
        font-size: 14px; /* Kecilkan teks selamat datang di HP */
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Membuat Card Statistik jadi 1 kolom di HP */
    .col-md-4, .col-md-6 {
        width: 100% !important;
    }
    
    .stat-card {
        margin-bottom: 10px;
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
            <a class="nav-link active" href="/dashboard_guru"><i class="fas fa-home fa-fw me-3"></i> Dashboard</a>
            <a class="nav-link" href="/data_siswa"><i class="fas fa-user-graduate fa-fw me-3"></i> Data Siswa</a>
            <a class="nav-link" href="/data_wali_kelas"><i class="fas fa-user-tie fa-fw me-3"></i> Data Wali Kelas</a>
            <a class="nav-link" href="/data_pelanggaran"><i class="fas fa-file-alt fa-fw me-3"></i> Data Pelanggaran</a>
            <a class="nav-link" href="/pelanggaran_siswa"><i class="fas fa-exclamation-triangle fa-fw me-3"></i> Pelanggaran Siswa</a>
            
          <div class="menu-item"> 
            <div class="nav-link" onclick="toggleSidebarMenu(this)">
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
        <div class="header-top">
            <div class="welcome-text d-none d-md-block">Selamat datang di Layanan Konseling MTS Ma'arif 02 Kotagajah</div>
    <button class="btn d-md-none border-0 p-0 me-2" id="menuToggle" style="z-index: 1001;">
        <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
    </button>
    
            <div class="user-dropdown-container" style="flex-shrink: 0;">
                <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu()">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; background-color: #2E7D32; overflow: hidden; color: white;; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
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
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
                        <div>
                            <p class="text-secondary small mb-1">Total Pelanggaran</p>
                            <h4 class="fw-bold mb-0">{{ $totalKasus }} Kasus</h4>
                            <small class="text-muted" style="font-size: 10px;">Tahun: {{ $tahunTerpilih }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-user-slash"></i></div>
                        <div>
                            <p class="text-secondary small mb-1">Siswa Melanggar</p>
                            <h4 class="fw-bold mb-0">{{ $siswaMelanggar }} Siswa</h4>
                            <small class="text-muted" style="font-size: 10px;">Tahun: {{ $tahunTerpilih }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div>
                            <p class="text-secondary small mb-1">Siswa Konseling</p>
                            <h4 class="fw-bold mb-0">{{ $siswaKonseling }} Siswa</h4>
                            <small class="text-muted" style="font-size: 10px;">Tahun: {{ $tahunTerpilih }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="chart-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h6 class="fw-bold mb-0">Grafik Konseling</h6>
        <form action="/dashboard_guru" method="GET" class="m-0">
            <select name="tahun_ajaran" class="form-select form-select-sm" style="width: 130px;" onchange="this.form.submit()">
                @foreach($listTahun as $thn)
                    <option value="{{ $thn }}" {{ $tahunTerpilih == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @php 
        $labels = [
            1 => 'Pelecehan Seksual', 
            2 => 'Bullying', 
            3 => 'Keluarga', 
            4 => 'Perencanaan Karier', 
            5 => 'Akademik'
        ]; 
    @endphp

    @foreach($labels as $id => $name)
        @php 
            $count = $dataGrafikKonseling[$id] ?? 0;
            // Kita asumsikan max bar adalah 100 kasus, kalau lebih tetap full
            $percentage = min($count, 100); 
        @endphp
        <div class="violation-item">
            <span class="violation-title">{{ $name }}</span>
            <div class="progress-row">
                <span class="q-tag">Q{{ $loop->iteration }}</span>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ $percentage }}%"></div>
                </div>
                <span class="score-label">{{ $count }}</span>
            </div>
        </div>
@endforeach
</div> </div> 
                <div class="col-md-6">
                    <div class="chart-container">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-bold mb-0">Grafik Pelanggaran</h6>
                            <form action="/dashboard_guru" method="GET" class="m-0">
                                <select name="tahun_ajaran" class="form-select form-select-sm" style="width: 130px;" onchange="this.form.submit()">
                                    @foreach($listTahun as $thn)
                                        <option value="{{ $thn }}" {{ $tahunTerpilih == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                        
                        @forelse($dataGrafikPelanggaran as $key => $gp)
                        <div class="violation-item">
                            <span class="violation-title">{{ $gp->dataPelanggaran->Pelanggaran ?? 'Pelanggaran Tidak Diketahui' }}</span>
                            <div class="progress-row">
                                <span class="q-tag">Q{{ $key + 1 }}</span> <div class="progress">
                                    <div class="progress-bar" style="width: {{ min($gp->total, 100) }}%"></div>
                                </div>
                                <span class="score-label">{{ $gp->total }}</span>
                            </div>
                        </div>
                        @empty
                            <p class="text-center text-secondary mt-5">Tidak ada data pelanggaran</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

 <script>
 // 1. Tombol untuk BUKA (yang warna hijau di luar)
document.getElementById('menuToggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.add('active');
});

// 2. Tombol untuk TUTUP (yang warna putih di DALAM sidebar)
document.getElementById('closeSidebar').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.remove('active');
});

// 3. Klik di mana saja buat nutup (biar gak error)
document.addEventListener('click', function(e) {
    const sidebar = document.querySelector('.sidebar');
    const menuToggle = document.getElementById('menuToggle');
    const closeBtn = document.getElementById('closeSidebar');
    
    if (window.innerWidth <= 768) {
        // Kalau yang diklik bukan sidebar, bukan tombol buka, dan bukan tombol tutup
        if (!sidebar.contains(e.target) && !menuToggle.contains(e.target) && e.target !== closeBtn) {
            sidebar.classList.remove('active');
        }
    }
});

// 3. Fungsi Klik di Mana Saja (Untuk Menutup Sidebar di HP)
document.addEventListener('click', function(e) {
    // Jika klik BUKAN di sidebar dan BUKAN di tombol menu
    if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
        if (sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
            icon.style.setProperty('color', '#2E7D32', 'important'); // Balik ke hijau
        }
    }
});

// 4. Fungsi Dropdown Submenu (Layanan Konseling & Rekap)
function toggleSidebarMenu(element) { 
    element.parentElement.classList.toggle('menu-open'); 
}

// 5. Fungsi Dropdown Profil (Pojok Kanan Atas)
function toggleUserMenu() { 
    const menuBox = document.getElementById('userMenuBox');
    if(menuBox) menuBox.classList.toggle('show');
}

// Tutup menu profil jika klik luar
window.addEventListener('click', function(e) {
    if (!e.target.closest('.user-dropdown-container')) {
        const menu = document.getElementById('userMenuBox');
        if (menu) menu.classList.remove('show');
    }
});

    // 4. KLIK DI LUAR UNTUK TUTUP MENU PROFIL
    window.onclick = function(e) { 
        if (!e.target.closest('.user-dropdown-container')) { 
            const menu = document.getElementById('userMenuBox');
            if (menu && menu.classList.contains('show')) {
                menu.classList.remove('show');
            }
        } 
    }

    // 5. FUNGSI PREVIEW FOTO PROFIL (Khusus halaman profil)
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const fileName = document.getElementById('fileNameDisplay');
            if(fileName) fileName.textContent = input.files[0].name;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('previewContainer');
                if(preview) {
                    preview.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
</body>
</html>