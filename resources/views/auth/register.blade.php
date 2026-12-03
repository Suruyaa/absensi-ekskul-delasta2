<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Pembina - SMPN 18 Kota Tangerang</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #0f172a 0%, #1e3d59 100%); min-height: 100vh; margin: 0; display: flex; justify-content: center; align-items: center; padding: 20px; color: #333; }
        .card { background: white; width: 100%; max-width: 460px; padding: 40px; border-radius: 16px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); text-align: left; animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-15px); } to { opacity: 1; transform: translateY(0); } }
        
        .header-title { text-align: center; margin-bottom: 25px; }
        .header-title img { width: 70px; height: 70px; object-fit: contain; margin-bottom: 10px; background: transparent; display: block; margin: 0 auto 10px auto; }
        .header-title h2 { color: #1e3d59; margin: 0 0 5px 0; font-size: 22px; font-weight: 700; }
        .header-title p { color: #64748b; font-size: 13px; margin: 0; font-weight: 500; }
        
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: #334155; }
        .form-control { width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 14px; transition: all 0.3s; background: #f8fafc; }
        .form-control:focus { outline: none; border-color: #2563eb; background: white; box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }
        
        .btn-submit { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; border: none; padding: 13px; width: 100%; border-radius: 10px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; box-shadow: 0 4px 12px rgba(37,99,235,0.3); }
        .btn-submit:hover { background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%); transform: translateY(-1px); }
        
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; font-weight: 600; border-left: 4px solid #dc2626; }
        
        .footer-link { text-align: center; margin-top: 20px; font-size: 13px; color: #64748b; }
        .footer-link a { color: #2563eb; font-weight: bold; text-decoration: none; }
        .footer-link a:hover { text-decoration: underline; }
        @media (max-width: 480px) {
            body { padding: 14px; }
            .card { padding: 24px 20px; }
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="header-title">
            <img src="{{ asset('images/logos/logo_smp_18.png') }}" alt="Logo SMPN 18" onerror="this.style.display='none'">
            <h2>Pendaftaran DELASTA</h2>
            <p>Buat Akun Pembina & Pelatih Ekstrakurikuler</p>
        </div>

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap & Gelar</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso, S.Pd." required>
            </div>
            
            <div class="form-group">
                <label>Pilih Ekstrakurikuler yang Dibina</label>
                <select name="ekskul" class="form-control" required>
                    <option value="">-- Pilih Ekstrakurikuler --</option>
                    <option value="Futsal">⚽ Futsal</option>
                    <option value="Marching Band">🎺 Marching Band</option>
                    <option value="Paskibra">🛡️ Paskibra</option>
                    <option value="PMR">➕ PMR</option>
                    <option value="Tari">💃 Seni Tari</option>
                    <option value="Science">🔬 Science Club</option>
                    <option value="Pencak Silat">⚔️ Pencak Silat</option>
                    <option value="Otrad">🎯 Olahraga Tradisional</option>
                    <option value="Basket">🏀 Basket</option>
                    <option value="Pramuka">⚜️ Pramuka</option>
                    <option value="Multimedia">💻 Multimedia</option>
                    <option value="Sepak Bola">⚽ Sepak Bola</option>
                    <option value="Bulu Tangkis">🏸 Bulu Tangkis</option>
                    <option value="Paduan Suara">🎵 Paduan Suara</option>
                    <option value="Hadroh">🌙 Hadroh & Marawis</option>
                </select>
            </div>

            <div class="form-group">
                <label>Username (ID Unik untuk Login)</label>
                <input type="text" name="username" class="form-control" placeholder="Contoh: pelatih_futsal18" required>
            </div>

            <div class="form-group">
                <label>Kata Sandi (Password)</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>

            <button type="submit" class="btn-submit">Daftar Sekarang</button>
        </form>

        <div class="footer-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>

</body>
</html>