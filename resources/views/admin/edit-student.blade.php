<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa - SMPN 18 Kota Tangerang</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { color: #1e3d59; text-align: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        .form-control { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .btn { padding: 12px 20px; text-decoration: none; font-weight: bold; border-radius: 8px; color: white; font-size: 15px; border: none; cursor: pointer; display: inline-block; text-align: center; }
        .btn-submit { background: #007bff; width: 100%; margin-top: 10px; }
        .btn-submit:hover { background: #0056b3; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-weight: bold; }
        @media (max-width: 768px) {
            body { padding: 12px; }
            .container { padding: 18px; }
            h2 { font-size: 20px; }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>✏️ Edit Data Siswa</h2>
        
        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Lengkap Siswa:</label>
                <input type="text" name="nama" class="form-control" value="{{ $student->nama }}" required>
            </div>
            <div class="form-group">
                <label>Kelas:</label>
                <input type="text" name="kelas" class="form-control" value="{{ $student->kelas }}" required>
            </div>
            <div class="form-group">
                <label>Pilih Ekstrakurikuler:</label>
                <select name="ekskul" class="form-control" required>
                    <option value="Basket" {{ $student->ekskul == 'Basket' ? 'selected' : '' }}>Basket</option>
                    <option value="Science" {{ $student->ekskul == 'Science' ? 'selected' : '' }}>Science</option>
                    <option value="Paskibra" {{ $student->ekskul == 'Paskibra' ? 'selected' : '' }}>Paskibra</option>
                    <option value="Pramuka" {{ $student->ekskul == 'Pramuka' ? 'selected' : '' }}>Pramuka</option>
                    <option value="Multimedia" {{ $student->ekskul == 'Multimedia' ? 'selected' : '' }}>Multimedia</option>
                    <option value="Marching Band" {{ $student->ekskul == 'Marching Band' ? 'selected' : '' }}>Marching Band</option>
                    <option value="PMR" {{ $student->ekskul == 'PMR' ? 'selected' : '' }}>PMR</option>
                    <option value="Pencak Silat" {{ $student->ekskul == 'Pencak Silat' ? 'selected' : '' }}>Pencak Silat</option>
                    <option value="Otrad" {{ $student->ekskul == 'Otrad' ? 'selected' : '' }}>Otrad</option>
                    <option value="Futsal" {{ $student->ekskul == 'Futsal' ? 'selected' : '' }}>Futsal</option>
                    <option value="Sepak Bola" {{ $student->ekskul == 'Sepak Bola' ? 'selected' : '' }}>Sepak Bola</option>
                    <option value="Bulu Tangkis" {{ $student->ekskul == 'Bulu Tangkis' ? 'selected' : '' }}>Bulu Tangkis</option>
                    <option value="Tari" {{ $student->ekskul == 'Tari' ? 'selected' : '' }}>Tari</option>
                    <option value="Paduan Suara" {{ $student->ekskul == 'Paduan Suara' ? 'selected' : '' }}>Paduan Suara</option>
                    <option value="Hadroh" {{ $student->ekskul == 'Hadroh' ? 'selected' : '' }}>Hadroh</option>
                </select>
            </div>
            <button type="submit" class="btn btn-submit">Simpan Perubahan</button>
        </form>

        <a href="{{ url('/') }}" class="back-link">← Batal / Kembali ke Dashboard</a>
    </div>

</body>
</html>