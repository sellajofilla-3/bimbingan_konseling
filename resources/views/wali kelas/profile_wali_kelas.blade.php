<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Profile Wali Kelas</title>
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
        
        /* HEADER NAVBAR */
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; }
        .welcome-text { font-size: 18px; font-weight: 500; color: #4a4a4a; }

        /* --- DROPDOWN USER (SUDAH DISERAGAMKAN) --- */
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

        .btn-ubah-foto { 
            background-color: #2E7D32; color: white; border-radius: 20px; 
            padding: 8px 25px; font-size: 14px; border: none; 
            margin-top: 15px; margin-bottom: 30px; cursor: pointer;
            transition: 0.3s; text-decoration: none; display: inline-block;
            font-weight: 500;
        }
        .btn-ubah-foto:hover { background-color: #2E7D32; color: white; transform: translateY(-1px); }

        .form-card { 
            background: white; border-radius: 40px; padding: 40px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            width: 90%; max-width: 900px; 
        }
        .form-label { font-size: 14px; font-weight: bold; color: #333; margin-bottom: 8px; text-transform: uppercase; }
        
        .form-control { 
            border-radius: 12px; border: 1px solid #e0e0e0; background-color: #f8f9fa;
            padding: 12px 15px; margin-bottom: 20px; color: #444; transition: all 0.3s ease;
        }
        .form-control:focus { border-color: #eee !important; box-shadow: none !important; background-color: #fff !important; outline: none !important; }

        .btn-simpan { 
            background-color: #2E7D32; color: white; border-radius: 12px; 
            padding: 12px 40px; border: none; font-weight: bold; 
            float: right; transition: 0.3s;
        }
        .btn-simpan:hover { background-color: #2E7D32; transform: translateY(-1px); color: white; }

       .form-control:focus { border-color: #dee2e6 !important; box-shadow: none !important; background-color: #f8f9fa !important; }
      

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

/* --- PERBAIKAN LABEL MODAL --- */
#modalGantiPassword .form-label {
    text-transform: none !important; /* Menghilangkan kapital semua */
    font-size: 14px;
    letter-spacing: normal;
}

/* --- PERBAIKAN INPUT GROUP AGAR RAPIH --- */
#modalGantiPassword .input-group {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e0e0e0; /* Bingkai utama */
    background-color: #f8f9fa;
}

#modalGantiPassword .input-group-text {
    background-color: transparent !important;
    border: none !important;
    padding-right: 5px;
}

#modalGantiPassword .form-control {
    border: none !important; /* Hilangkan border bawaan input agar menyatu dengan group */
    background-color: transparent !important;
    margin-bottom: 0 !important; /* Hilangkan margin bawah agar tidak merusak kotak */
    padding: 12px 10px;
}

#modalGantiPassword .input-group:focus-within {
border-color: #e0e0e0 !important;
    background-color: #fff;
    box-shadow: none !important;
}

/* Tambahan untuk Submenu Rekap */
        .submenu { list-style: none; padding-left: 55px; display: none; margin-bottom: 5px; }
        .submenu li a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; display: block; padding: 5px 0; transition: 0.3s; }
        .submenu li a:hover { color: white; }
        .rotate-icon { transition: 0.3s; margin-left: auto; }
        .menu-open .rotate-icon { transform: rotate(180deg); }
        .menu-open .submenu { display: block; }

        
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

    @php $guru = Auth::guard('wali_kelas')->user(); @endphp

     <div class="sidebar">
        <div class="pt-4 px-4 pb-2">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-bars me-3 fs-4" id="closeSidebar" style="cursor:pointer;"></i>
                <span class="fw-bold fs-5">Dashboard</span>
            </div>
            <small class="text-uppercase opacity-50 fw-bold" style="font-size: 10px;">DAFTAR MENU</small>
        </div>
       <nav class="nav flex-column">
            <a class="nav-link active" href="/dashboard_wali_kelas"><i class="fas fa-home fa-fw me-3"></i> Dashboard</a>
         <a class="nav-link" href="/wali-kelas/rekap-masuk"><i class="fas fa-chart-bar fa-fw me-3"></i> Rekap Pelanggaran</a>
           </nav>
            </div>
        </nav>
        </div>

    <div class="main-content">
       <div class="header-top d-flex align-items-center" style="padding: 10px 15px; min-height: 60px;">
    <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
        <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
    </button>
            <div class="welcome-text d-none d-md-block">Ubah Profile Wali Kelas</div>

          <div class="user-dropdown-container">
                    <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu(event)">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #2E7D32; color: white; overflow: hidden;">
                            @if($guru->Foto_Profil)
                                <img src="{{ asset('storage/profile/wali/'.$guru->Foto_Profil) }}?t={{ time() }}" 
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($guru->Nama_Guru) }}&background=2E7D32&color=fff';">
                            @else
                                <i class="fas fa-user"></i>
                            @endif
                        </div>
                    <span class="fw-medium text-secondary me-2">{{ $guru->Nama_Lengkap }}</span>
                    <i class="fas fa-chevron-down text-secondary" style="font-size: 10px;"></i>
                </div>

                <div class="dropdown-box" id="userMenuBox">
                    <a href="/profile-wali-kelas" class="dropdown-item-custom">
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

        <div class="green-banner"></div>

        <div class="profile-wrapper">
            <div class="profile-circle" id="profile-preview">
                @if($guru->Foto_Profil)
                    <img src="{{ asset('storage/profile/wali/'.$guru->Foto_Profil) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <i class="fas fa-user"></i>
                @endif
            </div>

            <form action="/update-profile-wali" method="POST" enctype="multipart/form-data" class="w-100 d-flex flex-column align-items-center">
                @csrf
                <label for="upload-foto" class="btn-ubah-foto">Ubah Foto Profile</label>
                <input type="file" id="upload-foto" name="foto" hidden onchange="previewImage(event)">

                <div class="form-card text-start">
                   <div class="row">
    <div class="col-md-4">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" value="{{ $guru->Nama_Lengkap }}">
    </div>
    
    <div class="col-md-4">
        <label class="form-label">Username</label>
        <input type="text" class="form-control" value="{{ $guru->Username }}" readonly>
    </div>

    <div class="col-md-4"> 
        <label class="form-label">Mengampu Kelas</label>
        <input type="text" name="mengampu_kelas" class="form-control" value="{{ $guru->Mengampu_Kelas }}">
    </div>
</div>
                    <div class="mt-3">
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
                <form action="/update-password-wali" method="POST">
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
            document.getElementById('userMenuBox').classList.toggle('show'); 
        }

        document.addEventListener('click', function(e) {
            const userBox = document.getElementById('userMenuBox');
            if (!e.target.closest('.user-dropdown-container')) {
                userBox?.classList.remove('show');
            }
        });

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