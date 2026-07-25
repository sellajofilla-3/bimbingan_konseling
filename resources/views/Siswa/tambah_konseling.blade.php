<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Konseling Siswa - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        /* SIDEBAR - Menggunakan gaya Siswa */
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1050; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.15); color: white; }
        
        /* HEADER & DROPDOWN - Menggunakan gaya Siswa */
        .main-content { margin-left: 250px; position: relative; z-index: 1; }
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; min-height: 70px; }
        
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

        /* NOTIFIKASI - PERBAIKAN POSISI BULETAN HIJAU */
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
            display: flex; align-items: center; text-decoration: none; color: inherit; transition: 0.2s;
            position: relative; /* Penting untuk absolute positioning */
        }
        .notif-item:hover { background-color: #f0f7f0; }
        .notif-item.unread { background-color: #f0f9f0; }
        
        /* Buletan Hijau dibuat Absolute agar sejajar rapi */
        .notif-item.unread::after {
            content: ""; 
            width: 9px; height: 9px; 
            background-color: #2E7D32;
            border-radius: 50%; 
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%); /* Menjaga tetap di tengah vertikal */
            flex-shrink: 0;
        }

        .notif-icon { width: 32px; height: 32px; background: #e8f5e9; color: #2E7D32; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0; }
        .notif-body { flex: 1; padding-right: 20px; } /* Memberi ruang agar teks tidak menimpa buletan */
        .notif-title { font-size: 13px; font-weight: 600; margin-bottom: 2px; color: #333; word-break: break-word; line-height: 1.3; }
        .notif-time { font-size: 11px; color: #999; }
        
        .badge-notif {
            position: absolute; top: -5px; right: -5px; 
            background: #d32f2f; color: white; font-size: 9px; 
            padding: 2px 5px; border-radius: 50%; border: 2px solid white;
            pointer-events: none;
        }
        /* CARD FORM */
        .content-card { background: white; border-radius: 10px; padding: 0; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; position: relative; }
        .card-header-custom { padding: 25px 30px; border-bottom: 1px solid #eee; background-color: #fff; }
        .card-title-custom { font-size: 22px; font-weight: bold; color: #333; margin: 0; }
        .btn-close-form { position: absolute; top: 25px; right: 30px; font-size: 22px; color: #888; text-decoration: none; transition: 0.3s; z-index: 10; }
        .btn-close-form:hover { color: #dc3545; transform: scale(1.1); }
        .form-container { padding: 40px 60px; }
        .form-label { font-weight: 600; color: #333; font-size: 15px; }
        .form-control, .form-select { background-color: #fff; border: 1px solid #ced4da; padding: 10px 12px; border-radius: 4px; }
        /* Update Button Green */
/* Tombol Utama - Hijau Tua Dashboard */
.btn-green { 
    background-color: #2E7D32 !important; /* Hijau tetap ada */
    color: white !important; /* Teks tetap putih */
    border: none; 
    padding: 10px 35px; 
    border-radius: 5px; 
    font-weight: bold; 
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* Hover - Hijau Sedikit Lebih Terang */
.btn-green:hover { 
    background-color: #388E3C !important; /* Hijau jangan sampai hilang */
    color: white !important; 
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(46, 125, 50, 0.25); /* Bayangan hijau halus */
}

/* Pas Diklik (Active) & Fokus - Tetap Hijau & Teks Putih */
.btn-green:active, 
.btn-green:focus { 
    background-color: #2E7D32 !important; /* Paksa tetap hijau pas diklik */
    color: white !important; /* Paksa tetap putih pas diklik */
    transform: translateY(0);
    box-shadow: none !important;
    outline: none !important;
}

/* Pas Proses Kirim (Disabled) - Tetap Hijau */
.btn-green:disabled {
    background-color: #2E7D32 !important;
    color: white !important;
    opacity: 0.8;
    cursor: not-allowed;
}

        /* Menghilangkan outline biru saat input, select, dan textarea diklik */
.form-control:focus, 
.form-select:focus {
    border-color: #ced4da !important; /* Warna border tetap abu-abu saat diklik */
    box-shadow: none !important;      /* Menghilangkan bayangan biru */
    outline: none !important;         /* Menghilangkan garis tepi bawaan browser */
}

/* Membuat select yang disabled tetap berwarna putih dan teksnya hitam */
.form-select:disabled {
    background-color: #fff !important;
    color: #333 !important;
    opacity: 1; /* Menghilangkan efek transparan bawaan browser */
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
    .form-container {
        padding: 20px !important; /* Kurangi padding besar di HP */
    }

    .card-header-custom {
        padding: 15px 20px !important;
    }

    .card-title-custom {
        font-size: 18px !important;
    }

    /* Memaksa Label berada di atas Input (Stacked) */
    .mb-4.row {
        flex-direction: column !important;
        margin-bottom: 15px !important;
    }

    .form-label {
        width: 100% !important;
        text-align: left !important;
        padding-left: 0 !important; /* Hilangkan padding samping */
        margin-bottom: 8px !important;
        font-size: 14px !important;
    }

    .col-sm-8 {
        width: 100% !important;
        padding: 0 !important;
    }

    .btn-close-form {
        top: 15px;
        right: 20px;
        font-size: 18px;
    }

    /* Tombol kirim penuh di layar HP */
    .btn-green {
        width: 100% !important;
        padding: 12px !important;
    }
    
    .row.pb-4 .col-sm-3 {
        display: none; /* Hilangkan kolom kosong penyeimbang di HP */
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
            <a class="nav-link active" href="{{ route('siswa.layanan') }}"><i class="fas fa-comments fa-fw me-3"></i> Layanan Konseling</a>
            <a class="nav-link" href="{{ route('siswa.riwayat_konseling') }}"><i class="fas fa-book fa-fw me-3"></i> Riwayat Konseling</a>
        </nav>
    </div>

    <div class="main-content">
       <div class="header-top d-flex align-items-center" style="padding: 15px 30px; min-height: 70px;">
            <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
    <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
</button>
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
                            @if(Auth::guard('siswa')->user()->Foto_Profil)
                                <img src="{{ asset('storage/profile/siswa/'.Auth::guard('siswa')->user()->Foto_Profil) }}?t={{ time() }}" 
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('siswa')->user()->Nama_Siswa) }}&background=2E7D32&color=fff';">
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
    <a href="{{ route('siswa.layanan') }}" class="btn-close-form"><i class="fas fa-times"></i></a>
    <div class="card-header-custom">
        <h1 class="card-title-custom">Input Konseling</h1>
    </div>
    <div class="form-container">
        <form action="{{ route('siswa.konseling.store') }}" method="POST">
            @csrf 
            <input type="hidden" name="Id_Siswa" value="{{ $siswa->Id_Siswa }}">
            
            <div class="mb-4 row align-items-center">
                <label class="col-sm-3 form-label text-start ps-5">Tanggal</label>
                <div class="col-sm-8">
                    <input type="date" name="Tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <div class="mb-4 row align-items-center">
                <label class="col-sm-3 form-label text-start ps-5">Nama Siswa</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" value="{{ $siswa->Nama_Siswa }}" readonly>
                </div>
            </div>

            <div class="mb-4 row align-items-center">
                <label class="col-sm-3 form-label text-start ps-5">Topik Konseling</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" value="{{ request('topik') }}" readonly style="background-color: #f8f9fa;">
                    
                    @php 
                        $id_terpilih = \App\Models\TopikKonseling::where('Nama_Topik', request('topik'))->first()->Id_Topik_Konseling ?? ''; 
                    @endphp
                    <input type="hidden" name="Topik_Konseling" value="{{ $id_terpilih }}">
                </div>
            </div>

            <div class="mb-4 row align-items-start">
                <label class="col-sm-3 form-label text-start ps-5 pt-2">Peristiwa</label>
                <div class="col-sm-8">
                    <textarea name="Peristiwa" class="form-control" rows="4" placeholder="Masukkan detail peristiwa" required></textarea>
                </div>
            </div>

            <div class="row pb-4">
                <div class="col-sm-3"></div>
                <div class="col-sm-8">
                    <button type="submit" class="btn btn-green">Kirim Konseling</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalGantiPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" style="color: #2E7D32;"><i class="fas fa-key me-2"></i> Ubah Password</h5>
            </div>
            <form action="/update-password" method="POST"> @csrf
                <div class="modal-body">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Password Baru</label>
                        <input type="password" name="password_baru" class="form-control" required minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-green">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
       function toggleUserMenu(e) { 
            e.stopPropagation();
            const userBox = document.getElementById('userMenuBox');
            const notifBox = document.getElementById('notifMenuBox');
            userBox.classList.toggle('show'); 
            if(notifBox) notifBox.classList.remove('show');
        }

        function toggleNotifMenu(e) {
            e.stopPropagation();
            const userBox = document.getElementById('userMenuBox');
            const notifBox = document.getElementById('notifMenuBox');
            notifBox.classList.toggle('show');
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