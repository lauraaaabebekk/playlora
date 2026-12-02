<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Playlora</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #0d0718;
            color: #f3e8ff;
            display: flex;
        }
        .sidebar {
            width: 220px;
            background: #170b2b;
            border-right: 1px solid #2e1854;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .logo {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            padding: 0 8px 20px;
            border-bottom: 1px solid #2e1854;
        }
        .logo span {
            display: block;
            font-size: 11px;
            font-weight: 400;
            color: #a78bfa;
            margin-top: 2px;
        }
        .nav {
            margin-top: 16px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .nav a {
            text-decoration: none;
            color: #c4b5fd;
            font-size: 14px;
            padding: 9px 12px;
            border-radius: 8px;
        }
        .nav a.active, .nav a:hover {
            background: #2b1452;
            color: #fff;
        }
        .logout-btn {
            width: 100%;
            padding: 9px 12px;
            border-radius: 8px;
            border: 1px solid #4c1d95;
            background: transparent;
            color: #e9d5ff;
            font-size: 13px;
            cursor: pointer;
        }
        .logout-btn:hover {
            background: #3b0764;
        }
        .main {
            flex: 1;
            padding: 32px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding-bottom: 18px;
            border-bottom: 1px solid #261445;
        }
        .header h1 {
            font-size: 22px;
            font-weight: 600;
            color: #fff;
        }
        .header p {
            font-size: 13px;
            color: #a78bfa;
        }
        .section {
            margin-top: 24px;
        }
        .section h2 {
            font-size: 15px;
            font-weight: 600;
            color: #e9d5ff;
            margin-bottom: 8px;
        }
        .section p {
            font-size: 14px;
            color: #b8a8e6;
            line-height: 1.6;
            max-width: 620px;
        }
        @media (max-width: 720px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; border-right: none; border-bottom: 1px solid #2e1854; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="logo">
                Playlora
                <span>Area User</span>
            </div>
            <nav class="nav">
                <a href="{{ route('dashboard') }}" class="active">Beranda</a>
                <a href="{{ url('/') }}">Katalog Gim</a>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </aside>

    <main class="main">
        <div class="header">
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p>{{ auth()->user()->email }}</p>
        </div>

        <div class="section">
            <h2>Rilisan Gim Studio</h2>
            <p>
                Selamat datang di Playlora. Kamu bisa menelusuri daftar rilisan gim buatan studio dan membuka halaman detail atau tautan unduhannya.
            </p>
        </div>
    </main>
</body>
</html>