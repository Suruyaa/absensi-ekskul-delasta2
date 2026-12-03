<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Absensi - SMPN 18 Kota Tangerang</title>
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
            margin: 0;
            padding: 30px;
            color: #333;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background: rgba(255, 255, 255, 0.94);
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
        }
        .header-school {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #cbd5e1;
            padding-bottom: 15px;
            margin-bottom: 20px;
            gap: 15px;
        }
        .header-school img {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }
        .school-info {
            text-align: center;
            flex: 1;
        }
        .school-info h2 {
            color: #1e3d59;
            margin: 0;
            font-size: 22px;
            font-weight: 800;
        }
        .school-subtitle {
            color: #475569;
            margin-top: 4px;
            font-weight: 600;
            font-size: 13px;
        }
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        .btn {
            padding: 10px 16px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        .btn-back { background: #1e3d59; }
        .btn-scan { background: #28a745; }
        .btn-print { background: #007bff; }
        .btn-reset { background: #64748b; }

        .filter-box {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 200px;
        }
        .filter-group label {
            font-size: 13px;
            font-weight: bold;
            color: #1e3d59;
        }
        .form-control {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 10px 12px;
            text-align: center;
            font-size: 13px;
        }
        th {
            background-color: #1e3d59;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge-hadir {
            background: #dcfce7;
            color: #166534;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
        }
        @media (max-width: 768px) {
            body { padding: 12px; background-attachment: scroll; }
            .container { padding: 16px; border-radius: 12px; }
            .header-school { flex-direction: column; text-align: center; gap: 8px; }
            .header-school img { width: 44px; height: 44px; }
            .school-info h2 { font-size: 17px; line-height: 1.3; }
            .nav-buttons { flex-direction: column; align-items: stretch; }
            .nav-buttons > div { flex-direction: column; width: 100%; }
            .btn { width: 100%; text-align: center; }
            .filter-box { flex-direction: column; align-items: stretch; padding: 12px; }
            .filter-group { min-width: 0; width: 100%; }
            table { min-width: 680px; }
            th, td { padding: 8px 6px; font-size: 12px; }
        }
        @media print {
            body { background: white; padding: 0; }
            .container { box-shadow: none; padding: 0; }
            .nav-buttons, .filter-box { display: none !important; }
        }
    </style>
</head>
<body>
@php
    $daftarEkskul = [
        'Futsal', 'Marching Band', 'Paskibra', 'PMR', 'Tari',
        'Science', 'Pencak Silat', 'Otrad', 'Basket', 'Pramuka',
        'Multimedia', 'Sepak Bola', 'Bulu Tangkis', 'Paduan Suara', 'Hadroh'
    ];
@endphp

    <div class="container">
        <div class="header-school">
            <img src="{{ asset('images/logos/logo_smp_18.png') }}" alt="Logo SMP 18" onerror="this.style.display='none'">
            <div class="school-info">
                <h2>REKAPITULASI ABSENSI EKSTRAKURIKULER</h2>
                <div class="school-subtitle">SMPN 18 KOTA TANGERANG &bull; PORTAL ABSENSI DELASTA</div>
            </div>
            <img src="{{ asset('images/logos/logo_osis.png') }}" alt="Logo OSIS" onerror="this.style.display='none'">
        </div>

        <div class="nav-buttons">
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('dashboard') }}" class="btn btn-back">⬅️ Kembali ke Dashboard</a>
                <a href="{{ route('attendance.scan') }}" class="btn btn-scan">📷 Buka Scanner QR</a>
            </div>
            <button type="button" class="btn btn-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
        </div>

        <!-- Filter Tanggal & Ekstrakurikuler -->
        <form action="{{ route('attendance.report') }}" method="GET" class="filter-box">
            <div class="filter-group">
                <label>Filter Tanggal:</label>
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>

            <div class="filter-group">
                <label>Filter Ekstrakurikuler:</label>
                <select name="ekskul" class="form-control">
                    <option value="all">-- Semua Ekstrakurikuler --</option>
                    @foreach($daftarEkskul as $eks)
                        <option value="{{ $eks }}" {{ request('ekskul') === $eks ? 'selected' : '' }}>{{ $eks }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-print">🔍 Tampilkan</button>
                <a href="{{ route('attendance.report') }}" class="btn btn-reset">🔄 Reset</a>
            </div>
        </form>

        <div style="font-weight: bold; color: #1e3d59; margin-bottom: 10px; text-align: right;">
            Total Kehadiran Tercatat: {{ count($attendances) }} Data
        </div>

        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th style="text-align: left;">Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Ekstrakurikuler</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $row->waktu_scan ?? $row->waktu ?? $row->jam_masuk ?? $row->jam ?? ($row->created_at ? $row->created_at->format('H:i:s') : '-') }}</td>
                    <td style="text-align: left; font-weight: bold;">{{ $row->student->nama ?? 'Siswa Terhapus' }}</td>
                    <td>{{ $row->student->kelas ?? '-' }}</td>
                    <td>{{ $row->student->ekskul ?? '-' }}</td>
                    <td><span class="badge-hadir">{{ $row->status ?? 'Hadir' }}</span></td>
                    <td>{{ $row->keterangan ?? 'Scan QR' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="padding: 25px; color: #64748b;">Belum ada data absensi yang tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</body>
</html>