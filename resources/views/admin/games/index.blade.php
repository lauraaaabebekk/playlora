<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Gim - Playlora Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0d0718] text-purple-50 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white">Kelola Gim</h1>
                <p class="text-sm text-purple-300">Tambah, ubah, dan hapus data gim di katalog Playlora</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg bg-purple-950/80 border border-purple-700/50 text-sm text-purple-200 hover:bg-purple-900">
                    Dashboard
                </a>
                <a href="{{ route('admin.games.create') }}" class="px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-500 text-sm font-semibold text-white">
                    + Tambah Gim
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-950/70 border border-emerald-500/40 text-emerald-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-[#160c29] border border-purple-800/40 rounded-xl overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-purple-950/70 text-purple-200 border-b border-purple-800/40">
                    <tr>
                        <th class="py-3 px-4">Thumbnail</th>
                        <th class="py-3 px-4">Judul</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Link itch.io</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-900/40">
                    @forelse ($games as $game)
                        <tr class="hover:bg-purple-950/30">
                            <td class="py-3 px-4">
                                @if ($game->thumbnail)
                                    <img src="{{ asset('storage/' . $game->thumbnail) }}" alt="{{ $game->title }}" class="w-16 h-12 object-cover rounded-md border border-purple-700/40">
                                @else
                                    <span class="text-xs text-purple-400">Tanpa gambar</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold text-white">{{ $game->title }}</td>
                            <td class="py-3 px-4 text-purple-200">{{ $game->category->name ?? '-' }}</td>
                            <td class="py-3 px-4">
                                @if ($game->itch_url)
                                    <a href="{{ $game->itch_url }}" target="_blank" rel="noopener noreferrer" class="text-purple-300 underline hover:text-white">
                                        Buka itch.io
                                    </a>
                                @else
                                    <span class="text-xs text-purple-400">Belum ada link</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.games.edit', $game) }}" class="inline-block px-3 py-1.5 rounded-md bg-purple-800/70 hover:bg-purple-700 text-xs text-white mr-1">
                                    Ubah
                                </a>
                                <form action="{{ route('admin.games.destroy', $game) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus gim ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-md bg-rose-900/70 hover:bg-rose-800 text-xs text-rose-100">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-4 text-center text-purple-300">
                                Belum ada data gim. Klik "+ Tambah Gim" untuk mulai mengisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>