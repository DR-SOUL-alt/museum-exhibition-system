<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Museum;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    public function __construct()
    {
        // Только для create, store, edit, update, destroy - требуется авторизация
        $this->middleware('auth')->except(['index']);
    }

    public function index(Request $request)
    {
        $museums = Museum::all();

        $query = Exhibition::with('museum')->orderBy('date', 'desc');

        if ($request->filled('museum_id')) {
            $query->where('museum_id', $request->museum_id);
        }

        $exhibitions = $query->get();

        return view('exhibitions.index', compact('exhibitions', 'museums'));
    }

    public function create()
    {
        $museums = Museum::all();
        return view('exhibitions.create', compact('museums'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'museum_id' => 'required|exists:museums,id',
        ]);

        Exhibition::create($request->all());
        return redirect()->route('exhibitions.index');
    }

    public function edit(Exhibition $exhibition)
    {
        $museums = Museum::all();
        return view('exhibitions.edit', compact('exhibition', 'museums'));
    }

    public function update(Request $request, Exhibition $exhibition)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'museum_id' => 'required|exists:museums,id',
        ]);

        $exhibition->update($request->all());
        return redirect()->route('exhibitions.index');
    }

    public function destroy(Exhibition $exhibition)
    {
        $exhibition->delete();
        return redirect()->route('exhibitions.index');
    }
}
