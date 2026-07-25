<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Profile - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        /* SIDEBAR - Identik dengan Dashboard */
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; }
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
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; }
        
        /* USER DROPDOWN */
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 130px; display: none; overflow: hidden; border: 1px solid #eee; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; border: none; background: none; width: 100%; text-align: left; transition: 0.2s; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 12px; color: #777; margin-right: 8px; }

        /* BOX PROFILE - KOTAK */
        .profile-container { background: white; border-radius: 0; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); max-width: 900px; margin: 40px auto; text-align: center; position: relative; }
        
        /* PERBAIKAN: Border ditipiskan menjadi 1px */
        .avatar-circle { width: 120px; height: 120px; border: 1px solid #2E7D32; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; overflow: hidden; background-color: #f8f9fa; }
        
        .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }
        .avatar-circle i { font-size: 60px; color: #2E7D32; }
        .profile-name { font-size: 22px; font-weight: bold; color: #333; margin-bottom: 30px; }
        
        /* TOMBOL SILANG (X) */
        .btn-close-profile { position: absolute; top: 20px; right: 25px; font-size: 24px; color: #888; text-decoration: none; transition: 0.3s; }
        .btn-close-profile:hover { color: #dc3545; transform: scale(1.1); }

        /* UPLOAD BOX - KOTAK */
        .upload-box { background: #f8f9fa; padding: 25px; border-radius: 0; text-align: left; }
        .input-group-custom { display: flex; background: white; border: 1px solid #2E7D32; border-radius: 0; overflow: hidden; margin-bottom: 20px; }
        
        .btn-browse { background: #2E7D32; color: white; padding: 10px 20px; border: none; font-size: 14px; cursor: pointer; transition: all 0.2s ease; }
        .btn-browse:hover { background-color: #388E3C; }
        .btn-browse:active { transform: scale(0.95); background-color: #1B5E20; }
        
        .btn-submit { background: #2E7D32; color: white; border: none; padding: 12px; border-radius: 0; font-size: 16px; font-weight: 500; width: 100%; max-width: 300px; display: block; margin: 0 auto; transition: all 0.2s ease; }
        .btn-submit:hover { background-color: #388E3C; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .btn-submit:active { transform: scale(0.96); background-color: #1B5E20; }

        /* STYLE KHUSUS KETERANGAN JPG */
        .format-label { font-size: 11px; color: #666; font-weight: 500; border: 1px solid #ddd; padding: 2px 8px; background: #eee; }

             
        /* --- KODE KHUSUS TAMPILAN HP (RESPONSIF) --- */
/* --- TAMPILAN HP: RAPI TANPA MERUBAH STRUKTUR --- */
@media (max-width: 768px) {
    .sidebar { left: -250px; transition: 0.3s; }
    .sidebar.active { left: 0 !important; }
    .main-content { margin-left: 0 !important; }

    /* 1. Profile Container biar gak terlalu mepet pinggir layar HP */
    .profile-container {
        margin: 20px 10px !important;
        padding: 20px !important;
    }

    /* 2. Foto Profil tetap ada, ukurannya disesuaikan sedikit biar proporsional */
    .avatar-circle {
        width: 100px !important;
        height: 100px !important;
    }

    /* 3. Merapikan baris "Update foto profile" & "Format JPG" agar tidak tumpang tindih */
    .upload-box .d-flex.justify-content-between {
        flex-direction: row !important; /* Tetap sejajar kiri-kanan */
        align-items: center !important;
        margin-bottom: 12px !important;
    }

    .upload-box span.fw-bold {
        font-size: 13px !important; /* Dikecilkan dikit biar gak balapan sama format JPG */
    }

    /* 4. Merapikan Kotak "Pilih Foto" yang kegedean/berantakan di gambar */
    .input-group-custom {
        display: flex !important;
        flex-wrap: nowrap !important; /* Biar tetap satu baris */
        border: 1px solid #2E7D32 !important;
        background: white !important;
        border-radius: 4px !important;
    }

    .btn-browse {
        padding: 8px 15px !important; /* Ukuran tombol dikecilkan biar pas */
        font-size: 13px !important;
        flex-shrink: 0; /* Biar tombolnya gak gepeng */
    }

    #fileNameDisplay {
        padding: 8px !important;
        font-size: 12px !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis; /* Kalau nama file kepanjangan, jadi titik-titik */
    }

    /* 5. Tombol Simpan Perubahan */
    .btn-submit {
        max-width: 100% !important; /* Lebar penuh biar gampang di klik */
        font-size: 15px !important;
        padding: 10px !important;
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
       <div class="header-top d-flex align-items-center justify-content-between" style="padding: 10px 15px; min-height: 60px;">
    <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
        <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
    </button>
            <div class="d-none d-md-block" style="font-size: 18px; font-weight: 500; color: #4a4a4a;">Ubah Profile Guru BK</div>
            <div class="user-dropdown-container">
                <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu()">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #2E7D32; overflow: hidden;">
                        @if(Auth::guard('guru')->user()->Foto_Profil)
                            <img src="{{ asset('storage/profile/' . Auth::guard('guru')->user()->Foto_Profil) }}?v={{ time() }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fas fa-user text-white"></i>
                        @endif
                    </div>
                    <span class="fw-medium text-secondary me-2">{{ Auth::guard('guru')->user()->Nama_Guru ?? 'Guru BK' }}</span>
                    <i class="fas fa-chevron-down text-secondary" style="font-size: 10px;"></i>
                </div>
                <div class="dropdown-box" id="userMenuBox">
                    <a href="/profile-guru" class="dropdown-item-custom"><i class="fas fa-user-circle"></i> Profile</a>
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item-custom"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="container-fluid p-4">
            @if(session('success'))
                <div class="alert alert-success mx-auto" style="max-width: 900px; border-radius: 0;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="profile-container">
                <a href="/dashboard_guru" class="btn-close-profile"><i class="fas fa-times"></i></a>

                <div class="avatar-circle" id="previewContainer">
                    @if(Auth::guard('guru')->user()->Foto_Profil)
                        <img src="{{ asset('storage/profile/' . Auth::guard('guru')->user()->Foto_Profil) }}?v={{ time() }}" id="imagePreview">
                    @else
                        <i class="fas fa-user" id="iconPreview"></i>
                    @endif
                </div>
                <div class="profile-name">{{ Auth::guard('guru')->user()->Nama_Guru ?? 'Guru BK' }}</div>
                
                <form action="/update-profile-guru" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="upload-box">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold" style="font-size: 14px;">Update foto profile</span>
                            <span class="format-label">Format: .JPG JPEG PNG</span>
                        </div>
                        <div class="input-group-custom">
                            <input type="file" name="foto" id="fotoInput" hidden accept=".jpg, .jpeg" onchange="previewImage(this)">
                            <button type="button" class="btn-browse" onclick="document.getElementById('fotoInput').click()">Pilih Foto</button>
                            <div class="p-2 text-secondary small" id="fileNameDisplay">No file chosen</div>
                        </div>
                        <button type="submit" class="btn-submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebarMenu(element) { element.parentElement.classList.toggle('menu-open'); }
        function toggleUserMenu() { document.getElementById('userMenuBox').classList.toggle('show'); }
        window.onclick = function(e) { if (!e.target.closest('.user-dropdown-container')) { document.getElementById('userMenuBox').classList.remove('show'); } }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                document.getElementById('fileNameDisplay').textContent = input.files[0].name;
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewContainer').innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;">`;
                }
                reader.readAsDataURL(input.files[0]);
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