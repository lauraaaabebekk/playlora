<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with('category')->latest()->get();

        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.games.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'itch_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $slug = Str::slug($validated['title']) . '-' . Str::lower(Str::random(4));
        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('games', 'public');
        }

        Game::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'itch_url' => $validated['itch_url'] ?? null,
            'thumbnail' => $thumbnailPath,
        ]);

        return redirect()->route('admin.games.index')
            ->with('success', 'Data gim berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.games.edit', compact('game', 'categories'));
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'itch_url' => ['nullable', 'url', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $slug = ($game->title !== $validated['title'] || empty($game->slug))
            ? Str::slug($validated['title']) . '-' . Str::lower(Str::random(4))
            : $game->slug;

        $thumbnailPath = $game->thumbnail;

        if ($request->hasFile('thumbnail')) {
            if ($game->thumbnail) {
                Storage::disk('public')->delete($game->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('games', 'public');
        }

        $game->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'itch_url' => $validated['itch_url'] ?? null,
            'thumbnail' => $thumbnailPath,
        ]);

        return redirect()->route('admin.games.index')
            ->with('success', 'Data gim berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        if ($game->thumbnail) {
            Storage::disk('public')->delete($game->thumbnail);
        }

        $game->delete();

        return redirect()->route('admin.games.index')
            ->with('success', 'Data gim berhasil dihapus.');
    }
}