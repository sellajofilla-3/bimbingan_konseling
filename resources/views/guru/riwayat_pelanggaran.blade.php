<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pelanggaran - {{ $siswa->Nama_Siswa }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

    <style>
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
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 130px; display: none; overflow: hidden; border: 1px solid #eee; z-index: 1001; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; border: none; background: none; width: 100%; text-align: left; transition: 0.2s; cursor: pointer; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        
        .content-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; position: relative; }
        
        .table-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 25px; }
        
        .btn-close-form { position: absolute; top: 25px; right: 30px; font-size: 22px; color: #888; text-decoration: none; transition: 0.3s; z-index: 10; outline: none !important; box-shadow: none !important; }
        .btn-close-form:hover, .btn-close-form:focus { color: #dc3545; transform: scale(1.1); outline: none !important; box-shadow: none !important; }
        
        .filter-text { font-size: 14px; color: #333; display: flex; align-items: center; }
        .show-select { border: 1px solid #333 !important; border-radius: 0 !important; height: 30px; width: 70px !important; padding: 0 5px 0 8px !important; box-shadow: none !important; font-size: 14px; cursor: pointer; background-position: right 8px center !important; background-size: 10px !important; }
        .btn-table-green { background-color: #2E7D32; color: white !important; border: none; font-size: 13px; padding: 6px 14px; border-radius: 4px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; white-space: nowrap; outline: none !important; box-shadow: none !important; }
        .btn-table-green:hover { background-color: #388E3C; color: white !important; }

        .btn-outline-arsip { background-color: white; color: #388E3C; border: 1px solid #ced4da; padding: 4px 10px; border-radius: 4px; transition: 0.3s; cursor: pointer; font-size: 12px; display: inline-flex; align-items: center; gap: 5px; outline: none !important; box-shadow: none !important; }
        .btn-outline-arsip:hover { background-color: #f8f9fa; border-color: #388E3C; }

        .btn-modal-action { background-color: white; color: #2E7D32; border: 1px solid #ced4da; padding: 5px 12px; border-radius: 4px; transition: 0.3s; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; outline: none !important; box-shadow: none !important; }
        .btn-modal-action:hover { background-color: #f8f9fa; border-color: #2E7D32; color: #2E7D32; }

        .table { width: 100%; border-collapse: collapse; }
        .table thead th { background-color: #ffffff; color: #333; border: 1px solid #dee2e6; font-weight: 600; text-align: center; font-size: 13px; padding: 15px 10px; vertical-align: middle; white-space: nowrap; }
        .table tbody td { background-color: #ffffff; vertical-align: middle; text-align: center; font-size: 13px; padding: 12px; border: 1px solid #dee2e6; color: #333; }
        .text-start-custom { text-align: left !important; padding-left: 15px !important; }
        .total-poin-bar { background-color: #D9D9D9; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; margin-top: 15px; border-radius: 4px; border: 1px solid #ccc; }
        .total-label, .total-value { font-size: 14px; font-weight: bold; color: #000; }

        /* --- PERBAIKAN PAGINATION CSS --- */
        .custom-pagination { display: flex; border: 1px solid #dee2e6; border-radius: 4px; overflow: hidden; width: fit-content; }
        .custom-pagination a, .custom-pagination span { padding: 8px 16px; text-decoration: none; color: #6c757d; background: white; border-right: 1px solid #dee2e6; font-size: 14px; transition: all 0.2s ease; cursor: pointer; user-select: none; }
        .custom-pagination .page-number { background-color: #2E7D32; color: white; font-weight: bold; border-right: 1px solid #dee2e6; }
        
        /* Efek Hover & Klik */
        .custom-pagination a:not(.disabled):hover { background-color: #f8f9fa; color: #2E7D32; }
        .custom-pagination a:not(.disabled):active { background-color: #e9ecef !important; transform: scale(0.95); }
        
        /* Gaya Tombol Non-aktif */
        .custom-pagination a.disabled { pointer-events: none; opacity: 0.5; background-color: #fdfdfd; color: #ccc; }

        #listSuratContainer { max-height: 400px; overflow-y: auto; }
        .list-item-surat { display: flex; justify-content: space-between; align-items: center; padding: 12px 20px; border-bottom: 1px solid #f0f0f0; }
        .list-item-surat:last-child { border-bottom: none; }
        
        .btn:focus { box-shadow: none !important; outline: none !important; }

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
    /* 1. Paksa item surat jadi tumpuk ke bawah, bukan ke samping */
    .list-item-surat {
        flex-direction: column !important;
        align-items: flex-start !important;
        padding: 15px !important;
        gap: 12px !important; /* Jarak antara teks dan tombol */
    }

    /* 2. Beri lebar penuh pada pembungkus teks agar titik-titik (ellipsis) bekerja */
    .list-item-surat > div:first-child {
        width: 100% !important;
    }

    /* 3. Perbaiki teks nama file agar tidak maksa satu baris panjang */
    .list-item-surat span {
        max-width: 100% !important; /* Biar ngetok ke kanan layar HP */
        display: block !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important; /* Nama file panjang jadi titik-titik... */
        font-size: 14px !important;
    }

    /* 4. Buat area tombol Lihat & Unduh memenuhi lebar layar */
    .list-item-surat .d-flex.gap-2 {
        width: 100% !important;
        display: flex !important;
        gap: 8px !important;
    }

    /* 5. Tombol Lihat & Unduh jadi bagi dua sama rata (ganteng dan rapi) */
    .btn-modal-action {
        flex: 1 !important; /* Kunci agar tombol memanjang sama rata */
        justify-content: center !important;
        padding: 10px !important;
        font-size: 13px !important;
    }
     /* Geser posisi tombol silang di HP */
    .btn-close-form {
        top: 12px !important;    /* Turunkan sedikit dari pojok atas */
        right: 15px !important;  /* Geser ke pojok kanan */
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
             <a class="nav-link active" href="/pelanggaran_siswa"><i class="fas fa-exclamation-triangle fa-fw me-3"></i> Pelanggaran Siswa</a>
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
                        <button type="submit" class="dropdown-item-custom w-100"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="content-card">
            <a href="/pelanggaran_siswa" class="btn-close-form"><i class="fas fa-times"></i></a>
            <div class="table-title">Rekapitulasi Pelanggaran</div>
            
            <div class="mb-4 d-flex flex-wrap gap-2">
    <a href="{{ route('riwayat_pelanggaran', ['id' => $siswa->Id_Siswa]) }}" 
       class="btn {{ !request('filter') ? 'btn-success' : 'btn-outline-success' }} btn-sm px-3 shadow-sm d-flex align-items-center justify-content-center">
        <i class="fas fa-layer-group me-2"></i> Semua
    </a>
    <a href="{{ route('riwayat_pelanggaran', ['id' => $siswa->Id_Siswa, 'filter' => 'Akademik']) }}" 
       class="btn {{ request('filter') == 'Akademik' ? 'btn-primary' : 'btn-outline-primary' }} btn-sm px-3 shadow-sm">
        <i class="fas fa-book me-1"></i> Akademik
    </a>
    <a href="{{ route('riwayat_pelanggaran', ['id' => $siswa->Id_Siswa, 'filter' => 'Non Akademik']) }}" 
       class="btn {{ request('filter') == 'Non Akademik' ? 'btn-warning' : 'btn-outline-warning' }} btn-sm px-3 shadow-sm">
        <i class="fas fa-running me-1"></i> Non Akademik
    </a>
<a href="{{ route('riwayat_pelanggaran', ['id' => $siswa->Id_Siswa, 'filter' => 'Sosial']) }}" 
   class="btn {{ request('filter') == 'Sosial' ? 'btn-info text-white' : 'btn-outline-info' }} btn-sm px-3 shadow-sm d-flex align-items-center justify-content-center">
    <i class="fas fa-users me-2"></i> Sosial
</a>
</div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="filter-text">
                    Show 
                    <select class="form-select mx-2 show-select" id="entriesSelect">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select> 
                    Entries
                </div>
             <a href="javascript:void(0)" onclick="downloadPDF()" class="btn-table-green">
    <i class="fas fa-download"></i> Download 
</a>
            </div>

            <div class="table-responsive">
                <table id="tabelRiwayat" class="table table-bordered mb-0">
                    <thead>
                        <tr>
                           <th rowspan="2" style="width: 50px;">NO</th>
        <th rowspan="2" style="width: 100px;">Tanggal</th>
        <th rowspan="2">Nama Siswa</th>
        <th rowspan="2">NISN</th>
        <th rowspan="2" style="width: 80px;">Kelas</th>
        <th rowspan="2">Jenis Kelamin</th>
        <th rowspan="2">Jenis Pelanggaran</th>
        <th rowspan="2">Pelanggaran</th>
        <th rowspan="2" style="width: 60px;">Poin</th>
        <th rowspan="2">Sanksi</th>
        <th colspan="3">Tanda Tangan</th> <th rowspan="2" style="width: 90px;">Arsip</th>
                       </tr>
    <tr>
        <th>Siswa</th>
        <th>Ortu</th>
        <th>Guru</th>
    </tr>
</thead>
                   <tbody id="tableBody">
    @php $totalPoin = 0; @endphp

    @forelse($daftar_pelanggaran as $index => $item)
        @php $totalPoin += $item->poin_tercatat; @endphp
        <tr class="data-row">
            <td>{{ $index + 1 }}</td>
            <td>{{ date('d/m/Y', strtotime($item->Tanggal)) }}</td>
            <td class="text-start-custom">{{ $siswa->Nama_Siswa }}</td>
            <td>{{ $siswa->NISN }}</td>
            <td>{{ $siswa->Kelas }}</td>
            <td>{{ $siswa->Jenis_Kelamin }}</td>
            <td>{{ $item->Jenis_Pelanggaran }}</td>
            <td class="text-start-custom">{{ $item->Pelanggaran }}</td>
            <td>{{ $item->poin_tercatat }}</td> 
            <td class="text-start-custom">{{ $item->Sanksi }}</td>

            <td style="width: 50px; height: 50px;"></td> 
            <td style="width: 50px;"></td> 
            <td style="width: 50px;"></td> 
            
          <td style="vertical-align: middle; padding: 5px;">
    <div class="d-flex flex-column gap-1">
        
        @php
            // Kita ambil teksnya dan ubah ke huruf kecil semua
            $sanksi = trim(strtolower($item->Sanksi));
        @endphp

        {{-- Cek apakah sanksi mengandung kata kunci tertentu --}}
        @if(str_contains($sanksi, 'perjanjian') || 
            str_contains($sanksi, 'skorsing') || 
            str_contains($sanksi, 'panggilan') || 
            str_contains($sanksi, 'dikembalikan') || 
            str_contains($sanksi, 'pernyataan'))
            
            {{-- Tombol Cetak --}}
            <a href="{{ route('cetak.perjanjian', $item->Id_Pelanggaran_Siswa) }}" 
               class="btn btn-sm btn-primary mb-1" 
               style="font-size: 10px; padding: 2px 5px;"
               target="_blank">
               <i class="fas fa-file-pdf"></i> Cetak
            </a>

            {{-- Tombol Arsip --}}
            @if(!empty($item->File))
                <button type="button" onclick="bukaModalSurat('{{ $item->File }}')" 
                        class="btn-outline-arsip" 
                        style="font-size: 10px; padding: 2px 5px;">
                    <i class="fas fa-folder-open"></i> Arsip
                </button>
            @endif

        @endif
        
    </div>
</td>
        </tr>
    @empty
        <tr id="emptyRow">
            <td colspan="14" class="text-center py-4">Belum ada riwayat pelanggaran.</td>
        </tr>
    @endforelse
</tbody>
                </table>
            </div>

            <div class="total-poin-bar">
                <div class="total-label">Total Poin Keseluruhan</div>
                <div class="total-value">{{ $totalPoin }}</div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <div class="custom-pagination" id="paginationWrapper">
                    <a href="javascript:void(0)" id="prevBtn">Previous</a>
                    <span class="page-number" id="pageNumber">1</span>
                    <a href="javascript:void(0)" id="nextBtn" style="border-right: none;">Next</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDaftarSurat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0" style="background-color: #2E7D32; color: white;">
                    <h5 class="modal-title fs-6 fw-bold"><i class="fas fa-envelope-open-text me-2"></i> Daftar Arsip Surat Sanksi</h5>
                </div>
                <div class="modal-body p-0">
                    <div id="listSuratContainer"></div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal" style="box-shadow: none;">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    
    <script>
        function toggleSidebarMenu(element) { element.parentElement.classList.toggle('menu-open'); }
        function toggleUserMenu() { document.getElementById('userMenuBox').classList.toggle('show'); }
        window.onclick = function(e) { if (!e.target.closest('.user-dropdown-container')) { const box = document.getElementById('userMenuBox'); if(box) box.classList.remove('show'); } }

        function bukaModalSurat(fileString) {
            const container = document.getElementById('listSuratContainer');
            container.innerHTML = '';
            const files = fileString.split(',').filter(f => f.trim() !== '');
            
            if(files.length === 0) {
                container.innerHTML = '<div class="p-4 text-center text-muted">Tidak ada file surat tersedia.</div>';
            } else {
                files.forEach((file) => {
                    let fullFileName = file.trim().replace(/\\/g, '/');
                    let displayFileName = fullFileName.substring(fullFileName.indexOf('_') + 1);
                    const fileUrl = "{{ asset('uploads/surat_sanksi') }}/" + fullFileName;
                    
                    const div = document.createElement('div');
                    div.className = 'list-item-surat';
                    div.innerHTML = `
                        <div class="d-flex align-items-center">
                            <i class="fas fa-file-pdf text-danger fs-5 me-3"></i>
                            <span class="small text-dark fw-medium text-truncate" style="max-width: 200px;" title="${displayFileName}">${displayFileName}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="${fileUrl}" target="_blank" class="btn-modal-action">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                            <a href="${fileUrl}" download="${displayFileName}" class="btn-modal-action">
                                <i class="fas fa-download"></i> Unduh
                            </a>
                        </div>`;
                    container.appendChild(div);
                });
            }
            var modal = new bootstrap.Modal(document.getElementById('modalDaftarSurat'));
            modal.show();
        }
function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('l', 'mm', 'a4');
    const imgPath = "{{ asset('kop-surat.png') }}";
    const img = new Image();
    img.src = imgPath;

    img.onload = function() {
        try {
            doc.addImage(img, 'PNG', 10, 5, 277, 45);
            doc.setFont("helvetica", "bold");
            doc.setFontSize(14);
            const pageWidth = doc.internal.pageSize.getWidth();
            doc.text("REKAPITULASI PELANGGARAN", pageWidth / 2, 60, { align: "center" });

            const table = document.getElementById('tabelRiwayat');
            const bodyData = [];
            const rows = table.querySelectorAll('tbody tr');

            rows.forEach((row, index) => {
                const cells = row.cells;
               if (cells.length > 1) {
                    bodyData.push([
                        index + 1,
                        cells[1].innerText,
                        cells[2].innerText,
                        cells[6].innerText,
                        cells[7].innerText,
                        cells[8].innerText,
                        "", // Kolom kosong untuk Siswa
                        "", // Kolom kosong untuk Ortu
                        ""  // Kolom kosong untuk Guru
                    ]);
                }
            });

            doc.autoTable({
                startY: 68,
                theme: 'grid',
                // BARIS 1: Header Utama (Tanda Tangan di-span 3 kolom)
                head: [
                    [
                        { content: 'No', rowSpan: 2 },
                        { content: 'Tanggal', rowSpan: 2 },
                        { content: 'Nama Siswa', rowSpan: 2 },
                        { content: 'Jenis Pelanggaran', rowSpan: 2 },
                        { content: 'Pelanggaran', rowSpan: 2 },
                        { content: 'Poin', rowSpan: 2 },
                        { content: 'Tanda Tangan', colSpan: 3, halign: 'center' } // Ini yang membuat tulisan besar di atas
                    ],
                    // BARIS 2: Sub-Header untuk Tanda Tangan
                    [
                        'Siswa', 'Ortu', 'Guru'
                    ]
                ],
                body: bodyData,
                styles: { 
    fontSize: 8, 
    cellPadding: 3, 
    valign: 'middle', 
    halign: 'center',
    lineColor: [150, 150, 150], // Garis lebih lembut (abu-abu)
    lineWidth: 0.05 // Garis lebih tipis
},
margin: { left: 10 }, // Memastikan tabel mulai dari sisi kiri yang sama dengan Kop
                headStyles: { 
                    fillColor: [255, 255, 255], 
                    textColor: [0, 0, 0], 
                    fontStyle: 'bold'
                },
                columnStyles: {
                    0: { cellWidth: 10 },
                    1: { cellWidth: 22 },
                    2: { cellWidth: 35 },
                    3: { cellWidth: 35 },
                    4: { cellWidth: 78 },
                    5: { cellWidth: 15 },
                    6: { cellWidth: 27 }, // Box TTD Siswa
                    7: { cellWidth: 27 }, // Box TTD Ortu
                    8: { cellWidth: 27 }  // Box TTD Guru
                }
            });

          let finalY = doc.lastAutoTable.finalY;
doc.setFillColor(217, 217, 217);
// 14 adalah posisi mulai (kiri), 269 adalah lebar kotak supaya sama dengan tabel
doc.rect(10, finalY + 5, 276, 9, 'F');
doc.setFontSize(10);
doc.text("{{ $totalPoin }}", 283, finalY + 11, { align: "right" });
  // --- BAGIAN TANDA TANGAN (MODIFIKASI SHEILA) ---

// 1. Ambil posisi akhir tabel agar tanda tangan tidak menabrak tabel
const posisiTTD = finalY + 25;
const lebarKertas = doc.internal.pageSize.getWidth();

// 2. Tentukan posisi (Area Kanan)
const titikKanan = lebarKertas - 60; 
const awalGaris = titikKanan - 25;

doc.setFontSize(10);
doc.setFont("helvetica", "bold");
doc.text("Total Poin Keseluruhan", 15, finalY + 11);

// 3. Tulisan Jabatan
// SESUDAH (Pakai posisiTTD agar dia turun ke bawah)
doc.text("GURU BK", titikKanan, posisiTTD, { align: "center" });

// 4. Garis Nama
doc.line(awalGaris, posisiTTD + 22, titikKanan + 25, posisiTTD + 22);

// 5. Tulisan NIM/NIP
doc.text("NIM.", awalGaris, posisiTTD + 28);


            doc.save("Riwayat_Pelanggaran_{{ $siswa->Nama_Siswa }}.pdf");
        } catch (e) { 
            console.error(e);
            alert("Gagal mengunduh PDF."); 
        }
    };
}

        // --- LOGIKA PAGINATION DENGAN EFEK VISUAL ---
        let currentPage = 1;
        const entriesSelect = document.getElementById('entriesSelect');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const pageNumberSpan = document.getElementById('pageNumber');

        function updateTable() {
            const rowsPerPage = parseInt(entriesSelect.value);
            const rows = Array.from(document.querySelectorAll('.data-row'));
            const totalRows = rows.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;

            if (currentPage > totalPages) currentPage = totalPages;
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            rows.forEach((row, index) => {
                row.style.display = (index >= start && index < end) ? '' : 'none';
            });

            pageNumberSpan.innerText = currentPage;

            // Update status tombol (Visual Disabled)
            if (currentPage === 1) {
                prevBtn.classList.add('disabled');
            } else {
                prevBtn.classList.remove('disabled');
            }

            if (currentPage === totalPages) {
                nextBtn.classList.add('disabled');
            } else {
                nextBtn.classList.remove('disabled');
            }
        }

        entriesSelect.addEventListener('change', () => { currentPage = 1; updateTable(); });
        
        prevBtn.addEventListener('click', (e) => { 
            e.preventDefault();
            if (currentPage > 1) { 
                currentPage--; 
                updateTable(); 
            } 
        });

        nextBtn.addEventListener('click', (e) => { 
            e.preventDefault();
            const rowsPerPage = parseInt(entriesSelect.value);
            const totalRows = document.querySelectorAll('.data-row').length;
            if (currentPage < Math.ceil(totalRows / rowsPerPage)) { 
                currentPage++; 
                updateTable(); 
            } 
        });

        document.addEventListener('DOMContentLoaded', updateTable);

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