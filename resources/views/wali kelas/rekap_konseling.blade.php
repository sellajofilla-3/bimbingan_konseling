<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Pelanggaran - Wali Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Gunakan CSS yang sama dengan file dashboard/rekap file lain agar konsisten -->
    <style>
        /* CSS Sidebar & Layout diambil dari referensi file pertama kamu */
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .sidebar { background-color: #2E7D32; min-height: 100vh; color: white; width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; }
        .sidebar .nav-link { color: white; margin: 2px 15px; border-radius: 5px; display: flex; align-items: center; text-decoration: none; padding: 10px; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.15); color: white; }
        .main-content { margin-left: 250px; min-height: 100vh; }
        .header-top { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .content-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 30px; }
        .table-title { font-size: 20px; font-weight: bold; color: #333; margin-bottom: 5px; }
        .table-subtitle { font-size: 13px; color: #777; margin-bottom: 25px; }
        .dropdown-box { position: absolute; right: 0; top: 50px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 170px; display: none; z-index: 1050; padding: 5px 0; }
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 8px 15px; font-size: 13px; color: #666; display: flex; align-items: center; text-decoration: none; border: none; background: none; width: 100%; text-align: left; transition: 0.2s; cursor: pointer; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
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

        /* TABLE CARD STYLE */
        .content-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 30px; }
        .table-title { font-size: 20px; font-weight: bold; color: #333; margin-bottom: 5px; }
        .table-subtitle { font-size: 13px; color: #777; margin-bottom: 25px; }

        .form-select:focus {
    background-color: white !important; /* Memastikan latar tetap putih */
    border-color: #ced4da !important;    /* Warna border standar */
    box-shadow: none !important;         /* Hilangkan bayangan biru */
    outline: none !important;
}
 .btn-download { background-color: #2E7D32; color: white !important; border: none; padding: 8px 15px; border-radius: 4px; font-size: 14px; text-decoration: none; transition: 0.3s; cursor: pointer; display: inline-flex; align-items: center; }
        .btn-download:hover { background-color: #1b5e20; color: white !important; }
        /* Membuat judul tabel rata tengah */
#tabelRekap thead th {
    text-align: center;
    vertical-align: middle;
    background-color: #f8f9fa; /* Opsional: beri warna latar abu-abu muda agar header lebih menonjol */
}
#tabelRekap {
        width: 100% !important;
        table-layout: fixed; 
    }

    /* Pengaturan lebar kolom yang lebih proporsional */
    #tabelRekap th:nth-child(1), #tabelRekap td:nth-child(1) { width: 5%; }  /* NO */
    #tabelRekap th:nth-child(2), #tabelRekap td:nth-child(2) { width: 12%; } /* Tanggal (sudah diperlebar) */
    #tabelRekap th:nth-child(3), #tabelRekap td:nth-child(3) { width: 18%; } /* Nama Siswa (diperlebar agar tidak bertingkat) */
    #tabelRekap th:nth-child(4), #tabelRekap td:nth-child(4) { width: 10%; } /* Topik */
    #tabelRekap th:nth-child(5), #tabelRekap td:nth-child(5) { width: 20%; } /* Peristiwa */
    #tabelRekap th:nth-child(6), #tabelRekap td:nth-child(6) { width: 20%; } /* Penyelesaian */
    #tabelRekap th:nth-child(7), #tabelRekap td:nth-child(7) { width: 15%; } /* Keterangan */

    /* Menjaga teks agar tetap rapi */
    #tabelRekap td {
        vertical-align: top;
        word-wrap: break-word;
        padding: 8px; /* Tambahkan sedikit padding agar tidak terlalu mepet */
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
}
    </style>
</head>
<body>


    @php $guru = Auth::guard('wali_kelas')->user(); @endphp

    <!-- SIDEBAR -->
       <div class="sidebar">
        <div class="pt-4 px-4 pb-2">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-bars me-3 fs-4" id="closeSidebar" style="cursor:pointer;"></i>
                <span class="fw-bold fs-5">Dashboard</span>
            </div>
            <small class="text-uppercase opacity-50 fw-bold" style="font-size: 10px;">DAFTAR MENU</small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="/dashboard_wali_kelas"><i class="fas fa-home fa-fw me-3"></i> Dashboard</a>
             <a class="nav-link" href="/wali-kelas/rekap-masuk"><i class="fas fa-chart-bar fa-fw me-3"></i> Rekap Pelanggaran</a>
           <a class="nav-link  active" href="{{ route('rekap.wali.konseling') }}">  <i class="fas fa-comments fa-fw me-3"></i> Rekap Konseling</a>
            </div>
        </nav>
    

    <!-- MAIN CONTENT -->
    <div class="main-content">
     <div class="header-top d-flex align-items-center" style="padding: 10px 15px; min-height: 60px;">
    <button class="btn d-md-none border-0 p-0 me-2 ms-3" id="menuToggle" style="z-index: 1001;">
        <i class="fas fa-bars" style="font-size: 22px; color: #2E7D32;"></i>
    </button>
    
    <div style="flex-grow: 1;"></div>

    <div class="user-dropdown-container">
        <div class="d-flex align-items-center" style="cursor: pointer;" onclick="toggleUserMenu(event)">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background-color: #2E7D32; color: white; overflow: hidden;">
                @if($guru->Foto_Profil)
                    <img src="{{ asset('storage/profile/wali/'.$guru->Foto_Profil) }}?t={{ time() }}" 
                         style="width: 100%; height: 100%; object-fit: cover;"
                         onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($guru->Nama_Lengkap) }}&background=2E7D32&color=fff';">
                @else
                    <i class="fas fa-user"></i>
                @endif
            </div>
            <span class="fw-medium text-secondary me-2">{{ $guru->Nama_Lengkap }}</span>
            <i class="fas fa-chevron-down text-secondary" style="font-size: 10px;"></i>
        </div>

        <div class="dropdown-box" id="userMenuBox">
            <a href="/profile-wali-kelas" class="dropdown-item-custom"><i class="far fa-user"></i> <span>Profile</span></a>
            <a href="javascript:void(0)" class="dropdown-item-custom" data-bs-toggle="modal" data-bs-target="#modalGantiPassword"><i class="fas fa-sync-alt"></i> <span>Ubah Password</span></a>
            <div style="border-top: 1px solid #eee; margin: 5px 0;"></div>
            <form action="/logout" method="POST" class="m-0">
                @csrf
                <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></button>
            </form>
        </div>
    </div>
