<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Gim - Playlora Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0d0718] text-purple-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-white">Ubah Gim</h1>
            <a href="{{ route('admin.games.index') }}" class="text-sm text-purple-300 hover:text-white">← Kembali</a>
        </div>

        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-lg bg-rose-950/70 border border-rose-500/40 text-rose-200 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.games.update', $game) }}" method="POST" enctype="multipart/form-data" class="bg-[#160c29] border border-purple-800/40 rounded-xl p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-purple-200 mb-1">Judul Gim</label>
                <input type="text" id="title" name="title" value="{{ old('title', $game->title) }}" required class="w-full px-3.5 py-2 rounded-lg bg-[#0d0718] border border-purple-800/60 text-white focus:outline-none focus:border-purple-500">
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium text-purple-200 mb-1">Kategori</label>
                <select id="category_id" name="category_id" required class="w-full px-3.5 py-2 rounded-lg bg-[#0d0718] border border-purple-800/60 text-white focus:outline-none focus:border-purple-500">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $game->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="itch_url" class="block text-sm font-medium text-purple-200 mb-1">Link itch.io (opsional)</label>
                <input type="url" id="itch_url" name="itch_url" value="{{ old('itch_url', $game->itch_url) }}" placeholder="https://namastudio.itch.io/nama-gim" class="w-full px-3.5 py-2 rounded-lg bg-[#0d0718] border border-purple-800/60 text-white focus:outline-none focus:border-purple-500">
            </div>

            <div>
                <label for="thumbnail" class="block text-sm font-medium text-purple-200 mb-1">Thumbnail / Gambar Baru (opsional)</label>
                @if ($game->thumbnail)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $game->thumbnail) }}" alt="{{ $game->title }}" class="w-24 h-16 object-cover rounded-md border border-purple-700/40">
                    </div>
                @endif
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="w-full text-sm text-purple-200 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-purple-700 file:text-white hover:file:bg-purple-600">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-purple-200 mb-1">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="w-full px-3.5 py-2 rounded-lg bg-[#0d0718] border border-purple-800/60 text-white focus:outline-none focus:border-purple-500">{{ old('description', $game->description) }}</textarea>
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.games.index') }}" class="px-4 py-2 rounded-lg bg-purple-950 text-purple-200 text-sm">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-purple-600 hover:bg-purple-500 text-white text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>