<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    // Menampilkan semua game
    public function index()
    {
        $games = Game::with('category')->get();

        return view('admin.games.index', compact('games'));
    }

    // Menampilkan form tambah game
    public function create()
    {
        $categories = Category::all();

        return view('admin.games.create', compact('categories'));
    }

    // Menyimpan game baru
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'developer' => 'nullable',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'game_link' => 'nullable|url',
            'platform' => 'required',
        ]);

        $data = $request->all();

        // Upload gambar
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('games', 'public');
        }

        Game::create($data);

        return redirect()->route('admin.games.index')
            ->with('success', 'Game berhasil ditambahkan!');
    }

    // Menampilkan form edit game
    public function edit(Game $game)
    {
        $categories = Category::all();

        return view('admin.games.edit', compact('game', 'categories'));
    }

    // Memperbarui data game
    public function update(Request $request, Game $game)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'developer' => 'nullable',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'game_link' => 'nullable|url',
            'platform' => 'required',
        ]);

        $data = $request->all();

        // Upload gambar baru dan hapus gambar lama
        if ($request->hasFile('image')) {

            if ($game->image && Storage::disk('public')->exists($game->image)) {
                Storage::disk('public')->delete($game->image);
            }

            $data['image'] = $request->file('image')
                ->store('games', 'public');
        }

        $game->update($data);

        return redirect()->route('admin.games.index')
            ->with('success', 'Game berhasil diperbarui!');
    }

    // Menghapus game
    public function destroy(Game $game)
    {
        // Hapus gambar game dari penyimpanan
        if ($game->image && Storage::disk('public')->exists($game->image)) {
            Storage::disk('public')->delete($game->image);
        }

        $game->delete();

        return redirect()->route('admin.games.index')
            ->with('success', 'Game berhasil dihapus!');
    }
}
