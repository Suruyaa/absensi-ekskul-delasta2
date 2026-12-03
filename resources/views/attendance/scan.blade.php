<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner QR Code & Absen Manual - DELASTA</title>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 800px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2, h3 { color: #1e3d59; text-align: center; margin-bottom: 5px; }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #007bff; font-weight: bold; font-size: 14px; }
        .back-link:hover { text-decoration: underline; }
        
        .scanner-container { text-align: center; margin-bottom: 30px; }
        video { width: 100%; max-width: 450px; border: 4px solid #1e3d59; border-radius: 10px; background: #000; }
        
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; text-align: center; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; text-align: center; }

        .manual-box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 20px; border-radius: 10px; margin-top: 25px; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        .form-control { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .btn-submit { background: #28a745; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; }
        .btn-submit:hover { background: #218838; }
        @media (max-width: 768px) {
            body { padding: 12px; }
            .container { padding: 16px; }
            h2 { font-size: 20px; }
            h3 { font-size: 15px; }
            .manual-box { padding: 15px !important; }
        }
    </style>
</head>
<body>

    <div class="container">
        <a href="/" class="back-link">← Kembali ke Dashboard Utama</a>
        <h2>Kamera Scanner & Absen Manual</h2>
        <h3>SMPN 18 Kota Tangerang - DELASTA</h3>
        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <div class="scanner-container">
            <p style="font-weight: 600; color: #555;">Arahkan QR Code Kartu Siswa ke Kamera:</p>
            <div id="reader" style="width: 100%; max-width: 450px; margin: 0 auto;"></div>
        </div>

       <!-- Kotak Absen Manual: Filter Eskul & Pilih Siswa -->
        <div class="manual-box" style="margin-top: 25px; text-align: left; background: #f8fafc; padding: 20px; border-radius: 10px; border: 1px solid #cbd5e1;">
            <h4 style="margin-top: 0; color: #1e3d59; display: flex; align-items: center; gap: 8px;">
                ⚠️ Siswa Lupa Bawa Kartu QR? Gunakan Absen Manual:
            </h4>
            
            <form action="{{ route('attendance.manual') }}" method="POST">
                @csrf
                
                <!-- 1. Pilih Ekstrakurikuler -->
                <div style="margin-bottom: 12px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px; font-size: 13px; color: #1e3d59;">1. Pilih Ekstrakurikuler:</label>
                    <select id="manualEkskulFilter" onchange="filterManualStudents()" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; background: white;">
                        <option value="all">-- Semua Ekstrakurikuler --</option>
                        @php
                            $ekskulList = [
                                'Futsal', 'Marching Band', 'Paskibra', 'PMR', 'Tari', 
                                'Science', 'Pencak Silat', 'Otrad', 'Basket', 'Pramuka', 
                                'Multimedia', 'Sepak Bola', 'Bulu Tangkis', 'Paduan Suara', 'Hadroh'
                            ];
                        @endphp
                        @foreach($ekskulList as $eks)
                            <option value="{{ $eks }}">{{ $eks }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 2. Pilih Nama Siswa (Otomatis terfilter berdasarkan eskul) -->
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px; font-size: 13px; color: #1e3d59;">2. Pilih Nama Siswa:</label>
                    <select name="student_id" id="manualStudentSelect" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; background: white;">
                        <option value="">-- Pilih Nama Siswa --</option>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}" data-ekskul="{{ trim($s->ekskul) }}">
                                {{ $s->nama }} (Kelas {{ $s->kelas }} - {{ $s->ekskul }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" style="width: 100%; background: #28a745; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px;">
                    ✅ Catat Hadir Manual
                </button>
            </form>
        </div>
    </div>

    <script>
        // 1. Script Kamera Scanner QR (html5-qrcode)
        let isProcessingScan = false;
        const qrScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: { width: 250, height: 250 } }, false);
        qrScanner.render(function (decodedText) {
            if (isProcessingScan) return;
            isProcessingScan = true;

            fetch("{{ route('attendance.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ student_id: decodedText })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert("Berhasil! Selamat datang " + data.siswa.nama + " (" + data.siswa.ekskul + ")");
                    location.reload();
                } else {
                    alert("Gagal: " + data.message);
                    setTimeout(() => { isProcessingScan = false; }, 1500);
                }
            })
            .catch(() => {
                alert("Terjadi kesalahan sistem saat memproses QR.");
                setTimeout(() => { isProcessingScan = false; }, 1500);
            });
        });

        // 2. Script Filter Nama Siswa Berdasarkan Ekstrakurikuler
        function filterManualStudents() {
            let selectedEkskul = document.getElementById('manualEkskulFilter').value.trim().toLowerCase();
            let studentSelect = document.getElementById('manualStudentSelect');

            if (!window.savedStudentList) {
                window.savedStudentList = [];
                let opts = studentSelect.querySelectorAll('option');
                opts.forEach(opt => {
                    if (opt.value !== "") {
                        window.savedStudentList.push({
                            value: opt.value,
                            text: opt.text,
                            ekskul: (opt.getAttribute('data-ekskul') || '').trim().toLowerCase()
                        });
                    }
                });
            }

            studentSelect.innerHTML = '<option value="">-- Pilih Nama Siswa --</option>';

            let matched = window.savedStudentList.filter(item => {
                return (selectedEkskul === 'all' || item.ekskul === selectedEkskul);
            });

            matched.forEach(item => {
                let newOpt = document.createElement('option');
                newOpt.value = item.value;
                newOpt.text = item.text;
                studentSelect.appendChild(newOpt);
            });
        }
    </script>
</body>
</html>