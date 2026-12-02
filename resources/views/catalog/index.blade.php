<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Playlora — Pusat Rilis Gim Studio</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: radial-gradient(circle at top right, rgba(124, 58, 237, 0.22), transparent 45%), #0d0718;
            color: #f3e8ff;
        }
        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px 64px;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(167, 139, 250, 0.14);
            gap: 16px;
            flex-wrap: wrap;
        }
        .brand {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #fff;
            text-decoration: none;
        }
        .brand span {
            color: #a855f7;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }
        .nav-links a {
            text-decoration: none;
            color: #d8b4fe;
            font-size: 14px;
            font-weight: 500;
        }
        .nav-links a:hover { color: #fff; }
        .btn {
            text-decoration: none;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #4c1d95;
            color: #f3e8ff;
            background: #170b2b;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }
        .btn-primary {
            background: linear-gradient(135deg, #7e22ce, #581c87);
            border-color: #a855f7;
            color: #fff;
        }
        .btn-primary:hover {
            filter: brightness(1.1);
        }

        /* Hero Section */
        .hero {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 28px;
            align-items: center;
            padding: 44px 0 36px;
        }
        .hero-tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: #d8b4fe;
            background: rgba(126, 34, 206, 0.25);
            border: 1px solid rgba(192, 132, 252, 0.35);
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        .hero h1 {
            font-size: clamp(32px, 5vw, 50px);
            line-height: 1.08;
            font-weight: 800;
            color: #fff;
            margin-bottom: 14px;
        }
        .hero h1 span {
            color: #c084fc;
        }
        .hero p {
            font-size: 15px;
            line-height: 1.65;
            color: #c4b5fd;
            max-width: 540px;
            margin-bottom: 24px;
        }
        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Featured Cards in Hero */
        .featured-box {
            background: rgba(23, 11, 43, 0.88);
            border: 1px solid #3b1d6e;
            border-radius: 18px;
            padding: 18px;
        }
        .featured-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #c084fc;
            margin-bottom: 12px;
            font-weight: 700;
        }
        .featured-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .featured-card {
            background: #100720;
            border: 1px solid #2d1654;
            border-radius: 14px;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }
        .featured-card:hover {
            border-color: #a855f7;
        }
        .featured-card img,
        .featured-placeholder {
            width: 100%;
            height: 135px;
            object-fit: cover;
            display: block;
            background: #241047;
        }
        .featured-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #b794f4;
            padding: 10px;
            text-align: center;
        }
        .featured-meta {
            padding: 10px 12px;
        }
        .featured-meta strong {
            display: block;
            font-size: 13px;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .featured-meta small {
            font-size: 11px;
            color: #a78bfa;
        }

        /* About Section */
        .about-strip {
            margin: 12px 0 42px;
            background: #150a28;
            border: 1px solid #2e1854;
            border-radius: 16px;
            padding: 22px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .about-strip h2 {
            font-size: 18px;
            color: #fff;
            margin-bottom: 6px;
        }
        .about-strip p {
            font-size: 14px;
            color: #c4b5fd;
            max-width: 720px;
            line-height: 1.6;
        }

        /* Catalog Section */
        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .section-head h2 {
            font-size: 26px;
            font-weight: 800;
            color: #fff;
        }
        .section-head p {
            font-size: 14px;
            color: #b8a8e6;
        }
        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        input, select {
            background: #170b2b;
            border: 1px solid #32195c;
            color: #f3e8ff;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 14px;
        }
        input {
            flex: 1;
            min-width: 220px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
        }
        .card {
            background: #170b2b;
            border: 1px solid #2e1854;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card:hover {
            border-color: #7e22ce;
        }
        .card-thumb,
        .card-placeholder {
            width: 100%;
            height: 175px;
            object-fit: cover;
            display: block;
            background: #231044;
        }
        .card-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #a78bfa;
        }
        .card-body {
            padding: 16px;
        }
        .badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            color: #d8b4fe;
            background: #28154a;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 8px;
        }
        .card h3 {
            font-size: 17px;
            color: #fff;
            margin-bottom: 6px;
        }
        .card p {
            font-size: 13px;
            color: #b8a8e6;
            line-height: 1.5;
        }
        .card-actions {
            padding: 12px 16px 16px;
            border-top: 1px solid #251344;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .detail-link {
            text-decoration: none;
            color: #e9d5ff;
            font-size: 13px;
            font-weight: 600;
        }
        .detail-link:hover { color: #fff; }
        .itch-btn {
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            background: #6d28d9;
            padding: 7px 12px;
            border-radius: 8px;
        }
        .itch-btn:hover { background: #7c3aed; }
        .empty {
            padding: 28px;
            background: #170b2b;
            border: 1px solid #2e1854;
            border-radius: 14px;
            color: #c4b5fd;
            font-size: 14px;
        }

        @media (max-width: 820px) {
            .hero {
                grid-template-columns: 1fr;
                padding-top: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="navbar" id="home">
            <a href="{{ route('catalog.index') }}" class="brand">PLAY<span>LORA</span></a>

            <nav class="nav-links">
                <a href="#home">Home</a>
                <a href="#games">Games</a>
                <a href="#about">About</a>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                @endauth
            </nav>
        </header>

        <section class="hero">
            <div>
                <span class="hero-tag">STUDIO RILIS GIM 3D</span>
                <h1>Playful Minds. <span>Serious Games.</span></h1>
                <p>
                    Pusat rilis resmi gim studio Playlora. Jelajahi rilisan gim 3D kami, baca detailnya, dan mainkan langsung melalui tautan itch.io.
                </p>
                <div class="hero-actions">
                    <a href="#games" class="btn btn-primary">Explore Games &rarr;</a>
                    <a href="#about" class="btn">About Studio</a>
                </div>
            </div>

            <div class="featured-box">
                <div class="featured-label">Game Unggulan</div>
                <div class="featured-grid">
                    @forelse($games->take(2) as $featured)
                        <a href="{{ route('catalog.show', $featured->id) }}" class="featured-card">
                            @if(!empty($featured->thumbnail))
                                <img src="{{ asset('storage/' . $featured->thumbnail) }}" alt="{{ $featured->title }}">
                            @else
                                <div class="featured-placeholder">{{ $featured->title }}</div>
                            @endif
                            <div class="featured-meta">
                                <strong>{{ $featured->title }}</strong>
                                <small>{{ $featured->category->name ?? 'Unggulan' }}</small>
                            </div>
                        </a>
                    @empty
                        <div class="featured-placeholder" style="grid-column: span 2; height: 110px;">
                            Tambahkan gim di admin untuk menampilkan game unggulan.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="about-strip" id="about">
            <div>
                <h2>About Playlora Studio</h2>
                <p>
                    Playlora adalah ruang rilis karya gim tim kami—mulai dari eksplorasi level, desain karakter, hingga build siap main. Setiap rilisan utama terhubung langsung ke halaman detail dan tautan itch.io.
                </p>
            </div>
            <a href="#games" class="btn">Lihat Katalog</a>
        </section>

        <section id="games">
            <div class="section-head">
                <div>
                    <h2>Katalog Gim</h2>
                    <p>Daftar gim buatan kelompok beserta detail dan tautan rilis.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('catalog.index') }}#games" class="filter-bar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul gim...">
                <select name="category">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Cari / Filter</button>
                @if(request()->filled('search') || request()->filled('category'))
                    <a href="{{ route('catalog.index') }}#games" class="btn">Reset</a>
                @endif
            </form>

            @if($games->isEmpty())
                <div class="empty">
                    Belum ada gim yang sesuai dengan pencarian atau data gim masih kosong.
                </div>
            @else
                <div class="grid">
                    @foreach($games as $game)
                        <article class="card">
                            <div>
                                @if(!empty($game->thumbnail))
                                    <img src="{{ asset('storage/' . $game->thumbnail) }}" alt="{{ $game->title }}" class="card-thumb">
                                @else
                                    <div class="card-placeholder">Artwork Gim</div>
                                @endif

                                <div class="card-body">
                                    <span class="badge">{{ $game->category->name ?? 'Umum' }}</span>
                                    <h3>{{ $game->title }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($game->description ?? '', 105) }}</p>
                                </div>
                            </div>

                            <div class="card-actions">
                                <a href="{{ route('catalog.show', $game->id) }}" class="detail-link">Detail &rarr;</a>
                                @if(!empty($game->itch_url))
                                    <a href="{{ $game->itch_url }}" target="_blank" rel="noopener noreferrer" class="itch-btn">itch.io</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</body>
</html>