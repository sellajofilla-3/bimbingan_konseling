<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Data Pelanggaran - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; cursor: pointer; }
        .sidebar .nav-link:hover { background-color: rgba(255, 255, 255, 0.15); color: white; }
        .submenu { list-style: none; padding-left: 55px; display: none; margin-bottom: 5px; }
        .submenu li a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; display: block; padding: 5px 0; transition: 0.3s; }
        .submenu li a:hover { color: white; }
        .rotate-icon { transition: 0.3s; margin-left: auto; }
        .menu-open .rotate-icon { transform: rotate(180deg); }
        .menu-open .submenu { display: block; }
        .main-content { margin-left: 250px; }

        /* HEADER & DROPDOWN */
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; min-height: 70px; }
        .user-dropdown-container { position: relative; }
        .dropdown-box { position: absolute; right: 0; top: 45px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 140px; display: none; overflow: hidden; border: 1px solid #eee; z-index: 1050; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; border: none; background: none; width: 100%; text-align: left; transition: 0.2s; cursor: pointer; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 14px; color: #777; margin-right: 8px; }
        
        .content-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; }
        .table-title { font-size: 24px; font-weight: bold; color: #333; margin-bottom: 10px; }

  /* 1. Kunci di Class Utama - Biar tajam terus setelah milih (setelah refresh) */
.period-select {
    height: 40px;
    width: 220px !important;
    height: 40px;
    min-width: 180px;
    /* Gunakan 2px dan warna gelap (#495057 atau #333) biar tegas */
    border: 1px solid #495057 !important; 
    border-radius: 6px;
    padding: 5px 10px;
    background-color: #ffffff !important;
    color: #212529 !important;
    font-weight: 400; /* Biar teksnya juga ikut tajam */
    outline: none !important;
    box-shadow: none !important;
    cursor: pointer;
}

/* 2. Kondisi Hover (Kursor di atasnya) - Samakan warnanya */
.period-select:hover {
    border-color: #212529 !important; /* Agak gelapin dikit biar ada rasa interaksi */
}

/* 3. Kondisi Focus/Active (Pas diklik) - WAJIB sama tebalnya */
.period-select:focus, 
.period-select:active {
    border: 1px solid #495057 !important; 
    outline: none !important;
    box-shadow: none !important;
}

/* Jarak antar dropdown */
.d-flex.gap-2 {
    gap: 10px !important; /* Gunakan gap langsung di parent biar rapi */
}

        .btn-download { background-color: #2E7D32; color: white !important; border: none; padding: 8px 15px; border-radius: 4px; font-size: 14px; text-decoration: none; transition: 0.3s; cursor: pointer; display: inline-flex; align-items: center; }
        .btn-download:hover { background-color: #1b5e20; color: white !important; }
        
        /* PERBAIKAN: JUDUL TABEL JADI PUTIH */
        .table thead th { background-color: #ffffff !important; color: #333; border: 1px solid #dee2e6; font-weight: 600; text-align: center; font-size: 14px; padding: 12px; vertical-align: middle; }
        
        .table tbody td { vertical-align: middle; text-align: center; font-size: 14px; padding: 12px; border: 1px solid #dee2e6; }
        .text-start { text-align: left !important; }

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
   #filterForm {
        display: flex !important;
        flex-direction: row !important; /* Paksa sejajar samping */
        flex-wrap: wrap !important;    /* Biar kalau gak muat otomatis turun rapi */
        gap: 8px !important;
        width: 100% !important;
    }

    /* Targetkan semua select di dalam filter */
    #filterForm select, 
    .period-select {
        flex: 1 1 calc(45%); /* Ini kuncinya: bagi 2 kolom (45% agar ada sisa gap) */
        width: auto !important;
        min-width: 140px !important; 
        font-size: 12px !important; 
        padding: 8px !important;
        height: auto !important;
        justify-content: flex-start;
    }

    /* Khusus untuk dropdown yang mungkin isinya panjang agar tidak numpuk */
    .form-select {
        background-position: right 5px center !important; /* Geser panah dikit ke kanan */
        padding-right: 20px !important;
        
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
            <div class="menu-item menu-open">
                <div class="nav-link" onclick="toggleSidebarMenu(this)">
                    <i class="fas fa-chart-bar fa-fw me-3"></i> Rekap 
                    <i class="fas fa-chevron-down rotate-icon" style="font-size: 10px;"></i>
                </div>
                <ul class="submenu">
                    <li><a href="{{ route('rekap.pelanggaran') }}" style="color: white; font-weight: bold;">Rekap Pelanggaran</a></li>
                    <li><a href="{{ route('rekap.konseling') }}">Rekap Konseling</a></li>
                    <li><a href="{{ route('rekap.kirim.index') }}">Kirim Rekap</a></li>
                </ul>
            </div>
        </nav>
    </div>

    <div class="main-content">
      <div class="header-top">
    <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
        <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
    </button>
            <div class="user-dropdown-container">
                <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu()">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #2E7D32; overflow: hidden; color: white;">
                        @if(Auth::guard('guru')->user() && Auth::guard('guru')->user()->Foto_Profil)
                            <img src="{{ asset('storage/profile/' . Auth::guard('guru')->user()->Foto_Profil) }}?v={{ time() }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <span class="fw-medium text-secondary me-2">{{ Auth::guard('guru')->user()->Nama_Guru ?? 'Guru BK' }}</span>
                    <i class="fas fa-chevron-down text-secondary" style="font-size: 10px;"></i>
                </div>
                
                <div class="dropdown-box" id="userMenuBox">
                    <a href="/profile-guru" class="dropdown-item-custom">
                        <i class="fas fa-user-circle"></i> Profile
                    </a>
                    <form action="/logout" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item-custom border-0 bg-transparent w-100 text-start">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="table-title">Rekapitulasi Data Pelanggaran</div>
                <button type="button" onclick="downloadRekapPDF()" class="btn-download">
                    <i class="fas fa-download me-2"></i> Download
                </button>
            </div>

           <div class="d-flex justify-content-end mb-4 mt-2">
    <form action="{{ route('rekap.pelanggaran') }}" method="GET" id="filterForm" class="d-flex align-items-center gap-2">
        
        <select name="periode" class="form-select period-select" onchange="this.form.submit()">
            <option value="" disabled selected hidden>Pilih Tahun Ajaran</option>
            @foreach($daftarPeriode as $value => $label)
                <option value="{{ $value }}" {{ request('periode') == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <select name="kategori" class="form-select period-select" onchange="this.form.submit()">
    @if(!request()->has('kategori') || request('kategori') == '')
        <option value="" disabled selected hidden>Pilih Jenis Pelanggaran</option>
    @endif
    
    <option value="" {{ request()->has('kategori') && request('kategori') == '' ? 'selected' : '' }}>
        Semua
    </option>
    <option value="Akademik" {{ request('kategori') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
    <option value="Sosial" {{ request('kategori') == 'Sosial' ? 'selected' : '' }}>Sosial</option>
    <option value="Non Akademik" {{ request('kategori') == 'Non Akademik' ? 'selected' : '' }}>Non Akademik</option>
</select>

        <select name="kelas" class="form-select period-select" onchange="this.form.submit()">
    @if(!request()->has('kelas'))
        <option value="" disabled selected hidden>Pilih Kelas</option>
    @endif
    
    <option value="" {{ request()->has('kelas') && request('kelas') == '' ? 'selected' : '' }}>
        Semua Kelas
    </option>
    
    @foreach($daftarKelas as $k)
        <option value="{{ $k->Kelas }}" {{ request('kelas') == $k->Kelas ? 'selected' : '' }}>
            {{ $k->Kelas }}
        </option>
    @endforeach
</select>
    </form>
</div>

            <div class="table-responsive">
                <table id="tabelRekap" class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="50">NO</th>
                            <th>Tanggal</th>
                            <th>Nama Siswa</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Pelanggaran</th>
                            <th>Poin</th>
                            <th>Sanksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataPelanggaran as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->Tanggal ? date('d/m/Y', strtotime($item->Tanggal)) : '-' }}</td>
                            <td class="text-start">{{ $item->Nama_Siswa }}</td>
                            <td>{{ $item->NISN }}</td>
                            <td>{{ $item->Kelas }}</td>
                            <td>{{ $item->Jenis_Kelamin }}</td>
                            <td>{{ $item->Jenis_Pelanggaran }}</td>
                            <td class="text-start">{{ $item->Pelanggaran }}</td>
                            <td>{{ $item->Poin }}</td>
                            <td class="text-start">{{ $item->Sanksi }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">Belum ada data pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function toggleSidebarMenu(element) { element.parentElement.classList.toggle('menu-open'); }
    function toggleUserMenu() { document.getElementById('userMenuBox').classList.toggle('show'); }
    
    window.onclick = function(e) { 
        if (!e.target.closest('.user-dropdown-container')) { 
            const box = document.getElementById('userMenuBox');
            if(box) box.classList.remove('show'); 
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
    
        function downloadRekapPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('l', 'mm', 'a4');
            const imgPath = "{{ asset('kop-surat.png') }}";
            const img = new Image();
            img.src = imgPath;


            const selectElement = document.querySelector('.period-select');
            const selectedText = selectElement.options[selectElement.selectedIndex].text;
            const fileNamePeriode = selectedText.replace(/[/\\?%*:|"<>]/g, '-');

            const selectKategori = document.querySelector('select[name="kategori"]');
const selectedKategori = selectKategori.options[selectKategori.selectedIndex].text;
const fileNameKategori = selectedKategori.replace(/\s+/g, '_');

            // --- TAMBAHAN: Mengambil data Kelas ---
const selectKelas = document.querySelector('select[name="kelas"]');
const selectedKelas = selectKelas.options[selectKelas.selectedIndex].text;
const fileNameKelas = selectedKelas.replace(/[/\\?%*:|"<>]/g, '-').replace(/\s+/g, '_');

            img.onload = function() {
                try {
                    doc.addImage(img, 'PNG', 10, 5, 277, 45);
                    doc.setFont("helvetica", "bold");
                    doc.setFontSize(14);
                    const pageWidth = doc.internal.pageSize.getWidth();
                    
                    doc.text("REKAPITULASI DATA PELANGGARAN SISWA", pageWidth / 2, 60, { align: "center" });
                    
                    doc.setFontSize(11);
                    doc.setFont("helvetica", "normal");
                    doc.text("Periode: " + selectedText, pageWidth / 2, 66, { align: "center" });

                    doc.autoTable({
                        html: '#tabelRekap',
                        startY: 72,
                        theme: 'grid',
                        styles: { fontSize: 7, cellPadding: 2, valign: 'middle', halign: 'center', overflow: 'linebreak' },
                        /* PERBAIKAN: HEADSTYLES FILLCOLOR JADI PUTIH */
                        headStyles: { fillColor: [255, 255, 255], textColor: [51, 51, 51], fontStyle: 'bold', lineWidth: 0.2, lineColor: [222, 226, 230] },
                        columnStyles: { 2: { halign: 'left' }, 7: { halign: 'left' }, 9: { halign: 'left' } }
                    });

                    doc.save("Rekap_Pelanggaran_" + fileNamePeriode + "_" + fileNameKategori + "_" + fileNameKelas + ".pdf");
                } catch (e) {
                    console.error(e);
                    alert("Gagal membuat PDF.");
                }
            };

            img.onerror = function() {
                const docSimple = new jsPDF('l', 'mm', 'a4');
                docSimple.setFontSize(14);
                docSimple.text("REKAPITULASI DATA PELANGGARAN SISWA", 148, 20, { align: "center" });
                docSimple.setFontSize(11);
                docSimple.text("Periode: " + selectedText, 148, 28, { align: "center" });
                docSimple.autoTable({ 
                    html: '#tabelRekap', 
                    startY: 35,
                    headStyles: { fillColor: [255, 255, 255], textColor: [51, 51, 51], fontStyle: 'bold' }
                });
                docSimple.save("Rekap_Pelanggaran_" + fileNamePeriode + "_" + fileNameKelas + ".pdf");
            };
        }
    </script>
</body>
</html>