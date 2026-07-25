<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pelanggaran Siswa - Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS ASLI TIDAK DIUBAH SAMA SEKALI, HANYA MENYESUAIKAN HOVER BUTTON */
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; }
       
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
        .dropdown-box.show { display: block; }
        .dropdown-item-custom { padding: 10px 15px; font-size: 13px; color: #444; display: flex; align-items: center; text-decoration: none; transition: 0.2s; border: none; background: none; width: 100%; text-align: left; }
        .dropdown-item-custom:hover { background: #f8f9fa; color: #2E7D32; }
        .dropdown-item-custom i { width: 20px; font-size: 12px; color: #777; margin-right: 8px; }
        .content-card { background: white; border-radius: 10px; padding: 0; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px; position: relative; }
        .card-header-custom { padding: 25px 30px; border-bottom: 1px solid #eee; background-color: #fff; }
        .card-title-custom { font-size: 22px; font-weight: bold; color: #333; margin: 0; }
        .btn-close-form { position: absolute; top: 25px; right: 30px; font-size: 22px; color: #888; text-decoration: none; transition: 0.3s; z-index: 10; }
        .btn-close-form:hover { color: #dc3545; transform: scale(1.1); }
        .form-container { padding: 40px 60px; }
        .form-label { font-weight: 600; color: #333; font-size: 15px; }
        .form-control, .form-select { background-color: #fff !important; border: 1px solid #ced4da; padding: 10px 12px; border-radius: 4px; transition: 0.2s; color: #333 !important; }
        .form-control:focus, .form-select:focus { border-color: #ced4da; box-shadow: none; outline: none; }
        .select-locked { cursor: default !important; pointer-events: none; opacity: 0.7; }
        
        /* BAGIAN TOMBOL DISAMAKAN DENGAN TAMBAH PELANGGARAN */
        .btn-green { background-color: #2E7D32; color: white; border: none; padding: 10px 35px; border-radius: 5px; font-weight: bold; transition: 0.3s; }
        .btn-green:hover { background-color: #388E3C; color: white; transform: translateY(-1px); }

        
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

    /* 1. Perbaikan Judul agar Satu Baris dan Geser ke Kiri */
    .card-title-custom, .table-title {
        font-size: 18px !important; /* Kecilkan sedikit ukuran font agar muat satu baris */
        white-space: nowrap !important; /* Paksa teks agar TIDAK pindah ke baris bawah */
        text-align: left !important;
        margin-left: -5px !important; /* Geser sedikit ke kiri sesuai keinginanmu */
        display: block !important;
        padding-right: 40px !important; /* Jarak aman agar tidak menabrak ikon silang */
    }

    /* 2. Pastikan header kartu memberikan ruang yang cukup */
    .card-header-custom {
        padding: 20px 15px !important; /* Perkecil padding samping agar teks bisa lebih ke pinggir */
    }

    /* 3. Atur posisi ikon silang agar tetap rapi di pojok */
    .btn-close-form {
        top: 15px !important;
        right: 15px !important;
    }

    /* --- SOLUSI INPUT PANJANG FULL --- */
    
    /* 1. Hilangkan padding di container utama form */
    .form-container {
        padding: 15px 10px !important;
    }

    /* 2. Reset Row agar tidak ada margin negatif yang bikin scroll horizontal */
    .mb-4.row, .mb-3.row, .row {
        display: block !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100% !important;
    }

    /* 3. PAKSA SEMUA KOLOM (KIRI & KANAN) JADI 100% DAN NOL PADDING */
    .col-sm-3, .col-sm-4, .col-sm-8, .col-sm-9, [class*="col-"] {
        width: 100% !important;
        max-width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    /* 4. Pastikan label nempel kiri */
    .form-label {
        text-align: left !important;
        display: block !important;
        margin-bottom: 5px !important;
    }

    /* 5. Paksa kotak input ambil sisa ruang yang ada */
    .form-control, .form-select, .input-group {
        width: 100% !important;
        max-width: 100% !important;
    }

    /* 3. Rapikan jarak antar baris input agar tidak terlalu renggang */
    .mb-4.row {
        margin-bottom: 15px !important;
        display: block !important; /* Paksa tumpuk vertikal */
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
                    <a href="/profile-guru" class="dropdown-item-custom"><i class="fas fa-user-circle"></i> Profile</a>
                    <form action="/logout" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="dropdown-item-custom w-100 border-0 bg-transparent text-start"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="content-card">
            <a href="/pelanggaran_siswa" class="btn-close-form"><i class="fas fa-times"></i></a>

            <div class="card-header-custom">
                <h1 class="card-title-custom">Input Pelanggaran Siswa</h1>
            </div>
            
            <div class="form-container">
                <form action="/simpan_pelanggaran_siswa" method="POST">
                    @csrf 
                   <input type="hidden" name="id_siswa" value="{{ $siswa->Id_Siswa }}">
                   <input type="hidden" id="poin_lama" value="{{ $poin_lama ?? 0 }}">

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Tanggal</label>
                        <div class="col-sm-8">
                            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Nama Siswa</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control bg-light" value="{{ $siswa->Nama_Siswa }}" readonly>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">NISN</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control bg-light" value="{{ $siswa->NISN }}" readonly>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Kelas</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control bg-light" value="{{ $siswa->Kelas }}" readonly>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Jenis Kelamin</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control bg-light" value="{{ $siswa->Jenis_Kelamin }}" readonly>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Jenis Pelanggaran</label>
                        <div class="col-sm-8">
                            <select name="jenis_pelanggaran" id="jenis_pelanggaran" class="form-select" required>
                                <option value="" selected disabled hidden>Pilih Jenis Pelanggaran</option>
                                @foreach($jenis_pelanggaran as $jp)
                                    <option value="{{ $jp->Jenis_Pelanggaran }}">{{ $jp->Jenis_Pelanggaran }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Pelanggaran</label>
                        <div class="col-sm-8">
                            <select name="id_pelanggaran" id="pelanggaran" class="form-select select-locked" required>
                                <option value="" selected disabled hidden>Pilih Pelanggaran</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Poin</label>
                        <div class="col-sm-8">
                            <input type="number" id="poin" class="form-control bg-light" readonly placeholder="0">
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
    <label class="col-sm-3 form-label text-start ps-5">Total Poin Keseluruhan</label>
    <div class="col-sm-8">
       <div class="p-2 px-3 border rounded bg-light">
            <strong id="total_poin_display" class="fs-5 text-danger">0</strong>
        </div>
    </div>
</div>

                    <div class="mb-5 row align-items-center">
                        <label class="col-sm-3 form-label text-start ps-5">Sanksi</label>
                        <div class="col-sm-8">
                            <select name="sanksi" class="form-select" required>
                                <option value="" selected disabled hidden>Pilih Sanksi</option>
                                <option value="Tidak Ada">Tidak Ada</option>
                                <option value="Peringatan">Peringatan</option>
                                <option value="Perjanjian 1">Perjanjian 1</option>
                                <option value="Perjanjian 2">Perjanjian 2</option>
                                <option value="Panggilan Orang Tua">Panggilan Orang Tua</option>
                                <option value="Skorsing Selama 3 Hari">Skorsing Selama 3 Hari</option>
                                <option value="Skorsing Selama 6 Hari">Skorsing Selama 6 Hari</option>
                                <option value="Dikembalikan Ke Orang Tua">Dikembalikan Ke Orang Tua</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-8">
                            <button type="submit" class="btn btn-green">Simpan Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const selectJenis = document.getElementById('jenis_pelanggaran');
        const selectPelanggaran = document.getElementById('pelanggaran');
        const inputPoin = document.getElementById('poin');

        selectJenis.addEventListener('change', function() {
            const jenis = this.value;
            selectPelanggaran.classList.remove('select-locked');
            selectPelanggaran.innerHTML = '<option value="" selected disabled hidden>Memuat...</option>';
            inputPoin.value = '';

            fetch(`/get-pelanggaran/${jenis}`)
                .then(response => response.json())
                .then(data => {
                    selectPelanggaran.innerHTML = '<option value="" selected disabled hidden>Pilih Pelanggaran</option>';
                    data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.Id_Data_Pelanggaran;
                        option.textContent = item.Pelanggaran;
                        selectPelanggaran.appendChild(option);
                    });
                });
        });

       selectPelanggaran.addEventListener('change', function() {
    const id = this.value;
    const poinLama = parseInt(document.getElementById('poin_lama').value) || 0;
    const displayTotal = document.getElementById('total_poin_display');
    
    fetch(`/get-poin/${id}`)
        .then(response => response.json())
        .then(data => {
            // Tampilkan poin pelanggaran yang dipilih
            const poinBaru = parseInt(data.Poin) || 0;
            inputPoin.value = poinBaru;

            // Hitung total menggunakan poinLama (yang sudah fix dari database riwayat)
            const total = poinLama + poinBaru;
            displayTotal.innerText = total;
            
            // Tambahan: Jika total poin sudah mencapai 100 atau lebih, beri warna yang lebih mencolok
            if(total >= 100) {
                displayTotal.style.color = "#b71c1c"; // Merah tua
            } else {
                displayTotal.style.color = "#dc3545"; // Merah standar
            }
        });
});
        function toggleSidebarMenu(element) { element.parentElement.classList.toggle('menu-open'); }
        function toggleUserMenu() { document.getElementById('userMenuBox').classList.toggle('show'); }
        window.onclick = function(e) { 
            if (!e.target.closest('.user-dropdown-container')) { 
                const box = document.getElementById('userMenuBox');
                if(box) box.classList.remove('show');
            } 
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