<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        /* SIDEBAR */
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.15); color: white; }
        .sidebar-header { padding: 20px 25px 10px; font-size: 10px; opacity: 0.5; text-transform: uppercase; font-weight: bold; }

        /* MAIN CONTENT */
        .main-content { margin-left: 250px; min-height: 100vh; }
        
        /* HEADER NAVBAR */
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; }
        .welcome-text { font-size: 18px; font-weight: 500; color: #4a4a4a; }

        /* DROPDOWN USER */
        .user-dropdown-container { position: relative; }
        .dropdown-box { 
            position: absolute; right: 0; top: 45px; background: white; 
            border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            width: 170px; display: none; overflow: hidden; border: 1px solid #eee; 
            padding: 5px 0; z-index: 1050;
        }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { 
            padding: 8px 15px; font-size: 13px; color: #666; 
            display: flex; align-items: center; text-decoration: none; 
            border: none; background: none; width: 100%; text-align: left; 
            transition: 0.2s; cursor: pointer; 
        }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 25px; font-size: 14px; color: #888; }

        /* NOTIFIKASI - PERBAIKAN SEJAJAR */
        .notification-dropdown {
            position: absolute; right: 0; top: 45px; background: white; 
            border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); 
            width: 300px; display: none; overflow: hidden; border: 1px solid #eee; 
            z-index: 1051;
        }
        .notification-dropdown.show { display: block; }
        .notif-header { background: #f8f9fa; padding: 12px 15px; border-bottom: 1px solid #eee; font-weight: bold; font-size: 14px; color: #333; }
        
        .notif-item { 
            padding: 12px 15px; border-bottom: 1px solid #f1f1f1; 
            display: flex; align-items: flex-start; text-decoration: none; color: inherit; transition: 0.2s;
            position: relative; /* Menjadi acuan untuk position absolute buletan */
        }
        .notif-item:hover { background-color: #f0f7f0; }
        .notif-item.unread { background-color: #f0f9f0; }

        /* Style Baru Buletan Hijau agar selalu sejajar di kanan */
        .notif-item.unread::after {
            content: ""; 
            width: 8px; 
            height: 8px; 
            background-color: #2E7D32;
            border-radius: 50%; 
            position: absolute;
            right: 12px;
            top: 15px;
            flex-shrink: 0;
        }

        .notif-icon { width: 32px; height: 32px; background: #e8f5e9; color: #2E7D32; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0; }
        .notif-body { flex: 1; padding-right: 15px; } /* Memberi ruang agar teks tidak menabrak buletan */
        .notif-title { font-size: 13px; font-weight: 600; margin-bottom: 2px; color: #333; line-height: 1.4; }
        .notif-time { font-size: 11px; color: #999; }
        .badge-notif {
            position: absolute; top: -5px; right: -5px; 
            background: #d32f2f; color: white; font-size: 9px; 
            padding: 2px 5px; border-radius: 50%; border: 2px solid white;
            pointer-events: none;
        }

        /* BANNER & PROFILE CARD */
        .green-banner { background-color: #a5d6a7; height: 230px; width: 100%; position: relative; }
        .profile-section { margin-top: -120px; padding: 0 30px; position: relative; z-index: 10; display: flex; flex-direction: column; align-items: center; }
        .card-profile-main { background: white; border-radius: 40px; padding: 35px 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 550px; text-align: center; }
        .profile-circle { width: 160px; height: 160px; border-radius: 50%; border: 1px solid #2E7D32; background: white; overflow: hidden; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .profile-circle img { width: 100%; height: 100%; object-fit: cover; }
        .profile-circle i { font-size: 70px; color: #2E7D32; opacity: 0.8; }

        /* INFO CONTAINER */
        .info-container { width: 100%; max-width: 550px; margin: 25px auto; background: white; border-radius: 30px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 50px; border: 1px solid #eee; }
        .info-item { display: flex; align-items: flex-start; padding: 18px 35px; border-bottom: 1px solid #f1f1f1; }
        .info-item:last-child { border-bottom: none; }
        .info-icon { width: 55px; flex-shrink: 0; font-size: 22px; color: #555; padding-top: 4px; }
        .info-content { flex: 1; }
        .info-label { font-size: 13px; font-weight: 700; color: #333; margin-bottom: 2px; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-value { font-size: 14px; color: #777; line-height: 1.5; }

        /* --- STYLE MODAL --- */
        .form-control:focus { border-color: #dee2e6 !important; box-shadow: none !important; background-color: #f8f9fa !important; }
       /* Tombol Batal - Tetap Abu-abu */
/* Update Tombol Simpan di Modal */
/* --- TOMBOL SIMPAN (TETAP HIJAU) --- */
.btn-simpan-modal { 
    background-color: #2E7D32 !important; 
    color: white !important; 
    border-radius: 10px; 
    padding: 8px 25px; 
    border: none !important; 
    font-weight: bold; 
    transition: all 0.3s ease; 
    cursor: pointer;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.btn-simpan-modal:hover { 
    background-color: #388E3C !important; 
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(46, 125, 50, 0.2);
}

/* --- TOMBOL BATAL (KEMBALIKAN KE ABU-ABU) --- */
.btn-batal-modal { 
    background-color: #6c757d !important; /* Paksa warna abu-abu */
    color: white !important; /* Teks putih */
    padding: 8px 25px; 
    border-radius: 10px; 
    border: none !important; 
    font-weight: bold; 
    transition: all 0.3s ease; 
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-batal-modal:hover { 
    background-color: #5a6268 !important; 
    transform: translateY(-2px);
}

/* --- EFEK KLIK UNTUK KEDUANYA (TEKS TETAP PUTIH) --- */
.btn-simpan-modal:active, .btn-simpan-modal:focus,
.btn-batal-modal:active, .btn-batal-modal:focus { 
    color: white !important;
    transform: translateY(0);
    box-shadow: none !important;
    outline: none !important;
}
/* Klik Batal - Tetap Abu-abu, Teks Tetap Putih */
.btn-batal-modal:active, 
.btn-batal-modal:focus { 
    background-color: #6c757d !important;
    color: white !important;
    transform: translateY(0);
    outline: none !important;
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

    /* PERBAIKAN NOTIFIKASI AGAR TIDAK TERPOTONG KE KIRI */
    .notification-dropdown {
        position: fixed !important; /* Gunakan fixed agar posisi lebih stabil di HP */
        top: 60px !important;
        left: 50% !important;   /* Letakkan di tengah layar */
        transform: translateX(-50%) !important; /* Geser ke kiri setengah lebarnya agar pas di tengah */
        width: 90vw !important; /* Lebar kotak 90% dari lebar layar HP */
        max-width: 350px !important;
        right: auto !important; /* Matikan settingan right: 0 sebelumnya */
    }

    /* PERBAIKAN DROPDOWN USER (PROFIL) AGAR PAS DI LAYAR */
    .dropdown-box {
        right: 10px !important; /* Beri jarak sedikit dari pinggir kanan */
        left: auto !important;
        width: 160px !important;
    }

    /* Merapikan Header di HP */
    .header-top {
        padding: 5px 15px !important;
    }

    .welcome-text {
        display: none; /* Sembunyikan teks selamat datang di HP agar tidak penuh */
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
            <a class="nav-link active" href="{{ route('siswa.dashboard') }}"><i class="fas fa-home fa-fw me-3"></i> Dashboard</a>
            <a class="nav-link" href="{{ route('siswa.riwayat') }}"><i class="fas fa-history fa-fw me-3"></i> Riwayat Pelanggaran</a>
            <a class="nav-link" href="{{ route('siswa.layanan') }}"><i class="fas fa-comments fa-fw me-3"></i> Layanan Konseling</a>
            <a class="nav-link {{ request()->is('riwayat-konseling*') ? 'active' : '' }}" href="{{ route('siswa.riwayat_konseling') }}">
        <i class="fas fa-list-alt fa-fw me-3"></i> Riwayat Konseling
    </a>
        </nav>
    </div>

    <div class="main-content">
       <div class="header-top d-flex align-items-center" style="padding: 10px 15px; min-height: 60px;">
    <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
        <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
    </button>
                       <div class="welcome-text d-none d-md-block">Selamat datang di Layanan Konseling MTS Ma'arif 02 Kotagajah</div>
            
            <div class="d-flex align-items-center">
                <div class="position-relative me-4" id="notifArea" style="z-index: 1060;">
                    <i class="fas fa-bell text-secondary fs-5" style="cursor: pointer; padding: 5px;" onclick="toggleNotifMenu(event)"></i>
                    @if(isset($jumlah_notif) && $jumlah_notif > 0)
                        <span class="badge-notif">{{ $jumlah_notif }}</span>
                    @endif

                    <div class="notification-dropdown" id="notifMenuBox">
                        <div class="notif-header">Notifikasi</div>
                        <div style="max-height: 300px; overflow-y: auto;">
                            @if(isset($notifikasi) && $notifikasi->count() > 0)
                                @foreach($notifikasi as $notif)
   @php
    // 1. Cek apakah ini notifikasi balasan chat
    $isBalasan = str_contains($notif->Nama_Surat, 'Balasan');
    
    if ($isBalasan) {
        $link = !empty($notif->Id_Konseling) 
                ? route('siswa.show_detail', $notif->Id_Konseling) 
                : route('siswa.riwayat_konseling');
    } else {
        // 2. Jika berbentuk file surat, cek otomatis lokasi foldernya
        if (file_exists(public_path('uploads/surat_konseling/' . $notif->File_Pdf))) {
            // Jika filenya ada di folder surat_konseling
            $link = asset('uploads/surat_konseling/' . $notif->File_Pdf);
        } else {
            // Jika tidak ada di folder konseling, berarti dia di folder surat_sanksi
            $link = asset('uploads/surat_sanksi/' . $notif->File_Pdf);
        }
    }
@endphp

   <a href="javascript:void(0)" 
   class="notif-item {{ $notif->Is_Read == 0 ? 'unread' : '' }}"
   onclick="markAsRead('{{ $notif->Id_Notifikasi }}', '{{ $link }}')">
    
    <div class="notif-icon">
        @if($isBalasan)
            <i class="fas fa-comment-dots text-primary"></i> 
        @else
            <i class="fas fa-file-pdf text-danger"></i> 
        @endif
    </div>

    <div class="notif-body">
        <div class="notif-title">{{ $notif->Nama_Surat }}</div>
        <div class="notif-time">{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}</div>
    </div>
</a>
@endforeach
                            @else
                                <div class="p-4 text-center text-muted">
                                    <small>Tidak ada notifikasi baru</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="user-dropdown-container">
                    <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu(event)">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #2E7D32; color: white; overflow: hidden;">
                            @if($siswa->Foto_Profil)
                                <img src="{{ asset('storage/profile/siswa/'.$siswa->Foto_Profil) }}?t={{ time() }}" 
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($siswa->Nama_Siswa) }}&background=2E7D32&color=fff';">
                            @else
                                <i class="fas fa-user" style="font-size: 14px;"></i>
                            @endif
                        </div>
                        <span class="fw-medium text-secondary me-2">{{ $siswa->Nama_Siswa }}</span>
                        <i class="fas fa-chevron-down text-secondary" style="font-size: 10px;"></i>
                    </div>

                    <div class="dropdown-box" id="userMenuBox">
                        <a href="/profile-siswa" class="dropdown-item-custom">
                            <i class="far fa-user"></i> <span>Profile</span>
                        </a>
                        <a href="javascript:void(0)" class="dropdown-item-custom" data-bs-toggle="modal" data-bs-target="#modalGantiPassword">
                            <i class="fas fa-sync-alt"></i> <span>Ubah Password</span>
                        </a>
                        <div style="border-top: 1px solid #eee; margin: 5px 0;"></div>
                        <form action="/logout" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start">
                                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="green-banner"></div>
        <div class="profile-section">
            <div class="card-profile-main">
                <div class="profile-circle">
                    @if($siswa->Foto_Profil)
                        <img src="{{ asset('storage/profile/siswa/'.$siswa->Foto_Profil) }}?t={{ time() }}" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($siswa->Nama_Siswa) }}&background=2E7D32&color=fff';">
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
                <h4 class="fw-bold mb-1" style="color: #333;">{{ $siswa->Nama_Siswa }}</h4>
                <p class="text-secondary mb-0" style="font-size: 13px;">NISN. {{ $siswa->NISN }}</p>
            </div>

            <div class="info-container text-start">
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="info-content">
                        <div class="info-label">Kelas</div>
                        <div class="info-value">{{ $siswa->Kelas }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-venus-mars"></i></div>
                    <div class="info-content">
                        <div class="info-label">Jenis Kelamin</div>
                        <div class="info-value">{{ $siswa->Jenis_Kelamin }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="info-content">
                        <div class="info-label">Tanggal Lahir</div>
                        <div class="info-value">{{ $siswa->Tanggal_Lahir ? \Carbon\Carbon::parse($siswa->Tanggal_Lahir)->translatedFormat('d F Y') : '-' }}</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-content">
                        <div class="info-label">Alamat</div>
                        <div class="info-value">{{ $siswa->Alamat ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalGantiPassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="border-bottom: none; padding: 25px 30px 10px;">
                    <h5 class="modal-title fw-bold" style="color: #2E7D32;"><i class="fas fa-key me-2"></i> Ubah Password</h5>
                </div>
                <form action="{{ route('siswa.update_password') }}" method="POST">
                    @csrf
                    <div class="modal-body" style="padding: 10px 30px 30px;">
                        <p class="text-secondary small mb-4">Silakan masukkan password baru Anda.</p>
                        <div class="mb-4">
                            <label class="form-label fw-bold" style="font-size: 14px;">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-secondary"></i></span>
                                <input type="password" name="password_baru" class="form-control bg-light border-start-0" placeholder="Minimal 6 karakter" required minlength="6">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: none; padding: 0 30px 30px;">
                        <button type="button" class="btn-batal-modal" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-simpan-modal text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleUserMenu(e) { 
            e.stopPropagation();
            const userBox = document.getElementById('userMenuBox');
            const notifBox = document.getElementById('notifMenuBox');
            userBox?.classList.toggle('show'); 
            if(notifBox) notifBox.classList.remove('show');
        }

        function toggleNotifMenu(e) {
            e.stopPropagation();
            const userBox = document.getElementById('userMenuBox');
            const notifBox = document.getElementById('notifMenuBox');
            notifBox?.classList.toggle('show');
            if(userBox) userBox.classList.remove('show');
        }

        document.addEventListener('click', function(e) {
            const userBox = document.getElementById('userMenuBox');
            const notifBox = document.getElementById('notifMenuBox');
            if (!e.target.closest('.user-dropdown-container')) userBox?.classList.remove('show');
            if (!e.target.closest('#notifArea')) notifBox?.classList.remove('show');
        });

        function markAsRead(id, url) {
    // 1. Update status Is_Read ke database lewat fetch
    fetch(`/siswa/notifikasi/read/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(() => {
        // 2. Cek jenis link-nya
        if (url.includes('uploads')) {
            // Jika PDF, buka tab baru & refresh dashboard biar angka notif update
            window.open(url, '_blank');
            location.reload();
        } else {
            // Jika balasan, langsung pindah halaman ke detail konseling
            window.location.href = url;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        window.location.href = url; // Tetap pindah halaman meskipun fetch gagal
    });
    
}
// --- LOGIKA SIDEBAR UNTUK HP ---
    const btnBuka = document.getElementById('menuToggle');
    const btnTutup = document.getElementById('closeSidebar');
    const sidebar = document.querySelector('.sidebar');

    if (btnBuka) {
        btnBuka.addEventListener('click', function() {
            sidebar.classList.add('active');
        });
    }

    if (btnTutup) {
        btnTutup.addEventListener('click', function() {
            sidebar.classList.remove('active');
        });
    }

    // Klik di luar sidebar untuk menutup (Khusus HP)
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768 && sidebar && btnBuka) {
            if (!sidebar.contains(e.target) && !btnBuka.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
    
    </script>
</body>
</html>