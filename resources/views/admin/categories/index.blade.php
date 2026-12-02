<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori — Admin Playlora</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; font-family: 'Segoe UI', system-ui, sans-serif; background: #0d0718; color: #f3e8ff; display: flex; }
        .sidebar { width: 220px; background: #170b2b; border-right: 1px solid #2e1854; padding: 24px 16px; display: flex; flex-direction: column; justify-content: space-between; }
        .logo { font-size: 18px; font-weight: 700; color: #fff; padding: 0 8px 20px; border-bottom: 1px solid #2e1854; }
        .logo span { display: block; font-size: 11px; font-weight: 400; color: #a78bfa; margin-top: 2px; }
        .nav { margin-top: 16px; display: flex; flex-direction: column; gap: 4px; }
        .nav a { text-decoration: none; color: #c4b5fd; font-size: 14px; padding: 9px 12px; border-radius: 8px; }
        .nav a.active, .nav a:hover { background: #2b1452; color: #fff; }
        .logout-btn { width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #4c1d95; background: transparent; color: #e9d5ff; font-size: 13px; cursor: pointer; }
        .main { flex: 1; padding: 32px; }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { font-size: 22px; color: #fff; }
        .btn { text-decoration: none; background: #6b21a8; color: #fff; padding: 9px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; }
        .btn:hover { background: #7e22ce; }
        .btn-sm { padding: 5px 10px; font-size: 12px; border-radius: 6px; }
        .btn-danger { background: #9f1239; }
        .btn-danger:hover { background: #be123c; }
        .alert { background: #1e3a2f; border: 1px solid #34d399; color: #d1fae5; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; background: #170b2b; border-radius: 10px; overflow: hidden; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #2e1854; font-size: 14px; }
        th { color: #c4b5fd; background: #221040; }
        .actions { display: flex; gap: 8px; align-items: center; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="logo">Playlora<span>Studio Admin</span></div>
            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
                <a href="{{ route('admin.games.index') }}">Gim</a>
                <a href="{{ route('admin.categories.index') }}" class="active">Kategori</a>
                <a href="{{ route('catalog.index') }}">Lihat Katalog</a>
            </nav>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </aside>

    <main class="main">
        <div class="top">
            <h1>Kelola Kategori</h1>
            <a href="{{ route('admin.categories.create') }}" class="btn">+ Tambah Kategori</a>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; color:#a78bfa;">Belum ada kategori. Klik "+ Tambah Kategori".</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>
</html>