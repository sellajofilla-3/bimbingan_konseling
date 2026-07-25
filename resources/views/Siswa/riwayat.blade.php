<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pelanggaran - {{ $siswa->Nama_Siswa }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.5.28/dist/jspdf.plugin.autotable.min.js"></script>
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.15); color: white; }
        .sidebar-header { padding: 20px 25px 10px; font-size: 10px; opacity: 0.5; text-transform: uppercase; font-weight: bold; }
        .main-content { margin-left: 250px; min-height: 100vh; }
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; min-height: 70px; }
        .notification-dropdown { position: absolute; right: 0; top: 45px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); width: 300px; display: none; overflow: hidden; border: 1px solid #eee; z-index: 1051; }
        .notification-dropdown.show { display: block; }
        .notif-header { background: #f8f9fa; padding: 12px 15px; border-bottom: 1px solid #eee; font-weight: bold; font-size: 14px; color: #333; }
        .notif-item { padding: 12px 15px; border-bottom: 1px solid #f1f1f1; display: flex; align-items: flex-start; text-decoration: none; color: inherit; transition: 0.2s; position: relative; }
        .notif-item:hover { background-color: #f0f7f0; }
        .notif-item.unread { background-color: #f0f9f0; }
        .notif-item.unread::after { content: ""; width: 8px; height: 8px; background-color: #2E7D32; border-radius: 50%; position: absolute; right: 15px; top: 18px; flex-shrink: 0; }
        .notif-icon { width: 32px; height: 32px; background: #e8f5e9; color: #2E7D32; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0; }
        .notif-body { flex: 1; padding-right: 20px; } 
        .notif-title { font-size: 13px; font-weight: 600; margin-bottom: 2px; color: #333; line-height: 1.3; }
        .notif-time { font-size: 11px; color: #999; }
        .badge-notif { position: absolute; top: -5px; right: -5px; background: #d32f2f; color: white; font-size: 9px; padding: 2px 5px; border-radius: 50%; border: 2px solid white; pointer-events: none; }
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 170px; display: none; overflow: hidden; border: 1px solid #eee; padding: 5px 0; z-index: 1050; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 8px 15px; font-size: 13px; color: #666; display: flex; align-items: center; text-decoration: none; border: none; background: none; width: 100%; text-align: left; transition: 0.2s; cursor: pointer; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 25px; font-size: 14px; color: #888; }
        .content-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; position: relative; }
        .table-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 25px; }
        .filter-text { font-size: 14px; color: #333; display: flex; align-items: center; }
        .show-select { border: 1px solid #333 !important; border-radius: 0 !important; height: 30px; width: 70px !important; padding: 0 5px 0 8px !important; box-shadow: none !important; font-size: 14px; cursor: pointer; background-position: right 8px center !important; background-size: 10px !important; }
        .table { width: 100%; border-collapse: collapse; }
        .table thead th { background-color: #f8f9fa; color: #333; border: 1px solid #dee2e6; font-weight: 600; text-align: center; font-size: 13px; padding: 15px 10px; vertical-align: middle; white-space: nowrap; }
        .table tbody td { background-color: #ffffff; vertical-align: middle; text-align: center; font-size: 13px; padding: 12px; border: 1px solid #dee2e6; color: #333; }
        .text-start-custom { text-align: left !important; padding-left: 15px !important; }
        .total-poin-bar { background-color: #D9D9D9; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; margin-top: 15px; border-radius: 4px; border: 1px solid #ccc; }
        .total-label, .total-value { font-size: 14px; font-weight: bold; color: #000; }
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
        .btn-download { background-color: #2E7D32; color: white !important; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .btn-download:hover { background-color: #1b5e20; }
        .custom-pagination { display: flex; border: 1px solid #dee2e6; border-radius: 4px; overflow: hidden; width: fit-content; }
        .custom-pagination a, .custom-pagination span { padding: 8px 16px; text-decoration: none; color: #6c757d; background: white; border-right: 1px solid #dee2e6; font-size: 14px; cursor: pointer; }
        .custom-pagination .page-number { background-color: #2E7D32; color: white; font-weight: bold; }
        .custom-pagination a.disabled { pointer-events: none; opacity: 0.5; background-color: #fdfdfd; }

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
            <a class="nav-link active" href="{{ route('siswa.riwayat') }}"><i class="fas fa-history fa-fw me-3"></i> Riwayat Pelanggaran</a>
            <a class="nav-link" href="{{ route('siswa.layanan') }}"><i class="fas fa-comments fa-fw me-3"></i> Layanan Konseling</a>
            <a class="nav-link" href="{{ route('siswa.riwayat_konseling') }}"><i class="fas fa-book fa-fw me-3"></i> Riwayat Konseling</a>
        </nav>
    </div>

    <div class="main-content">
        <!-- 1. Pastikan header-top menggunakan d-flex -->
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
                                <div class="p-4 text-center text-muted"><small>Tidak ada notifikasi baru</small></div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="user-dropdown-container">
                    <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu(event)">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #2E7D32; color: white; overflow: hidden;">
                            @if($siswa->Foto_Profil)
                                <img src="{{ asset('storage/profile/siswa/'.$siswa->Foto_Profil) }}?t={{ time() }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($siswa->Nama_Siswa) }}&background=2E7D32&color=fff';">
                            @else
                                <i class="fas fa-user" style="font-size: 14px;"></i>
                            @endif
                        </div>
                        <span class="fw-medium text-secondary me-2">{{ $siswa->Nama_Siswa }}</span>
                        <i class="fas fa-chevron-down text-secondary" style="font-size: 10px;"></i>
                    </div>
                    <div class="dropdown-box" id="userMenuBox">
                        <a href="/profile-siswa" class="dropdown-item-custom"><i class="far fa-user"></i> <span>Profile</span></a>
                        <a href="javascript:void(0)" class="dropdown-item-custom" data-bs-toggle="modal" data-bs-target="#modalGantiPassword"><i class="fas fa-sync-alt"></i> <span>Ubah Password</span></a>
                        <div style="border-top: 1px solid #eee; margin: 5px 0;"></div>
                        <form action="/logout" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="table-title">Rekapitulasi Pelanggaran</div>

           <div class="mb-4 d-flex flex-wrap gap-2">
    <a href="{{ route('siswa.riwayat') }}" 
       class="btn {{ !request('filter') ? 'btn-success' : 'btn-outline-success' }} btn-sm px-3 shadow-sm d-flex align-items-center justify-content-center">
        <i class="fas fa-layer-group me-2"></i> Semua
    </a>

    <a href="{{ route('siswa.riwayat', ['filter' => 'Akademik']) }}" 
       class="btn {{ request('filter') == 'Akademik' ? 'btn-primary' : 'btn-outline-primary' }} btn-sm px-3 shadow-sm d-flex align-items-center justify-content-center">
        <i class="fas fa-book me-2"></i> Akademik
    </a>

    <a href="{{ route('siswa.riwayat', ['filter' => 'Non Akademik']) }}" 
       class="btn {{ request('filter') == 'Non Akademik' ? 'btn-warning' : 'btn-outline-warning' }} btn-sm px-3 shadow-sm d-flex align-items-center justify-content-center">
        <i class="fas fa-running me-2"></i> Non Akademik
    </a>

    <a href="{{ route('siswa.riwayat', ['filter' => 'Sosial']) }}" 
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
                    </select> Entries
                </div>
                <a href="javascript:void(0)" onclick="downloadPDF()" class="btn-download">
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
                            <th rowspan="2">Jenis Pelanggaran</th>
                            <th rowspan="2">Pelanggaran</th>
                            <th rowspan="2" style="width: 60px;">Poin</th>
                            <th rowspan="2">Sanksi</th>
                            <th colspan="3">Tanda Tangan</th>
                        </tr>
                        <tr>
                            <th>Siswa</th><th>Ortu</th><th>Guru</th>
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
                            <td>{{ $item->Jenis_Pelanggaran }}</td>
                            <td class="text-start-custom">{{ $item->Pelanggaran }}</td>
                            <td style="font-weight: bold; color: #000;">{{ $item->poin_tercatat }}</td>
                            <td class="text-start-custom">{{ $item->Sanksi }}</td>
                            <td></td><td></td><td></td>
                        </tr>
                        @empty
                        <tr id="emptyRow"><td colspan="12" class="text-center py-4">Belum ada riwayat pelanggaran.</td></tr>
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
       function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('l', 'mm', 'a4');
    const imgPath = "{{ asset('kop-surat.png') }}";
    const img = new Image();
    img.src = imgPath;

    img.onload = function() {
        try {
            // 1. Tambahkan Kop Surat
            doc.addImage(img, 'PNG', 10, 5, 277, 45);
            doc.setFont("helvetica", "bold");
            doc.setFontSize(14);
            const pageWidth = doc.internal.pageSize.getWidth();
            doc.text("REKAPITULASI PELANGGARAN", pageWidth / 2, 60, { align: "center" });

            // 2. Ambil Data Manual (Melompati kolom NISN & Kelas di akun siswa)
            const table = document.getElementById('tabelRiwayat');
            const bodyData = [];
            const rows = table.querySelectorAll('tbody tr');

            rows.forEach((row, index) => {
                const cells = row.cells;
                if (cells.length > 0) {
                    bodyData.push([
                        index + 1,              // No
                        cells[1].innerText,      // Tanggal
                        cells[2].innerText,      // Nama Siswa
                        cells[5].innerText,      // Jenis Pelanggaran (Lompat ke indeks 5)
                        cells[6].innerText,      // Pelanggaran (Lompat ke indeks 6)
                        cells[7].innerText,      // Poin (Lompat ke indeks 7)
                        "", "", ""               // Kolom kosong untuk Siswa, Ortu, Guru
                    ]);
                }
            });

            // 3. Buat Tabel dengan Header Bertingkat (Sama seperti Guru BK)
            doc.autoTable({
                startY: 68,
                theme: 'grid',
                margin: { left: 10 },
                head: [
                    [
                        { content: 'No', rowSpan: 2 },
                        { content: 'Tanggal', rowSpan: 2 },
                        { content: 'Nama Siswa', rowSpan: 2 },
                        { content: 'Jenis Pelanggaran', rowSpan: 2 },
                        { content: 'Pelanggaran', rowSpan: 2 },
                        { content: 'Poin', rowSpan: 2 },
                        { content: 'Tanda Tangan', colSpan: 3, halign: 'center' }
                    ],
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
                    lineColor: [150, 150, 150],
                    lineWidth: 0.05 
                },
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

            // 4. Baris Total Poin
            let finalY = doc.lastAutoTable.finalY;
            doc.setFillColor(217, 217, 217);
            doc.rect(10, finalY + 5, 276, 9, 'F');
            doc.setFontSize(10);
            doc.setFont("helvetica", "bold");
            doc.text("Total Poin Keseluruhan", 15, finalY + 11);
            doc.text("{{ $totalPoin }}", 283, finalY + 11, { align: "right" });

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

        function toggleUserMenu(e) { e.stopPropagation(); document.getElementById('userMenuBox')?.classList.toggle('show'); document.getElementById('notifMenuBox')?.classList.remove('show'); }
        function toggleNotifMenu(e) { e.stopPropagation(); document.getElementById('notifMenuBox')?.classList.toggle('show'); document.getElementById('userMenuBox')?.classList.remove('show'); }
        document.addEventListener('click', function(e) { if (!e.target.closest('.user-dropdown-container')) document.getElementById('userMenuBox')?.classList.remove('show'); if (!e.target.closest('#notifArea')) document.getElementById('notifMenuBox')?.classList.remove('show'); });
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
        let currentPage = 1;
        const entriesSelect = document.getElementById('entriesSelect');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const pageNumberSpan = document.getElementById('pageNumber');

        function updateTable() {
            const rowsPerPage = parseInt(entriesSelect.value);
            const rows = Array.from(document.querySelectorAll('.data-row'));
            const totalPages = Math.ceil(rows.length / rowsPerPage) || 1;

            if (currentPage > totalPages) currentPage = totalPages;
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            rows.forEach((row, index) => {
                row.style.display = (index >= start && index < end) ? '' : 'none';
            });

            pageNumberSpan.innerText = currentPage;
            prevBtn.classList.toggle('disabled', currentPage === 1);
            nextBtn.classList.toggle('disabled', currentPage === totalPages);
        }

        

        entriesSelect.addEventListener('change', () => { currentPage = 1; updateTable(); });
        prevBtn.addEventListener('click', (e) => { e.preventDefault(); if (currentPage > 1) { currentPage--; updateTable(); } });
        nextBtn.addEventListener('click', (e) => { e.preventDefault(); currentPage++; updateTable(); });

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