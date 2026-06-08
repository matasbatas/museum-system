<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Museum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExhibitionController extends Controller
{
    public function index(Request $request)
    {
        $museums = Museum::where('user_id', Auth::id())->orderBy('name')->get();

        $query = Exhibition::with('museum')
            ->whereHas('museum', function ($query) {
                $query->where('user_id', Auth::id());
            });

        if ($request->filled('museum_id')) {
            $query->where('museum_id', $request->museum_id);
        }

        $exhibitions = $query->orderBy('start_date', 'asc')->get();

        return view('exhibitions.index', compact('exhibitions', 'museums'));
    }

    public function create()
    {
        $museums = Museum::where('user_id', Auth::id())->get();

        return view('exhibitions.create', compact('museums'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'museum_id' => 'required|exists:museums,id',
        ]);

        $museum = Museum::findOrFail($data['museum_id']);

        if ($museum->user_id !== Auth::id()) {
            abort(403);
        }

        Exhibition::create($data);

        return redirect()->route('exhibitions.index')->with('success', 'Exhibition created successfully.');
    }

    public function show(Exhibition $exhibition)
    {
        return redirect()->route('exhibitions.index');
    }

    public function edit(Exhibition $exhibition)
    {
        if ($exhibition->museum->user_id !== Auth::id()) {
            abort(403);
        }

        $museums = Museum::where('user_id', Auth::id())->get();

        return view('exhibitions.edit', compact('exhibition', 'museums'));
    }

    public function update(Request $request, Exhibition $exhibition)
    {
        if ($exhibition->museum->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'museum_id' => 'required|exists:museums,id',
        ]);

        $museum = Museum::findOrFail($data['museum_id']);

        if ($museum->user_id !== Auth::id()) {
            abort(403);
        }

        $exhibition->update($data);

        return redirect()->route('exhibitions.index')->with('success', 'Exhibition updated successfully.');
    }

    public function destroy(Exhibition $exhibition)
    {
        if ($exhibition->museum->user_id !== Auth::id()) {
            abort(403);
        }

        $exhibition->delete();

        return redirect()->route('exhibitions.index')->with('success', 'Exhibition deleted successfully.');
    }
}
