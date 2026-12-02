<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Playlora</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at top right, #2e1065 0%, #14082b 48%, #090414 100%);
            color: #f5f3ff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth-shell {
            width: 100%;
            max-width: 920px;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            background: rgba(24, 10, 48, 0.88);
            border: 1px solid rgba(167, 139, 250, 0.22);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(5, 2, 12, 0.75);
        }
        .brand-panel {
            padding: 44px 38px;
            background: linear-gradient(160deg, #3b0764 0%, #1e0b3d 60%, #120626 100%);
            border-right: 1px solid rgba(167, 139, 250, 0.16);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-tag {
            display: inline-block;
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #d8b4fe;
            border: 1px solid rgba(216, 180, 254, 0.28);
            padding: 6px 12px;
            border-radius: 999px;
            width: fit-content;
        }
        .brand-title {
            font-size: 32px;
            line-height: 1.2;
            font-weight: 700;
            margin-top: 22px;
            color: #ffffff;
        }
        .brand-desc {
            margin-top: 14px;
            font-size: 14px;
            line-height: 1.65;
            color: #ddd6fe;
        }
        .brand-foot {
            margin-top: 32px;
            font-size: 13px;
            color: #c4b5fd;
        }
        .form-panel {
            padding: 44px 38px;
            background: #120724;
        }
        .form-heading {
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
        }
        .form-sub {
            margin-top: 6px;
            font-size: 14px;
            color: #b8a8e6;
        }
        .field {
            margin-top: 20px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #e9d5ff;
            margin-bottom: 8px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid rgba(167, 139, 250, 0.28);
            background: #1d0c38;
            color: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #c084fc;
            background: #251047;
        }
        .row-meta {
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            color: #c4b5fd;
        }
        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .error-box {
            margin-top: 16px;
            padding: 11px 14px;
            border-radius: 10px;
            background: rgba(153, 27, 27, 0.35);
            border: 1px solid rgba(248, 113, 113, 0.45);
            color: #fecaca;
            font-size: 13px;
        }
        .btn-submit {
            margin-top: 24px;
            width: 100%;
            padding: 13px 16px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #7e22ce 0%, #581c87 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: filter 0.2s, transform 0.15s;
        }
        .btn-submit:hover {
            filter: brightness(1.12);
        }
        .btn-submit:active {
            transform: scale(0.99);
        }
        .switch-link {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #b8a8e6;
        }
        .switch-link a {
            color: #d8b4fe;
            font-weight: 600;
            text-decoration: none;
        }
        .switch-link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 780px) {
            .auth-shell { grid-template-columns: 1fr; }
            .brand-panel { border-right: none; border-bottom: 1px solid rgba(167, 139, 250, 0.16); padding: 28px; }
            .form-panel { padding: 28px; }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="brand-panel">
            <div>
                <span class="brand-tag">Playlora Studio Hub</span>
                <h1 class="brand-title">Masuk ke Pusat Rilis Gim</h1>
                <p class="brand-desc">
                    Akses akun studio untuk mengelola katalog rilisan gim 3D kelompok atau masuk sebagai pengguna terdaftar.
                </p>
            </div>
            <div class="brand-foot">
                Katalog &amp; detail gim tetap dapat dilihat langsung oleh pengunjung tanpa login.
            </div>
        </div>

        <div class="form-panel">
            <h2 class="form-heading">Selamat Datang Kembali</h2>
            <p class="form-sub">Masukkan email dan kata sandi akun kamu.</p>

            @if ($errors->any())
                <div class="error-box">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <div class="row-meta">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">Masuk</button>
            </form>

            <p class="switch-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        </div>
    </div>
</body>
</html>