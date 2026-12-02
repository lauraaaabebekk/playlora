<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori — Admin Playlora</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; font-family: 'Segoe UI', system-ui, sans-serif; background: #0d0718; color: #f3e8ff; padding: 32px; }
        .box { max-width: 520px; margin: 0 auto; background: #170b2b; border: 1px solid #2e1854; border-radius: 12px; padding: 24px; }
        h1 { font-size: 20px; margin-bottom: 18px; color: #fff; }
        label { display: block; font-size: 13px; color: #c4b5fd; margin-bottom: 6px; }
        input { width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid #4c1d95; background: #0d0718; color: #fff; margin-bottom: 14px; }
        .row { display: flex; gap: 10px; }
        .btn { background: #6b21a8; color: #fff; border: none; padding: 10px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-cancel { background: #2b1452; }
        .err { color: #fda4af; font-size: 12px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Edit Kategori</h1>

        @if($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="name">Nama Kategori</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>

            <div class="row">
                <button type="submit" class="btn">Update</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-cancel">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>