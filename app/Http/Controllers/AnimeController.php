<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anime;
use Illuminate\Support\Facades\Storage;

class AnimeController extends Controller
{
    public function index(Request $request)
    {
    $query = Anime::query();

    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $animes = Anime::all();

    return view('animes.index', compact('animes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('animes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'title' => 'required',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        'description' => 'nullable'
    ]);

    $imagePath = $request->file('image')->store('animes', 'public');

    Anime::create([
        'title' => $request->title,
        'image' => $imagePath,
        'description' => $request->description
    ]);

    return redirect()->route('animes.index');
    }

    /**
     * Display the specified resource.
     */
    public function showPublic(Anime $anime)
    {
        return view('anime-show', compact('anime'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Anime $anime)
    {
        return view('animes.edit', compact('anime'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Anime $anime)
    {
    $request->validate([
        'title' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'description' => 'nullable'
    ]);

    if ($request->hasFile('image')) {

        // Delete old image
        if ($anime->image && Storage::disk('public')->exists($anime->image)) {
            Storage::disk('public')->delete($anime->image);
        }

        $anime->image = $request->file('image')->store('animes', 'public');
    }

    $anime->title = $request->title;
    $anime->description = $request->description;
    $anime->save();

    return redirect()->route('animes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function catalog(Request $request)
    {
    $query = Anime::query();

    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('description', 'like', '%' . $request->search . '%');
        });
    }

    $animes = $query->get();

    return view('catalog', compact('animes'));
    }
    
}
