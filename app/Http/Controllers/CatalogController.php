<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $games = Game::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');
                $query->where('title', 'like', '%' . $search . '%');
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->input('category'));
            })
            ->latest()
            ->get();

        return view('catalog.index', compact('games', 'categories'));
    }

    public function show(Game $game)
    {
        $game->load('category');

        return view('catalog.show', compact('game'));
    }
}