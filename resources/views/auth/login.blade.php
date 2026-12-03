<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Absensi - SMPN 18 Kota Tangerang</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #0f172a 0%, #1e3d59 100%); min-height: 100vh; margin: 0; display: flex; justify-content: center; align-items: center; padding: 20px; color: #333; }
        .card { background: white; width: 100%; max-width: 420px; padding: 40px; border-radius: 16px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); text-align: left; animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-15px); } to { opacity: 1; transform: translateY(0); } }
        
        .header-title { text-align: center; margin-bottom: 25px; }
        .header-title img { width: 75px; height: 75px; object-fit: contain; margin-bottom: 10px; background: transparent; display: block; margin: 0 auto 10px auto; }
        .header-title h2 { color: #1e3d59; margin: 0 0 5px 0; font-size: 22px; font-weight: 700; }
        .header-title p { color: #64748b; font-size: 13px; margin: 0; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: #334155; }
        .form-control { width: 100%; padding: 12px 15px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 14px; transition: all 0.3s; background: #f8fafc; }
        .form-control:focus { outline: none; border-color: #2563eb; background: white; box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }
        
        .btn-submit { background: linear-gradient(135deg, #1e3d59 0%, #142a3d 100%); color: white; border: none; padding: 14px; width: 100%; border-radius: 10px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; box-shadow: 0 4px 12px rgba(30,61,89,0.3); }
        .btn-submit:hover { background: linear-gradient(135deg, #142a3d 0%, #0d1b2a 100%); transform: translateY(-1px); }
        
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; font-weight: 600; border-left: 4px solid #dc2626; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; font-weight: 600; border-left: 4px solid #16a34a; }
        
        .footer-link { text-align: center; margin-top: 20px; font-size: 13px; color: #64748b; }
        .footer-link a { color: #2563eb; font-weight: bold; text-decoration: none; }
        .footer-link a:hover { text-decoration: underline; }
        
        .demo-box { margin-top: 20px; background: #f1f5f9; padding: 10px 15px; border-radius: 8px; font-size: 12px; color: #475569; border: 1px dashed #cbd5e1; }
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
            <p>SMPN 18 Kota Tangerang</p>
            <h2 id="judul-login">Portal Absensi DELASTA</h2>
        </div>

        @if(session('error'))
            <div id="alert-error" class="alert-error">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div id="alert-success" class="alert-success">{{ session('success') }}</div>
        @endif

        <form id="form-login" action="{{ route('login.process') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="input-username">Username</label>
                <input type="text" name="username" id="input-username" class="form-control" placeholder="Masukkan username Anda" required autofocus>
            </div>

            <div class="form-group">
                <label for="input-password">Kata Sandi (Password)</label>
                <input type="password" name="password" id="input-password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" id="btn-login" class="btn-submit">Masuk ke Sistem</button>
        </form>

        <div class="footer-link">
            Belum punya akun? <a href="{{ route('register') }}" id="link-register">Buat Akun Baru</a>
        </div>

        <div class="demo-box">
            <b>Akun Demo:</b> <code>admin</code> / Pass: <code>admin123</code>
        </div>
    </div>

</body>
</html>