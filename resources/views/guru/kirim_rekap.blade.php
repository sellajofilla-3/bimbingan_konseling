<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Rekap - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; transition: 0.3s; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.15); color: white; }
        .submenu { list-style: none; padding-left: 55px; display: none; margin-bottom: 5px; }
        .submenu li a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; display: block; padding: 5px 0; transition: 0.3s; }
        .submenu li a:hover { color: white; }
        .rotate-icon { transition: 0.3s; margin-left: auto; }
        .menu-open .rotate-icon { transform: rotate(180deg); }
        .menu-open .submenu { display: block; }

        .main-content { margin-left: 250px; }
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; min-height: 70px; }
        
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 140px; display: none; overflow: hidden; border: 1px solid #eee; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; transition: 0.2s; border: none; background: none; width: 100%; text-align: left; cursor: pointer; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 12px; color: #777; margin-right: 8px; }

        .content-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; }
        .table-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 5px; }
        .table-subtitle { font-size: 14px; color: #666; margin-bottom: 25px; }
        
        /* Table Styling */
        .table thead th { background-color: #ffffff; color: #333; border: 1px solid #dee2e6; font-weight: 600; text-align: center; font-size: 14px; padding: 12px; }
        .table tbody td { vertical-align: middle; text-align: center; font-size: 14px; padding: 12px; border: 1px solid #dee2e6; }
        
        .btn-outline-arsip { 
            background-color: white; 
            color: #388E3C; 
            border: 1px solid #ced4da; 
            padding: 4px 10px; 
            border-radius: 4px; 
            transition: 0.3s; 
            cursor: pointer;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }
        .btn-outline-arsip:hover { background-color: #f8f9fa; border-color: #388E3C; color: #388E3C; }

        /* Pagination Styling */
        .custom-pagination { display: flex; border: 1px solid #dee2e6; border-radius: 4px; overflow: hidden; }
        .custom-pagination a, .custom-pagination span { padding: 8px 16px; text-decoration: none; color: #6c757d; background: white; border-right: 1px solid #dee2e6; font-size: 14px; }
        .custom-pagination .page-number { background-color: #2E7D32 !important; color: white !important; font-weight: bold; }
        .custom-pagination .disabled { color: #ccc; cursor: not-allowed; }

        @media (max-width: 768px) {
            .sidebar { left: -250px; }
            .sidebar.active { left: 0 !important; }
            .main-content { margin-left: 0 !important; width: 100%; }
        }

        input:focus, 
select:focus, 
button:focus, 
.btn:focus,
.nav-link:focus {
    outline: none !important;
    box-shadow: none !important;
    border-color: #ced4da; /* Warna border tetap abu-abu saat diklik */
}

.btn-table-green { 
    background-color: #2E7D32; 
    color: white !important; 
    border: none; 
    font-size: 13px; 
    padding: 6px 14px; 
    border-radius: 4px; 
    text-decoration: none; 
    display: inline-flex; 
    align-items: center; 
    gap: 8px; 
    transition: 0.3s; 
    white-space: nowrap; 
}

.btn-table-green:hover { 
    background-color: #388E3C; 
    color: white !important; 
}

/* Menghilangkan garis biru saat input file atau input teks diklik */
.form-control:focus {
    border-color: #ced4da !important; /* Warna border tetap abu-abu */
    box-shadow: none !important;      /* Menghilangkan bayangan (glow) biru */
    outline: none !important;         /* Menghilangkan garis luar biru */
}

/* Khusus untuk tombol agar tidak ada garis biru saat diklik */
button:focus, .btn:focus {
    outline: none !important;
    box-shadow: none !important;
}
.form-select:focus {
    border-color: #ced4da !important; /* Tetap abu-abu */
    box-shadow: none !important;      /* Hapus glow biru */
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

            <div class="menu-item menu-open">
                <div class="nav-link" onclick="toggleSidebarMenu(this)">
                    <i class="fas fa-chart-bar fa-fw me-3"></i> Rekap 
                    <i class="fas fa-chevron-down rotate-icon" style="font-size: 10px;"></i>
                </div>
                <ul class="submenu" style="display: block;">
                    <li><a href="{{ route('rekap.pelanggaran') }}">Rekap Pelanggaran</a></li>
                    <li><a href="{{ route('rekap.konseling') }}">Rekap Konseling</a></li>
                    <li><a href="{{ route('rekap.kirim.index') }}" style="color: white; font-weight: bold;">Kirim Rekap</a></li>
                </ul>
            </div>
        </nav>
    </div>

    <div class="main-content">
        <div class="header-top">
            <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle">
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
                    <a href="/profile-guru" class="dropdown-item-custom"><i class="fas fa-user-circle"></i> Profile</a>
                    <form action="/logout" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="table-title">Rekapitulasi</div>
            <div class="table-subtitle">Pilih wali kelas untuk mengirimkan file rekapitulasi.</div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="filter-text" style="font-size: 14px; color: #333; display: flex; align-items: center;">
                    Show 
                    <select class="form-select mx-2" style="border: 1px solid #333; border-radius: 0; height: 30px; width: 70px; padding: 0 5px 0 8px; font-size: 14px;" onchange="window.location.href = this.value;">
                        @foreach([10, 25, 50, 100] as $val)
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => $val]) }}" {{ (request('per_page') == $val || (!request('per_page') && $val == 10)) ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select> 
                    Entries
                </div>
                <div class="filter-text" style="font-size: 14px; color: #333; display: flex; align-items: center;">
                    Search: 
                    <form action="{{ url()->current() }}" method="GET" style="display: contents;">
                        @if(request('per_page')) <input type="hidden" name="per_page" value="{{ request('per_page') }}"> @endif
                        <input type="text" name="search" class="form-control ms-2" style="border: 1px solid #333; border-radius: 0; height: 30px; width: 180px; padding: 5px;" placeholder="Tekan Enter..." value="{{ request('search') }}">
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                   <thead>
                        <tr>
                            <th width="50">NO</th>
                            <th>Nama Lengkap</th>
                            <th>Mengampu Kelas</th>
                            <th>Username</th>
                            <th width="150">Aksi</th> 
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($wali_kelas as $key => $w)
                        <tr>
                            <td>{{ ($wali_kelas->currentPage() - 1) * $wali_kelas->perPage() + ($key + 1) }}</td>
                            <td class="text-start ps-3">{{ $w->Nama_Lengkap }}</td>
                            <td>{{ $w->Mengampu_Kelas }}</td>
                            <td>{{ $w->Username }}</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button type="button" class="btn-outline-arsip" 
                                            onclick="bukaModalUpload('{{ $w->Id_Wali_Kelas }}', '{{ $w->Nama_Lengkap }}')">
                                        <i class="fas fa-upload"></i> Upload
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Data wali kelas tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                @if ($wali_kelas->hasPages())
                <div class="custom-pagination">
                    @if ($wali_kelas->onFirstPage())
                        <span class="disabled">Previous</span>
                    @else
                        <a href="{{ $wali_kelas->appends(request()->query())->previousPageUrl() }}">Previous</a>
                    @endif

                    <span class="page-number">{{ $wali_kelas->currentPage() }}</span>

                    @if ($wali_kelas->hasMorePages())
                        <a href="{{ $wali_kelas->appends(request()->query())->nextPageUrl() }}">Next</a>
                    @else
                        <span class="disabled">Next</span>
                    @endif
                </div>
                @endif
            </div>

        </div> </div> <div class="modal fade" id="modalUpload" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold">Upload Rekapitulasi</h5>
                </div>
                <form action="{{ route('rekap.kirim.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                  <div class="modal-body px-4">
    <div class="mb-3">
        <label class="form-label small fw-bold">Wali Kelas Tujuan</label>
        <input type="hidden" name="id_wali_kelas" id="modal_id_wali">
        <input type="text" class="form-control bg-light" id="modal_nama_wali" readonly>
    </div>
    
    <div class="mb-3">
        <label class="form-label small fw-bold">Jenis Rekap</label>
        <select class="form-select" name="jenis_rekap" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="Rekap Pelanggaran">Rekap Pelanggaran</option>
            <option value="Rekap Konseling">Rekap Konseling</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-bold">File Rekap (PDF/Excel)</label>
        <input type="file" class="form-control" name="file_rekap" required>
    </div>
</div>
                    <div class="modal-footer border-0 pb-4 px-4">
                       <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                       <button type="submit" class="btn-table-green border-0" style="padding: 8px 25px; justify-content: center;"> Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebarMenu(element) { element.parentElement.classList.toggle('menu-open'); }
        function toggleUserMenu() { document.getElementById('userMenuBox').classList.toggle('show'); }
        
        function bukaModalUpload(id, nama) {
            document.getElementById('modal_id_wali').value = id;
            document.getElementById('modal_nama_wali').value = nama;
            var myModal = new bootstrap.Modal(document.getElementById('modalUpload'));
            myModal.show();
        }

        const btnBuka = document.getElementById('menuToggle');
        const btnTutup = document.getElementById('closeSidebar');
        if(btnBuka) btnBuka.onclick = () => document.querySelector('.sidebar').classList.add('active');
        if(btnTutup) btnTutup.onclick = () => document.querySelector('.sidebar').classList.remove('active');

        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", timer: 2000, showConfirmButton: false });
        @endif
    </script>
</body>
</html>