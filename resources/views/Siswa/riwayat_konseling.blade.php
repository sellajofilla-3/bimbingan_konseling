<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Konseling Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        /* SIDEBAR */
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.15); color: white; }

        /* MAIN CONTENT */
        .main-content { margin-left: 250px; min-height: 100vh; }
        
        /* HEADER NAVBAR - DIPAKSA KE KANAN */
        .header-top { 
            background: white; 
            padding: 15px 30px; 
            display: flex; 
            justify-content: flex-end; /* Memaksa semua konten ke arah kanan */
            align-items: center; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
            position: sticky; 
            top: 0; 
            z-index: 999; 
            min-height: 70px;
        }

        /* DROPDOWN USER */
        .user-dropdown-container { position: relative; }
        .dropdown-box { 
            position: absolute; right: 0; top: 50px; background: white; 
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

        /* NOTIFIKASI */
        .notification-dropdown {
            position: absolute; right: 0; top: 50px; background: white; 
            border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); 
            width: 300px; display: none; overflow: hidden; border: 1px solid #eee; 
            z-index: 1051;
        }
        .notification-dropdown.show { display: block; }
        .badge-notif { position: absolute; top: -5px; right: -5px; background: #d32f2f; color: white; font-size: 9px; padding: 2px 5px; border-radius: 50%; border: 2px solid white; pointer-events: none; }

        /* CONTENT TABLE */
        .content-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; }
        .table-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 25px; }
        .table thead th { background-color: #ffffff; color: #333; border: 1px solid #dee2e6; font-weight: 600; text-align: center; font-size: 14px; padding: 12px; }
        .table tbody td { vertical-align: middle; text-align: center; font-size: 14px; padding: 12px; border: 1px solid #dee2e6; background-color: #ffffff; }
        
        /* BADGES */
        .badge-menunggu { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; padding: 5px 12px; border-radius: 50px; font-size: 12px; display: inline-block; min-width: 85px; }
        .badge-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 5px 12px; border-radius: 50px; font-size: 12px; display: inline-block; min-width: 85px; }
        .badge-diproses { background-color: #e0f7fa; color: #006064; border: 1px solid #b2ebf2; padding: 5px 12px; border-radius: 50px; font-size: 12px; display: inline-block; min-width: 85px; }
        
        .btn-detail-custom { background-color: white; color: #388E3C; border: 1px solid #ced4da; padding: 4px 10px; border-radius: 4px; transition: 0.3s; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; font-size: 13px; }
        .btn-detail-custom:hover { background-color: #f8f9fa; border-color: #388E3C; color: #388E3C; }
        
        /* MODAL STYLE */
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
        /* Menghilangkan garis biru saat input diklik */
.form-control:focus {
    border-color: #ced4da; /* Warna border tetap abu-abu */
    box-shadow: none;      /* Menghilangkan bayangan biru */
    outline: 0 none;
}

/* Biar ikon gemboknya nggak ikutan berubah warna kalau mau tetap konsisten */
.input-group-text {
    border-color: #ced4da;
}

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
            <a class="nav-link" href="{{ route('siswa.dashboard') }}"><i class="fas fa-home fa-fw me-3"></i> Dashboard</a>
            <a class="nav-link" href="{{ route('siswa.riwayat') }}"><i class="fas fa-history fa-fw me-3"></i> Riwayat Pelanggaran</a>
            <a class="nav-link" href="{{ route('siswa.layanan') }}"><i class="fas fa-comments fa-fw me-3"></i> Layanan Konseling</a>
            <a class="nav-link active" href="{{ route('siswa.riwayat_konseling') }}"><i class="fas fa-list-alt fa-fw me-3"></i> Riwayat Konseling</a>
        </nav>
    </div>

     <div class="main-content">
       <div class="header-top d-flex align-items-center" style="padding: 15px 30px; min-height: 70px;">
            <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
    <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
</button>
            <div class="d-flex align-items-center">
                <div class="position-relative me-4" id="notifArea">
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
                            @if(Auth::guard('siswa')->user()->Foto_Profil)
                                <img src="{{ asset('storage/profile/siswa/'.Auth::guard('siswa')->user()->Foto_Profil) }}?t={{ time() }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('siswa')->user()->Nama_Siswa) }}&background=2E7D32&color=fff';">
                            @else
                                <i class="fas fa-user" style="font-size: 14px;"></i>
                            @endif
                        </div>
                        <span class="fw-medium text-secondary me-2">{{ Auth::guard('siswa')->user()->Nama_Siswa }}</span>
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

        <div class="content-card">
            <div class="table-title">Riwayat Konseling Saya</div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="60">NO</th>
                            <th width="180">Tanggal</th> 
                            <th>Topik</th>               
                            <th width="150">Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ date('d/m/Y', strtotime($item->Tanggal)) }}</td>
                            <td>{{ $item->topik->Nama_Topik ?? $item->Topik_Konseling }}</td>
                            <td>
                                @if($item->Status == 'Menunggu')
                                    <span class="badge-menunggu">Menunggu</span>
                                @elseif($item->Status == 'Diproses')
                                    <span class="badge-diproses">Diproses</span>
                                @else
                                    <span class="badge-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('siswa.riwayat_detail', $item->Id_Konseling) }}" class="btn-detail-custom">
                                    <i class="fas fa-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-comment-slash fa-3x mb-3 opacity-25"></i>
                                <p>Belum ada riwayat konseling.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalGantiPassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="border-bottom: none; padding: 25px 30px 10px;">
                    <h5 class="modal-title fw-bold" style="color: #2E7D32;"><i class="fas fa-sync-alt me-2"></i> Ubah Password</h5>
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
                        <button type="submit" class="btn-simpan-modal">Simpan</button>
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
            userBox.classList.toggle('show'); 
            notifBox.classList.remove('show');
        }
        function toggleNotifMenu(e) {
            e.stopPropagation();
            const userBox = document.getElementById('userMenuBox');
            const notifBox = document.getElementById('notifMenuBox');
            notifBox.classList.toggle('show');
            userBox.classList.remove('show');
        }
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.user-dropdown-container')) document.getElementById('userMenuBox')?.classList.remove('show');
            if (!e.target.closest('#notifArea')) document.getElementById('notifMenuBox')?.classList.remove('show');
        });
function markAsRead(id, url) {
    // 1. Lapor ke database (Proses di balik layar)
    fetch(`/siswa/notifikasi/read/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(() => {
        // 2. Cek apakah ini link PDF (Anekdot) atau Detail Konseling
        // Jika link mengandung 'uploads', berarti PDF (buka tab baru)
        if (url.includes('uploads')) {
            window.open(url, '_blank');
            location.reload(); // Refresh halaman utama biar angka notif berkurang
        } else {
            // Jika balasan konseling, buka di halaman yang sama
            window.location.href = url;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        window.location.href = url; // Tetap pindah halaman kalaupun error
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