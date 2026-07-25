<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggaran Siswa - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* CSS TETAP SAMA SESUAI ASLI */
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
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; min-height: 70px; }
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 130px; display: none; overflow: hidden; border: 1px solid #eee; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; border: none; background: none; width: 100%; text-align: left; transition: 0.2s; cursor: pointer; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-box.show { display: block; }
        .content-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; }
        .table-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 25px; }
        
        .btn-table-green { background-color: #2E7D32; color: white !important; border: none; font-size: 13px; padding: 6px 14px; border-radius: 4px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; white-space: nowrap; }
        .btn-table-green:hover { background-color: #388E3C; color: white !important; }
        
        .btn-outline-arsip { background-color: white; color: #388E3C; border: 1px solid #ced4da; padding: 4px 10px; border-radius: 4px; transition: 0.3s; cursor: pointer; }
        .btn-outline-arsip:hover { background-color: #f8f9fa; border-color: #388E3C; }

        /* PERUBAHAN: JUDUL TABEL PUTIH BERSIH */
        .table thead th { background-color: #ffffff; color: #333; border: 1px solid #dee2e6; font-weight: 600; text-align: center; font-size: 14px; padding: 12px; }
        
        .table tbody td { vertical-align: middle; text-align: center; font-size: 14px; padding: 12px; border: 1px solid #dee2e6; }
        
        .filter-text { font-size: 14px; color: #333; display: flex; align-items: center; }
        .search-input { border: 1px solid #333 !important; border-radius: 0 !important; height: 30px; width: 180px; padding: 5px; box-shadow: none !important; }
        .search-input:focus { outline: none !important; box-shadow: none !important; } 
        .show-select { border: 1px solid #333 !important; border-radius: 0 !important; height: 30px; width: 70px !important; padding: 0 5px 0 8px !important; box-shadow: none !important; font-size: 14px; background-position: right 4px center !important; background-size: 10px !important; cursor: pointer; }
        
        .custom-pagination { display: flex; border: 1px solid #dee2e6; border-radius: 4px; overflow: hidden; width: fit-content; }
        .custom-pagination a, .custom-pagination span { padding: 8px 16px; text-decoration: none; color: #6c757d; background: white; border-right: 1px solid #dee2e6; font-size: 14px; transition: 0.3s; }
        .custom-pagination a:last-child { border-right: none; }
        .custom-pagination .page-number { background-color: #2E7D32 !important; color: white !important; font-weight: bold; border-right: 1px solid #dee2e6; }
        .custom-pagination a:hover { background-color: #f8f9fa; color: #2E7D32; }
        .custom-pagination .disabled { color: #ccc; cursor: not-allowed; }

        .form-control:focus { 
            border-color: #ced4da !important; 
            box-shadow: none !important;    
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
        margin-left: 5px !important;
       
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

    @if(session('success'))
    <script>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", showConfirmButton: false, timer: 2000 });
    </script>
    @endif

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
            <a class="nav-link active" href="/pelanggaran_siswa"><i class="fas fa-exclamation-triangle me-3"></i> Pelanggaran Siswa</a>
            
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
                    <i class="fas fa-chart-bar fa-fw me-3"></i> Rekap <i class="fas fa-chevron-down rotate-icon" style="font-size: 10px;"></i>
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
                        @if(Auth::guard('guru')->user() && Auth::guard('guru')->user()->Foto_Profil)
                            <img src="{{ asset('storage/profile/' . Auth::guard('guru')->user()->Foto_Profil) }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <span class="fw-medium text-secondary me-2">{{ Auth::guard('guru')->user()->Nama_Guru ?? 'Guru BK' }}</span>
                    <i class="fas fa-chevron-down text-secondary" style="font-size: 10px;"></i>
                </div>
                <div class="dropdown-box" id="userMenuBox">
                    <a href="/profile-guru" class="dropdown-item-custom"><i class="fas fa-user-circle me-2"></i> Profile</a>
                    <form action="/logout" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="table-title">Pelanggaran Siswa</div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="filter-text">
                    Show 
                    <select class="form-select mx-2 show-select" onchange="window.location.href = this.value;">
                        @foreach([10, 25, 50, 100] as $val)
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => $val]) }}" {{ (request('per_page') == $val || (!request('per_page') && $val == 10)) ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select> 
                    Entries
                </div>
                <div class="filter-text">
                    Search: 
                    <form action="{{ url()->current() }}" method="GET" style="display: contents;">
                        @if(request('per_page')) <input type="hidden" name="per_page" value="{{ request('per_page') }}"> @endif
                        <input type="text" name="search" class="form-control ms-2 search-input" placeholder="Tekan Enter..." value="{{ request('search') }}">
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="50">NO</th>
                            <th>Nama Siswa</th>
                            <th class="col-nisn">NISN</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th class="col-btn">Pelanggaran</th>
                            <th class="col-btn">Riwayat Pelanggaran</th>
                            <th class="col-arsip">Arsip</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data_siswa as $siswa)
                        <tr>
                            <td>{{ ($data_siswa->currentPage() - 1) * $data_siswa->perPage() + $loop->iteration }}</td>
                            <td class="text-start">{{ $siswa->Nama_Siswa }}</td>
                            <td>{{ $siswa->NISN }}</td>
                            <td>{{ $siswa->Kelas }}</td>
                            <td>{{ $siswa->Jenis_Kelamin }}</td>
                            <td>
                                <a href="{{ route('input_pelanggaran', $siswa->Id_Siswa) }}" class="btn-table-green">
                                    <i class="fas fa-plus"></i> Pelanggaran
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('riwayat_pelanggaran', $siswa->Id_Siswa) }}" class="btn-table-green">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button class="btn-outline-arsip" onclick="openUploadModal('{{ $siswa->Id_Siswa }}', '{{ $siswa->Nama_Siswa }}')">
                                        <i class="fas fa-upload"></i> Upload
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Data tidak ditemukan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                @if ($data_siswa->hasPages())
                <div class="custom-pagination">
                    @if ($data_siswa->onFirstPage())
                        <span class="disabled">Previous</span>
                    @else
                        <a href="{{ $data_siswa->appends(request()->query())->previousPageUrl() }}">Previous</a>
                    @endif

                    <span class="page-number">{{ $data_siswa->currentPage() }}</span>

                    @if ($data_siswa->hasMorePages())
                        <a href="{{ $data_siswa->appends(request()->query())->nextPageUrl() }}">Next</a>
                    @else
                        <span class="disabled">Next</span>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUploadArsip" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('upload.surat') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalSiswaName" style="font-size: 16px; font-weight: bold;">Upload Arsip</h5>
                    </div>
                    <div class="modal-body text-start">
                        <input type="hidden" name="id_siswa" id="modalIdSiswa">
                        <div class="mb-3">
                            <label class="form-label">Pilih File (PDF/Gambar)</label>
                            <input type="file" name="file_surat" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-table-green border-0" style="padding: 8px 25px; justify-content: center;">
                            Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebarMenu(element) { element.parentElement.classList.toggle('menu-open'); }
        function toggleUserMenu() { document.getElementById('userMenuBox').classList.toggle('show'); }
        window.onclick = function(e) { if (!e.target.closest('.user-dropdown-container')) { const box = document.getElementById('userMenuBox'); if(box) box.classList.remove('show'); } }

        function openUploadModal(id, nama) {
            document.getElementById('modalIdSiswa').value = id;
            document.getElementById('modalSiswaName').innerText = 'Upload Arsip: ' + nama;
            new bootstrap.Modal(document.getElementById('modalUploadArsip')).show();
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