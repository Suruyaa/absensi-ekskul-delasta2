<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utama - SMPN 18 Kota Tangerang</title>
    <!-- Library QR Code Generator (HTTPS aman untuk hosting SSL) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        html, body { overflow-x: hidden; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #1e3d59;
            background-image: linear-gradient(rgba(0, 0, 0, 0.35), rgba(0, 0, 0, 0.35)), url("{{ asset('images/logos/smpn%2018.png') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            margin: 0; 
            padding: 30px; 
            color: #333; 
        }

        .container { 
            max-width: 1150px; 
            margin: auto; 
            background: rgba(255, 255, 255, 0.90); 
            padding: 30px; 
            border-radius: 14px; 
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25); 
            backdrop-filter: blur(3px);
        }
        
        .header-school { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            border-bottom: 2px solid #cbd5e1; 
            padding-bottom: 15px; 
            margin-bottom: 20px; 
            flex-wrap: wrap; 
            gap: 15px; 
        }
        .school-logos { display: flex; gap: 12px; align-items: center; }
        .school-logos img { width: 55px; height: 55px; object-fit: contain; background: transparent; }
        .school-logos img.logo-kis { width: auto; height: 34px; max-width: 110px; }
        .school-info { text-align: center; flex: 1; }
        .school-info h2 { color: #1e3d59; margin: 0; font-size: 22px; font-weight: 800; }
        .school-subtitle { color: #475569; margin-top: 4px; font-weight: 600; font-size: 13px; }

        .nav-buttons { display: flex; justify-content: center; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; }
        .btn { padding: 10px 18px; text-decoration: none; font-weight: bold; border-radius: 8px; color: white; font-size: 14px; transition: 0.3s; display: inline-block; text-align: center; border: none; cursor: pointer; }
        .btn-scan { background: #28a745; }
        .btn-scan:hover { background: #218838; }
        .btn-report { background: #007bff; }
        .btn-report:hover { background: #0056b3; }
        .btn-backup { background: #6f42c1; }
        .btn-backup:hover { background: #59339d; }
        .btn-logout { background: #dc3545; }
        .btn-logout:hover { background: #c82333; }
        .btn-submit { background: #1e3d59; width: 100%; margin-top: 10px; padding: 12px; }
        .btn-submit:hover { background: #162c3d; }
        
        .btn-download { background: #17a2b8; padding: 6px 10px; font-size: 12px; border-radius: 6px; color: white; border: none; cursor: pointer; text-decoration: none; display: inline-block; margin-top: 5px; font-weight: bold; }
        .btn-download:hover { background: #138496; }
        .btn-danger { background: #dc3545; padding: 6px 10px; font-size: 12px; border-radius: 6px; color: white; border: none; cursor: pointer; text-decoration: none; display: inline-block; font-weight: bold; }
        .btn-danger:hover { background: #c82333; }
        .btn-edit { background: #ffc107; padding: 6px 10px; font-size: 12px; border-radius: 6px; color: #000; text-decoration: none; font-weight: bold; display: inline-block; }
        .btn-edit:hover { background: #e0a800; }

        .forms-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .form-card { background: rgba(248, 250, 252, 0.95); border: 1px solid #cbd5e1; padding: 20px; border-radius: 10px; min-width: 0; }
        .form-card h3 { margin-top: 0; color: #1e3d59; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        .form-control { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; background: white; }
        
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; text-align: center; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; text-align: center; border: 1px solid #f5c6cb; }

        /* Filter Section Dropdown */
        .filter-section { background: rgba(226, 232, 240, 0.92); padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .filter-controls { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; width: 100%; }
        .filter-item { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .filter-search { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 220px; }
        .custom-dropdown { position: relative; width: 100%; max-width: 330px; user-select: none; }
        .dropdown-btn { background: white; border: 2px solid #94a3b8; border-radius: 8px; padding: 10px 14px; font-weight: bold; color: #1e3d59; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .dropdown-btn:hover { border-color: #007bff; }
        .dropdown-content { display: none; position: absolute; top: 108%; left: 0; width: 100%; background: white; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); max-height: 350px; overflow-y: auto; z-index: 999; }
        .dropdown-content.show { display: block; }
        .dropdown-item { padding: 10px 14px; display: flex; align-items: center; gap: 12px; cursor: pointer; font-size: 14px; font-weight: 600; color: #333; transition: 0.2s; border-bottom: 1px solid #f1f5f9; }
        .dropdown-item:hover { background: #eff6ff; color: #007bff; }
        .dropdown-item img, .dropdown-btn img { width: 30px; height: 30px; object-fit: contain; background: transparent; flex-shrink: 0; }

        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: rgba(255, 255, 255, 0.95); }
        th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: center; font-size: 13px; }
        th { background-color: #1e3d59; color: white; }
        tr:nth-child(even) { background-color: rgba(249, 249, 249, 0.95); }

        .qr-box { display: flex; justify-content: center; align-items: center; flex-direction: column; min-height: 110px; }
        .qr-box canvas { display: none !important; }
        .qr-box img { display: block !important; margin: 0 auto; }
        
        .badge-eskul { display: inline-flex; align-items: center; gap: 8px; background: #f8fafc; border: 1px solid #cbd5e1; padding: 6px 12px; border-radius: 25px; font-weight: bold; color: #1e3d59; white-space: nowrap; }
        .badge-logo { width: 30px; height: 30px; object-fit: contain; background: transparent; }

        @media (max-width: 768px) {
            body { padding: 12px; background-attachment: scroll; }
            .container { padding: 16px; border-radius: 12px; }
            .header-school { flex-direction: column; text-align: center; gap: 10px; padding-bottom: 14px; }
            .school-logos { justify-content: center; }
            .school-logos img { width: 44px; height: 44px; }
            .school-logos img.logo-kis { width: auto; height: 28px; max-width: 95px; }
            .school-info h2 { font-size: 18px; line-height: 1.25; }
            .school-subtitle { font-size: 12px; }
            .nav-buttons { flex-direction: column; gap: 10px; margin-bottom: 20px; }
            .nav-buttons > a, .nav-buttons > form, .nav-buttons .btn { width: 100%; display: block !important; }
            .forms-wrapper { grid-template-columns: 1fr; gap: 14px; margin-bottom: 20px; }
            .form-card { padding: 15px; }
            .form-card h3 { font-size: 16px; line-height: 1.35; }
            .filter-section { padding: 14px; gap: 10px; }
            .filter-controls { flex-direction: column; align-items: stretch; gap: 12px; }
            .filter-item, .filter-search { flex-direction: column; align-items: stretch; gap: 6px; min-width: 0; width: 100%; }
            .custom-dropdown { max-width: 100%; }
            .dropdown-btn { font-size: 13px; padding: 10px 12px; }
            #counterInfo { text-align: left !important; font-size: 14px !important; margin-top: 4px !important; }
            table { min-width: 680px; }
            th, td { padding: 8px 6px; font-size: 12px; }
        }
    </style>
</head>
<body>

@php
    $logoFiles = [
        'Futsal'        => 'logo_futsal.png',
        'Marching Band' => 'logo_marching_band.png',
        'Paskibra'      => 'logo_paskibra.png',
        'PMR'           => 'logo_pmr.png',
        'Tari'          => 'logo_tari.png',
        'Science'       => 'logo__scince.png',
        'Pencak Silat'  => 'logo_pecak_silat.png',
        'Otrad'         => 'logo_otrad.png',
        'Basket'        => 'logo_basket.png',
        'Pramuka'       => 'logo_pramuka.png',
        'Multimedia'    => 'logo_multimedia.png',
        'Sepak Bola'    => 'logo_sepak_bola.png',
        'Bulu Tangkis'  => 'logo_bulu_tangkis.png',
        'Paduan Suara'  => 'logo_paduan_suara.png',
        'Hadroh'        => 'logo_hadroh.png',
    ];
@endphp

    <div class="container">
        <!-- Header Sekolah -->
        <div class="header-school">
            <div class="school-logos" title="Logo SMPN 18">
                <img src="{{ asset('images/logos/logo_smp_18.png') }}" alt="Logo SMP 18" onerror="this.style.display='none'">
            </div>
            <div class="school-info">
                <h2>SMPN 18 KOTA TANGERANG</h2>
                <div class="school-subtitle">Sistem Absensi Ekstrakurikuler DELASTA Berbasis QR Code</div>
            </div>
            <div class="school-logos" style="gap: 10px;">
                <img src="{{ asset('images/logos/logo_osis.png') }}" alt="Logo OSIS" onerror="this.style.display='none'">
                <img src="{{ asset('images/logos/logo_kis.png') }}" class="logo-kis" alt="Logo KIS" onerror="this.style.display='none'">
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <!-- Tombol Navigasi & Logout -->
        <div class="nav-buttons">
            <a href="{{ route('attendance.scan') }}" class="btn btn-scan">📷 Buka Kamera Scanner</a>
            <a href="{{ route('attendance.report') }}" class="btn btn-report">📊 Rekap Absen</a>
            @if(strtolower((string) session('user_role')) === 'admin')
                <a href="{{ route('backup.database') }}" class="btn btn-backup">💾 Backup Database (.sql)</a>
            @endif
            
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-logout" onclick="return confirm('Yakin ingin keluar dari sistem?')">
                    🚪 Logout ({{ session('user_nama', 'User') }})
                </button>
            </form>
        </div>

        <!-- Dua Kolom Form: Input Satuan & Input Massal Copy-Paste Excel untuk Pelatih -->
        <div class="forms-wrapper">
            <!-- Form 1: Tambah Satuan -->
            <div class="form-card">
                <h3>➕ Tambah Satu Siswa & Generate QR</h3>
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Lengkap Siswa:</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Pratama" required>
                    </div>
                    <div class="form-group">
                        <label>Kelas:</label>
                        <select name="kelas" class="form-control" required>
                            <option value="">-- Pilih Kelas --</option>
                            @for ($tingkat = 7; $tingkat <= 9; $tingkat++)
                                @for ($sub = 1; $sub <= 10; $sub++)
                                    @php $kelasName = "{$tingkat}.{$sub}"; @endphp
                                    <option value="{{ $kelasName }}">Kelas {{ $kelasName }}</option>
                                @endfor
                            @endfor
                        </select>
                    </div> 
                    <div class="form-group">
                        <label>Pilih Ekstrakurikuler:</label>
                        <select name="ekskul" class="form-control" required>
                            <option value="">-- Pilih Ekstrakurikuler --</option>
                            @foreach($logoFiles as $namaEkskul => $fileName)
                                <option value="{{ $namaEkskul }}" {{ session('user_ekskul') === $namaEkskul ? 'selected' : '' }}>
                                    {{ $namaEkskul }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-submit">Simpan & Buat Kartu QR</button>
                </form>
            </div>

            <!-- Form 2: Import Massal Copy-Paste dari Excel (Khusus Pelatih) -->
            <div class="form-card" style="border-left: 5px solid #28a745;">
                <h3>📋  Masukkan Semua Nama Siswa dari Excel (Pelatih)</h3>
                <p style="font-size: 13px; color: #475569; margin-top: -6px; margin-bottom: 12px;">
                    
                </p>
                <form action="{{ route('students.bulk') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Pilih Ekstrakurikuler:</label>
                        <select name="ekskul" class="form-control" required>
                            <option value="">-- Pilih Ekstrakurikuler --</option>
                            @foreach($logoFiles as $namaEkskul => $fileName)
                                <option value="{{ $namaEkskul }}" {{ session('user_ekskul') === $namaEkskul ? 'selected' : '' }}>
                                    {{ $namaEkskul }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tempel (Paste) Daftar Nama & Kelas dari Excel:</label>
                        <textarea name="bulk_data" rows="5" class="form-control" placeholder="Contoh hasil paste dari Excel:&#10;Fabrizio Ramadhan	8.2&#10;Aqilla Dwi Setyawan	7.10&#10;Budi Pratama	9.1" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-submit" style="background: #28a745;">⚡ Simpan Semua & Buat QR Otomatis</button>
                </form>
            </div>
        </div>

        <!-- Filter Ekstrakurikuler & Pencarian Nama Siswa -->
        <div class="filter-section">
            <div class="filter-controls">
                <div class="filter-item">
                    <label><b>🔍 Filter Ekstrakurikuler:</b></label>
                    <div class="custom-dropdown" id="eskulDropdown">
                        <div class="dropdown-btn" onclick="toggleDropdown()">
                            <span id="selectedFilterText" style="display: flex; align-items: center; gap: 10px;">
                                -- Tampilkan Semua Ekstrakurikuler --
                            </span>
                            <span>▼</span>
                        </div>
                        <div class="dropdown-content" id="dropdownList">
                            <div class="dropdown-item" data-val="all" data-label="-- Tampilkan Semua Ekstrakurikuler --" data-img="" onclick="selectEkskulEl(this)">
                                <span>🌐 -- Tampilkan Semua Ekstrakurikuler --</span>
                            </div>
                            @foreach($logoFiles as $namaEkskul => $fileName)
                            <div class="dropdown-item" data-val="{{ $namaEkskul }}" data-label="{{ $namaEkskul }}" data-img="{{ asset('images/logos/' . $fileName) }}" onclick="selectEkskulEl(this)">
                                <img src="{{ asset('images/logos/' . $fileName) }}" alt="{{ $namaEkskul }}" onerror="this.style.display='none'">
                                <span>{{ $namaEkskul }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="filter-search">
                    <label><b>🔎 Cari Nama:</b></label>
                    <input type="text" id="searchStudentInput" class="form-control" placeholder="Ketik nama siswa..." onkeyup="filterTable()" style="background: white;">
                </div>
            </div>

            <div id="counterInfo" style="font-weight: bold; color: #1e3d59; font-size: 15px; width: 100%; text-align: right; margin-top: 10px;">
                Total Ditampilkan: {{ count($students) }} Siswa
            </div>
        </div>

        <h3>Daftar Siswa & Kartu QR Ekstrakurikuler</h3>
        <div class="table-responsive">
        <table id="studentTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Ekstrakurikuler</th>
                    <th>QR Code Kartu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $index => $student)
                @php
                    $imgFile = $logoFiles[$student->ekskul] ?? 'logo_futsal.png';
                @endphp
                <tr data-ekskul="{{ $student->ekskul }}">
                    <td class="row-number">{{ $index + 1 }}</td>
                    <td style="font-weight: bold;">{{ $student->nama }}</td>
                    <td>{{ $student->kelas }}</td>
                    <td>
                        <span class="badge-eskul">
                            <img src="{{ asset('images/logos/' . $imgFile) }}" class="badge-logo" alt="{{ $student->ekskul }}" onerror="this.style.display='none'">
                            {{ $student->ekskul }}
                        </span>
                    </td>
                    <td>
                        <div class="qr-box">
                            <div id="qrcode-{{ $student->id }}" class="qr-generator" data-id="{{ $student->id }}"></div>
                            <button type="button" class="btn-download" data-id="{{ $student->id }}" data-nama="{{ $student->nama }}" data-kelas="{{ $student->kelas }}" data-ekskul="{{ $student->ekskul }}" onclick="downloadQREl(this)">📥 Download QR</button>
                        </div>
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px; justify-content: center; flex-wrap: wrap;">
                            <a href="{{ route('students.edit', $student->id) }}" class="btn-edit">✏️ Edit</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">🗑️ Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="color: #777; padding: 25px;">Belum ada data siswa. Silakan tambahkan satuan atau copy-paste dari Excel di atas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <script>
        let currentSelectedEkskul = 'all';

        // 1. Render otomatis seluruh QR Code siswa (aman untuk hosting & bebas error JS)
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.qr-generator').forEach(function(container) {
                const studentId = container.getAttribute('data-id');
                if (studentId) {
                    container.innerHTML = "";
                    new QRCode(container, {
                        text: String(studentId),
                        width: 80,
                        height: 80
                    });
                }
            });
        });

        function toggleDropdown() {
            document.getElementById("dropdownList").classList.toggle("show");
        }

        window.onclick = function(event) {
            if (!event.target.closest('#eskulDropdown')) {
                document.getElementById("dropdownList").classList.remove("show");
            }
        }

        function selectEkskulEl(el) {
            selectEkskul(
                el.getAttribute('data-val'),
                el.getAttribute('data-label'),
                el.getAttribute('data-img')
            );
        }

        function selectEkskul(value, label, imgSrc) {
            let btnText = document.getElementById("selectedFilterText");
            if (imgSrc) {
                btnText.innerHTML = `<img src="${imgSrc}" alt="${label}" style="width: 24px; height: 24px; object-fit: contain;"> <span>${label}</span>`;
            } else {
                btnText.innerHTML = `<span>${label}</span>`;
            }
            document.getElementById("dropdownList").classList.remove("show");
            
            currentSelectedEkskul = value;
            filterTable();
        }

        function filterTable() {
            let searchInput = document.getElementById('searchStudentInput').value.toLowerCase();
            let rows = document.querySelectorAll('#studentTable tbody tr');
            let visibleCount = 0;
            let currentNumber = 1;

            rows.forEach(row => {
                let eskulAttr = row.getAttribute('data-ekskul');
                let nameCell = row.querySelector('td:nth-child(2)');
                if (!eskulAttr || !nameCell) return;

                let studentName = nameCell.innerText.toLowerCase();

                let matchEkskul = (currentSelectedEkskul === 'all' || eskulAttr === currentSelectedEkskul);
                let matchSearch = studentName.includes(searchInput);

                if (matchEkskul && matchSearch) {
                    row.style.display = '';
                    visibleCount++;
                    
                    let numberCell = row.querySelector('.row-number');
                    if (numberCell) {
                        numberCell.innerText = currentNumber++;
                    }
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('counterInfo').innerText = "Total Ditampilkan: " + visibleCount + " Siswa";
        }

        function downloadQREl(el) {
            downloadQR(
                el.getAttribute('data-id'),
                el.getAttribute('data-nama') || 'Siswa',
                el.getAttribute('data-kelas') || '-',
                el.getAttribute('data-ekskul') || '-'
            );
        }

        function downloadQR(id, nama, kelas, ekskul) {
            const tempContainer = document.createElement('div');
            tempContainer.style.position = 'fixed';
            tempContainer.style.left = '-9999px';
            tempContainer.style.top = '-9999px';
            document.body.appendChild(tempContainer);

            new QRCode(tempContainer, {
                text: String(id),
                width: 960,
                height: 960,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });

            setTimeout(() => {
                const qrCanvas = tempContainer.querySelector('canvas');
                const qrImg = tempContainer.querySelector('img');

                const renderAndSave = (sourceEl) => {
                    const cardW = 1200;
                    const cardH = 1520;
                    const out = document.createElement('canvas');
                    out.width = cardW;
                    out.height = cardH;
                    const ctx = out.getContext('2d');

                    // Background kartu putih
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, cardW, cardH);

                    // Header biru DELASTA
                    ctx.fillStyle = '#1e3d59';
                    ctx.fillRect(0, 0, cardW, 184);

                    ctx.fillStyle = '#ffffff';
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 52px "Segoe UI", Arial, sans-serif';
                    ctx.fillText('KARTU ABSENSI QR - DELASTA', cardW / 2, 84);
                    ctx.font = '600 36px "Segoe UI", Arial, sans-serif';
                    ctx.fillStyle = '#dbeafe';
                    ctx.fillText('SMPN 18 KOTA TANGERANG', cardW / 2, 144);

                    // QR Code tajam 960x960 dengan quiet zone lega
                    ctx.imageSmoothingEnabled = false;
                    ctx.drawImage(sourceEl, 120, 244, 960, 960);

                    // Nama, Kelas & Ekskul di bawah QR
                    ctx.fillStyle = '#0f172a';
                    ctx.font = 'bold 52px "Segoe UI", Arial, sans-serif';
                    const displayName = nama.length > 32 ? nama.slice(0, 32) + '...' : nama;
                    ctx.fillText(displayName, cardW / 2, 1300);

                    ctx.fillStyle = '#334155';
                    ctx.font = '600 40px "Segoe UI", Arial, sans-serif';
                    ctx.fillText(`Kelas ${kelas}  •  ${ekskul}`, cardW / 2, 1376);

                    ctx.fillStyle = '#64748b';
                    ctx.font = '32px "Segoe UI", Arial, sans-serif';
                    ctx.fillText(`ID Siswa: #${id}`, cardW / 2, 1444);

                    // Border tipis kartu
                    ctx.strokeStyle = '#cbd5e1';
                    ctx.lineWidth = 8;
                    ctx.strokeRect(4, 4, cardW - 8, cardH - 8);

                    const cleanName = nama.replace(/[^a-zA-Z0-9]/g, '_');
                    const downloadLink = document.createElement('a');
                    downloadLink.href = out.toDataURL('image/png');
                    downloadLink.download = `QR_Card_${cleanName}.png`;
                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    document.body.removeChild(downloadLink);
                    document.body.removeChild(tempContainer);
                };

                if (qrCanvas) {
                    renderAndSave(qrCanvas);
                } else if (qrImg && qrImg.complete && qrImg.naturalWidth > 0) {
                    renderAndSave(qrImg);
                } else if (qrImg) {
                    qrImg.onload = () => renderAndSave(qrImg);
                } else {
                    document.body.removeChild(tempContainer);
                    alert("Gagal mendownload QR Code.");
                }
            }, 150);
        }
    </script>

</body>
</html>