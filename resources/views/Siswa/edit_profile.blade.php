<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Profile Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        /* SIDEBAR - PERSIS DASHBOARD */
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.15); color: white; }
        .sidebar-header { padding: 20px 25px 10px; font-size: 10px; opacity: 0.5; text-transform: uppercase; font-weight: bold; }

        /* MAIN CONTENT */
        .main-content { margin-left: 250px; min-height: 100vh; }
        
        /* HEADER NAVBAR - PERSIS DASHBOARD */
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; }
        .welcome-text { font-size: 18px; font-weight: 500; color: #4a4a4a; }

        /* DROPDOWN MENU - PERSIS DASHBOARD */
        .user-dropdown-container { position: relative; }
        .dropdown-box { 
            position: absolute; right: 0; top: 45px; background: white; 
            border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            width: 170px; display: none; overflow: hidden; border: 1px solid #eee; 
            padding: 5px 0;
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

        /* BANNER & PROFILE SECTION */
        .green-banner { background-color: #a5d6a7; height: 200px; width: 100%; position: relative; }
        .profile-wrapper { margin-top: -100px; display: flex; flex-direction: column; align-items: center; padding-bottom: 50px; position: relative; z-index: 10; }
        
        .profile-circle { 
            width: 180px; height: 180px; border-radius: 50%; 
            border: 1px solid #2E7D32; background: white; 
            overflow: hidden; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .profile-circle img { width: 100%; height: 100%; object-fit: cover; }
        .profile-circle i { font-size: 80px; color: #2E7D32; opacity: 0.8; }

        /* TOMBOL UBAH FOTO */
        .btn-ubah-foto { 
            background-color: #2E7D32; color: white; border-radius: 20px; 
            padding: 8px 25px; font-size: 14px; border: none; 
            margin-top: 15px; margin-bottom: 30px; cursor: pointer;
            transition: 0.3s; text-decoration: none; display: inline-block;
            font-weight: 500;
        }
        .btn-ubah-foto:hover { 
            background-color: #2E7D32; 
            box-shadow: inset 0 0 100px rgba(255, 255, 255, 0.1); 
            color: white;
            transform: translateY(-1px);
        }

        /* FORM CARD */
        .form-card { 
            background: white; border-radius: 40px; padding: 40px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            width: 90%; max-width: 900px; 
        }
        .form-label { font-size: 14px; font-weight: bold; color: #333; margin-bottom: 8px; text-transform: uppercase; }
        .form-control { 
            border-radius: 12px; border: 1px solid #eee; background-color: #f8f9fa;
            padding: 12px 15px; margin-bottom: 20px; color: #555;
        }

        /* PERBAIKAN: Menghapus warna hijau saat input diklik */
       /* STYLE INPUT BIAR CAKEP & MODERN */
.form-control { 
    border-radius: 12px; /* Sudut lebih membulat */
    border: 1px solid #e0e0e0; /* Garis lebih tipis & halus */
    background-color: #f8f9fa; /* Warna dasar abu-abu sangat muda */
    padding: 12px 15px; 
    margin-bottom: 20px; 
    color: #444;
    transition: all 0.3s ease; /* Biar halus pas diklik */
}

/* Saat Input diklik (Focus) */
/* Menghilangkan efek warna hijau saat kotak input diklik */
.form-control:focus { 
    border-color: #eee !important; /* Tetap warna abu-abu halus */
    box-shadow: none !important;    /* Hapus efek bayangan/glow hijau */
    background-color: #fff !important; /* Tetap putih bersih */
    outline: none !important;
}

/* Style untuk Input Group (Yang ada icon gemboknya di modal) */
.input-group-text {
    border-radius: 12px 0 0 12px !important;
    border: 1px solid #e0e0e0;
    background-color: #f8f9fa;
}

.input-group .form-control {
    border-radius: 0 12px 12px 0 !important;
    margin-bottom: 0; /* Biar gak ngerusak layout modal */
}
        /* TOMBOL SIMPAN */
        .btn-simpan { 
            background-color: #2E7D32; color: white; border-radius: 12px; 
            padding: 12px 40px; border: none; font-weight: bold; 
            float: right; transition: 0.3s;
        }
        .btn-simpan:hover { 
            background-color: #2E7D32; 
            box-shadow: 0 5px 12px rgba(46, 125, 50, 0.2), inset 0 0 100px rgba(255, 255, 255, 0.1); 
            transform: translateY(-1px);
            color: white;
        }

        /* --- STYLE MODAL BIAR SAMA DENGAN DASHBOARD --- */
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
}

.btn-batal-modal { 
    background-color: #6c757d !important; 
    color: white !important; 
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

/* Style Dropdown Notifikasi agar sama dengan Dashboard */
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
    position: relative;
}
.notif-item:hover { background-color: #f0f7f0; }
.notif-item.unread { background-color: #f0f9f0; }
.notif-item.unread::after {
    content: ""; width: 8px; height: 8px; background-color: #2E7D32;
    border-radius: 50%; position: absolute; right: 12px; top: 15px;
}
.notif-icon { width: 32px; height: 32px; background: #e8f5e9; color: #2E7D32; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0; }
.notif-body { flex: 1; padding-right: 15px; }
.notif-title { font-size: 13px; font-weight: 600; margin-bottom: 2px; color: #333; line-height: 1.4; }
.notif-time { font-size: 11px; color: #999; }
.badge-notif {
    position: absolute; top: -5px; right: -5px; 
    background: #d32f2f; color: white; font-size: 9px; 
    padding: 2px 5px; border-radius: 50%; border: 2px solid white;
    pointer-events: none;
}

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
    .row.pb-4 {
        display: flex !important;
        justify-content: center !important; /* Taruh konten di tengah */
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* 2. Sembunyikan kolom kosong agar tidak memakan ruang di kiri */
    .row.pb-4 .col-sm-3 {
        display: none !important;
    }

    /* 3. Buat kolom tombol memenuhi lebar layar agar justify-content bekerja */
    .row.pb-4 .col-sm-8 {
        width: 100% !important;
        padding: 0 !important;
        display: flex !important;
        justify-content: center !important;
    }

    /* 4. Atur ukuran tombol agar proporsional di tengah */
    .btn-green {
        width: 85% !important; /* Lebar tombol 85% agar tidak mentok kiri-kanan */
        margin-top: 15px !important;
        padding: 12px !important; /* Biar lebih enak diklik di HP */
    }
    
    /* Tambahan agar form container tidak terlalu lebar di HP */
    .form-container {
        padding: 20px !important;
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
            <a class="nav-link" href="{{ route('siswa.riwayat_konseling') }}"><i class="fas fa-book fa-fw me-3"></i> Riwayat Konseling</a>
        </nav>
    </div>

      <div class="main-content">
       <div class="header-top d-flex align-items-center" style="padding: 10px 15px; min-height: 60px;">
    <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
        <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
    </button>
             <div class="welcome-text d-none d-md-block">Ubah Profile Siswa</div>
            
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
                    <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu()">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #2E7D32; color: white; overflow: hidden;">
                            @if($siswa->Foto_Profil)
                                <img src="{{ asset('storage/profile/siswa/'.$siswa->Foto_Profil) }}?t={{ time() }}" 
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($siswa->Nama_Siswa) }}&background=2E7D32&color=fff';">
                            @else
                                <i class="fas fa-user"></i>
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

        <div class="profile-wrapper">
            <div class="profile-circle" id="profile-preview">
                @if($siswa->Foto_Profil)
                    <img src="{{ asset('storage/profile/siswa/'.$siswa->Foto_Profil) }}?t={{ time() }}" 
                         style="width: 100%; height: 100%; object-fit: cover;"
                         onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($siswa->Nama_Siswa) }}&background=2E7D32&color=fff';">
                @else
                    <i class="fas fa-user"></i>
                @endif
            </div>

            <form action="{{ route('siswa.profile.update') }}" method="POST" enctype="multipart/form-data" class="w-100 d-flex flex-column align-items-center">
                @csrf
                <label for="upload-foto" class="btn-ubah-foto">Ubah Foto Profile</label>
                <input type="file" id="upload-foto" name="foto_profil" hidden onchange="previewImage(event)">

                <div class="form-card text-start">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Nama Siswa</label>
                            <input type="text" class="form-control" name="Nama_Siswa" value="{{ $siswa->Nama_Siswa }}">

                            <label class="form-label">NISN</label>
                            <input type="text" class="form-control" name="NISN" value="{{ $siswa->NISN }}" readonly>

                            <label class="form-label">Jenis Kelamin</label>
                            <select class="form-select form-control" name="Jenis_Kelamin">
                                <option value="Laki-laki" {{ $siswa->Jenis_Kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ $siswa->Jenis_Kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="Tanggal_Lahir" value="{{ $siswa->Tanggal_Lahir }}">

                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="Alamat" rows="5">{{ $siswa->Alamat }}</textarea>
                        </div>
                    </div>
                    
                    <div class="clearfix">
                        <div class="col-sm-8 d-flex justify-content-center">
                        <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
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
    <button type="submit" class="btn-simpan-modal">Simpan</button>
</div>
            </form>
            </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   <script>
    // Preview Foto Saat Upload
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('profile-preview');
            output.innerHTML = `<img src="${reader.result}" style="width: 100%; height: 100%; object-fit: cover;">`;
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }

    // Fungsi Toggle Menu User
    function toggleUserMenu(e) { 
        if(e) e.stopPropagation();
        const userBox = document.getElementById('userMenuBox');
        const notifBox = document.getElementById('notifMenuBox');
        userBox?.classList.toggle('show'); 
        if(notifBox) notifBox.classList.remove('show'); // Tutup notif kalau user menu dibuka
    }

    // Fungsi Toggle Menu Notifikasi
    function toggleNotifMenu(e) {
        if(e) e.stopPropagation();
        const userBox = document.getElementById('userMenuBox');
        const notifBox = document.getElementById('notifMenuBox');
        notifBox?.classList.toggle('show');
        if(userBox) userBox.classList.remove('show'); // Tutup user menu kalau notif dibuka
    }

    // Klik di luar menu untuk menutup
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