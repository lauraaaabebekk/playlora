<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $game->title ?? 'Detail Gim' }} — Playlora</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #0d0718;
            color: #f3e8ff;
            padding: 28px 24px;
        }
        .container {
            max-width: 780px;
            margin: 0 auto;
        }
        .back-link {
            display: inline-block;
            text-decoration: none;
            color: #c4b5fd;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .detail-box {
            background: #170b2b;
            border: 1px solid #2e1854;
            border-radius: 12px;
            padding: 24px;
        }
        .badge {
            display: inline-block;
            font-size: 12px;
            color: #c4b5fd;
            background: #261445;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        h1 {
            font-size: 24px;
            color: #fff;
            margin-bottom: 12px;
        }
        p.desc {
            font-size: 14px;
            color: #d8c8ff;
            line-height: 1.7;
            margin-bottom: 20px;
        }
        .itch-btn {
            display: inline-block;
            text-decoration: none;
            background: #6d28d9;
            color: #fff;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('catalog.index') }}" class="back-link">&larr; Kembali ke Katalog</a>

        <div class="detail-box">
            <span class="badge">{{ $game->category->name ?? 'Umum' }}</span>
            <h1>{{ $game->title ?? 'Judul Gim' }}</h1>
            <p class="desc">{{ $game->description ?? 'Belum ada deskripsi.' }}</p>

            @if(!empty($game->itch_url))
                <a href="{{ $game->itch_url }}" target="_blank" rel="noopener noreferrer" class="itch-btn">
                    Buka di itch.io
                </a>
            @endif
        </div>
    </div>
</body>
</html>