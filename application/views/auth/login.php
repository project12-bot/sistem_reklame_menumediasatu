<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Reklame PT Menu Media Satu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a3c6e; --accent: #e8480c;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh; display: flex;
            background: #f0f4fa;
        }
        .login-left {
            flex: 1; background: linear-gradient(150deg, #0f2447 0%, #1a3c6e 50%, #2557a7 100%);
            display: flex; flex-direction: column; justify-content: center; align-items: flex-start;
            padding: 60px; position: relative; overflow: hidden;
        }
        .login-left::before {
            content: ''; position: absolute; top: -100px; right: -100px;
            width: 400px; height: 400px; border-radius: 50%;
            background: rgba(232,72,12,0.1);
        }
        .login-left::after {
            content: ''; position: absolute; bottom: -80px; left: -80px;
            width: 300px; height: 300px; border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }
        .login-left .logo-wrap {
            width: 60px; height: 60px; border-radius: 16px;
            background: linear-gradient(135deg, var(--accent), #ff7a45);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: #fff; margin-bottom: 28px;
        }
        .login-left h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 32px; font-weight: 800; color: #fff; line-height: 1.2; margin-bottom: 12px;
        }
        .login-left p { color: rgba(255,255,255,0.6); font-size: 15px; max-width: 360px; line-height: 1.6; margin-bottom: 40px; }
        .feature-list { list-style: none; }
        .feature-list li {
            color: rgba(255,255,255,0.75); font-size: 14px; padding: 8px 0;
            display: flex; align-items: center; gap: 10px;
        }
        .feature-list li .icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center; font-size: 14px;
            flex-shrink: 0;
        }
        .login-right {
            width: 420px; background: #fff;
            display: flex; flex-direction: column; justify-content: center;
            padding: 60px 48px;
        }
        .login-right h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 26px; font-weight: 800; color: #1c2b45; margin-bottom: 6px;
        }
        .login-right .subtitle { color: #6b7a99; font-size: 14px; margin-bottom: 36px; }
        .form-label { font-size: 13px; font-weight: 600; color: #6b7a99; margin-bottom: 6px; display: block; }
        .form-control {
            border-radius: 10px; border: 1px solid #dde3f0; padding: 12px 14px;
            font-size: 14px; color: #1c2b45;
            transition: border .2s, box-shadow .2s;
        }
        .form-control:focus { border-color: #2557a7; box-shadow: 0 0 0 3px rgba(37,87,167,0.12); outline: none; }
        .input-icon { position: relative; }
        .input-icon .icon { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #aab; cursor: pointer; }
        .btn-login {
            width: 100%; padding: 13px; border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), #ff7a45);
            color: #fff; border: none; font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700; font-size: 15px; cursor: pointer;
            transition: all .2s; box-shadow: 0 6px 20px rgba(232,72,12,0.3);
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 10px 28px rgba(232,72,12,0.4); }
        .alert-danger { border-radius: 10px; font-size: 13px; }
        .form-group { margin-bottom: 20px; }
        .footer-note { text-align: center; font-size: 12px; color: #aab; margin-top: 32px; }
        @media(max-width:768px) { .login-left { display: none; } .login-right { width: 100%; } }
    </style>
</head>
<body>

<div class="login-left">
    <div class="logo-wrap"><i class="fas fa-ad"></i></div>
    <h1>Sistem Pendaftaran<br>Reklame Digital</h1>
    <p>Platform terintegrasi untuk manajemen pemesanan reklame dengan pendekatan Lean Manufacturing — efisien, terukur, transparan.</p>
    <ul class="feature-list">
        <li><div class="icon"><i class="fas fa-map-marker-alt"></i></div> Peta interaktif lokasi pemasangan</li>
        <li><div class="icon"><i class="fas fa-stream"></i></div> Kanban board alur produksi</li>
        <li><div class="icon"><i class="fas fa-chart-line"></i></div> Analitik & laporan real-time</li>
        <li><div class="icon"><i class="fas fa-recycle"></i></div> Analisis waste Lean Manufacturing</li>
    </ul>
</div>

<div class="login-right">
    <h2>Selamat Datang 👋</h2>
    <p class="subtitle">Masuk ke Sistem Reklame PT Menu Media Satu</p>

    <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('auth/login') ?>">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

        <div class="form-group">
            <label class="form-label">Username / Email</label>
            <div class="input-icon">
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="username">
                <span class="icon"><i class="fas fa-user"></i></span>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-icon">
                <input type="password" name="password" class="form-control" id="inputPwd" placeholder="Masukkan password" required autocomplete="current-password">
                <span class="icon" onclick="togglePwd()"><i class="fas fa-eye" id="eyeIcon"></i></span>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <label style="font-size:13px;cursor:pointer">
                <input type="checkbox" name="remember" style="margin-right:4px"> Ingat saya
            </label>
            <a href="#" style="font-size:13px;color:var(--accent);text-decoration:none">Lupa password?</a>
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt mr-2"></i>Masuk
        </button>
    </form>

    <div class="footer-note">
        © 2025 PT Menu Media Satu. All rights reserved.<br>
        <small>Sistem Informasi Reklame v1.0</small>
    </div>
</div>

<script>
function togglePwd() {
    const input = document.getElementById('inputPwd');
    const icon = document.getElementById('eyeIcon');
    if(input.type === 'password') { input.type = 'text'; icon.className = 'fas fa-eye-slash'; }
    else { input.type = 'password'; icon.className = 'fas fa-eye'; }
}
</script>
</body>
</html>
