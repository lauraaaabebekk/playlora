<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Playlora</title>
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
        .stats {
            display: flex;
            gap: 28px;
            margin-top: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid #261445;
        }
        .stat-item strong {
            display: block;
            font-size: 24px;
            color: #fff;
        }
        .stat-item span {
            font-size: 12px;
            color: #a78bfa;
        }
        .section {
            margin-top: 24px;
        }
        .section h2 {
            font-size: 15px;
            font-weight: 600;
            color: #e9d5ff;
            margin-bottom: 10px;
        }
        .section p {
            font-size: 14px;
            color: #b8a8e6;
            line-height: 1.6;
            max-width: 620px;
        }
        .quick-links {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }
        .btn-link {
            text-decoration: none;
            background: #581c87;
            color: #fff;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-link:hover {
            background: #6b21a8;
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
                <span>Studio Admin</span>
            </div>
            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}" class="active">Ringkasan</a>
                <a href="{{ route('admin.games.index') }}">Gim</a>
                <a href="{{ route('admin.categories.index') }}">Kategori</a>
                <a href="{{ route('catalog.index') }}">Lihat Katalog</a>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </aside>

    <main class="main">
        <div class="header">
            <h1>Dashboard Admin</h1>
            <p>{{ auth()->user()->name }} · {{ auth()->user()->email }}</p>
        </div>

        <div class="stats">
            <div class="stat-item">
                <strong>{{ \App\Models\Game::count() }}</strong>
                <span>Total Gim</span>
            </div>
            <div class="stat-item">
                <strong>{{ \App\Models\Category::count() }}</strong>
                <span>Kategori</span>
            </div>
        </div>

        <div class="section">
            <h2>Catatan Kerja</h2>
            <p>
                Kelola kategori dan data rilisan gim studio Playlora melalui menu di samping atau tombol cepat di bawah ini.
            </p>
            <div class="quick-links">
                <a href="{{ route('admin.categories.index') }}" class="btn-link">+ Kelola Kategori</a>
                <a href="{{ route('admin.games.index') }}" class="btn-link">+ Kelola Gim</a>
            </div>
        </div>
    </main>
</body>
</html>