</div>
      
      <div class="content-card">
    <div class="d-flex justify-content-between align-items-start">
        <div class="table-title">Rekapitulasi Data Konseling</div>
        <button type="button" onclick="downloadRekapPDF()" class="btn-download">
            <i class="fas fa-download me-2"></i> Download
        </button>
    </div>

    <form action="{{ route('rekap.wali.konseling') }}" method="GET" class="d-flex align-items-center gap-2 mb-4 mt-2">
    <select name="periode" class="form-select period-select" onchange="this.form.submit()">
        <option value="" disabled selected hidden>Pilih Tahun Ajaran</option>
        @foreach($daftarPeriode as $value => $label)
            <option value="{{ $value }}" {{ request('periode') == $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>


       <select name="topik" class="form-select period-select" onchange="this.form.submit()">
    @if(!request()->has('topik') || request('topik') == '')
        <option value="" disabled selected hidden>Pilih Topik</option>
    @endif

    <option value="">Semua</option>
    <option value="Pelecehan Seksual" {{ request('topik') == 'Pelecehan Seksual' ? 'selected' : '' }}>Pelecehan Seksual</option>
    <option value="Bullying" {{ request('topik') == 'Bullying' ? 'selected' : '' }}>Bullying</option>
    <option value="Keluarga" {{ request('topik') == 'Keluarga' ? 'selected' : '' }}>Keluarga</option>
    <option value="Perencanaan Karier" {{ request('topik') == 'Perencanaan Karier' ? 'selected' : '' }}>Perencanaan Karier</option>
    <option value="Akademik" {{ request('topik') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
</select>
    </form> 
   <div class="table-responsive">
    <table class="table table-bordered" id="tabelRekap">
       <thead>
    <tr>
        <th>NO</th>
        <th>Tanggal</th>
        <th>Nama Siswa</th>
        <th>Topik</th>
        <th>Peristiwa</th>
        <th>Penyelesaian</th>
        <th>Keterangan</th>
    </tr>
</thead>
<tbody>
   <tbody>
   <tbody>
    @forelse($dataKonseling as $key => $item) 
    <tr>
        <td class="text-center">{{ $key + 1 }}</td>
        <td class="text-center">{{ $item->Tanggal ? date('d/m/Y', strtotime($item->Tanggal)) : '-' }}</td>
        <td class="text-start">{{ $item->Nama_Siswa }}</td>
        
        {{-- SEKARANG YANG DIPANGGIL ADALAH Nama_Topik --}}
        <td>{{ $item->Nama_Topik }}</td> 
        
        <td class="text-start">{{ $item->Peristiwa }}</td>
        <td class="text-start">{{ $item->Penyelesaian }}</td>
        <td class="text-start">{{ $item->Keterangan }}</td>
    </tr>
    @empty
    <tr><td colspan="7" class="text-center">Data tidak ditemukan.</td></tr>
    @endforelse
</tbody>
    </table>
</div>

    <div class="modal fade" id="modalGantiPassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none;">
                <div class="modal-header" style="border-bottom: none; padding: 25px 30px 10px;">
                    <h5 class="modal-title fw-bold" style="color: #2E7D32;"><i class="fas fa-key me-2"></i> Ubah Password</h5>
                </div>
                <form action="/update-password-wali" method="POST">
                    @csrf
                   <div class="modal-body" style="padding: 10px 30px 30px;">
    <p class="text-secondary small mb-4">Silakan masukkan password baru Anda.</p> <div class="mb-4">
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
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

        function toggleSidebarMenu(element) { 
            element.parentElement.classList.toggle('menu-open'); 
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

    // AMBIL DATA FILTER
    const selectElement = document.querySelector('.period-select');
    const selectedText = selectElement.options[selectElement.selectedIndex].text;
    const fileNamePeriode = selectedText.replace(/[/\\?%*:|"<>]/g, '-');

    // PERBAIKAN: Ambil nilai Topik dengan benar
    const selectTopik = document.querySelector('select[name="topik"]');
    const selectedTopikText = selectTopik.options[selectTopik.selectedIndex].text;
    const fileNameTopik = selectedTopikText.replace(/\s+/g, '_'); // Mengganti spasi jadi underscore

    img.onload = function() {
        try {
            // ... (kode addImage, doc.text, doc.autoTable tetap sama) ...
            doc.addImage(img, 'PNG', 10, 5, 277, 45);
            doc.setFont("helvetica", "bold");
            doc.setFontSize(14);
            const pageWidth = doc.internal.pageSize.getWidth();
            doc.text("REKAPITULASI DATA KONSELING SISWA", pageWidth / 2, 60, { align: "center" });
            
            doc.setFontSize(11);
            doc.setFont("helvetica", "normal");
            doc.text("Periode: " + selectedText, pageWidth / 2, 66, { align: "center" });

            doc.autoTable({
                html: '#tabelRekap',
                startY: 72,
                theme: 'grid',
                styles: { fontSize: 7, cellPadding: 2, valign: 'middle', halign: 'center' },
                headStyles: { fillColor: [255, 255, 255], textColor: [51, 51, 51], fontStyle: 'bold', lineWidth: 0.2, lineColor: [222, 226, 230] }
            });

            // PERBAIKAN: Gunakan variabel fileNameTopik, bukan fileNameKategori
            doc.save("Rekap_Konseling_" + fileNamePeriode + "_" + fileNameTopik + ".pdf");
            
        } catch (e) {
            console.error(e);
            alert("Gagal membuat PDF: " + e.message); // Menampilkan pesan error asli agar tahu letak salahnya
        }
    };
    
    img.onerror = function() {
        alert("Gambar kop surat tidak ditemukan, periksa path gambar.");
    };
}

</script>
</body>
</html>