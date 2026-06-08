<?php

namespace App\Http\Controllers;

use App\Models\Museum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MuseumController extends Controller
{
    public function index()
    {
        $museums = Museum::where('user_id', Auth::id())->latest()->get();

        return view('museums.index', compact('museums'));
    }

    public function create()
    {
        return view('museums.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::id();

        Museum::create($data);

        return redirect()->route('museums.index')->with('success', 'Museum created successfully.');
    }

    public function show(Museum $museum)
    {
        return redirect()->route('museums.index');
    }

    public function edit(Museum $museum)
    {
        if ($museum->user_id !== Auth::id()) {
            abort(403);
        }

        return view('museums.edit', compact('museum'));
    }

    public function update(Request $request, Museum $museum)
    {
        if ($museum->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $museum->update($data);

        return redirect()->route('museums.index')->with('success', 'Museum updated successfully.');
    }

    public function destroy(Museum $museum)
    {
        if ($museum->user_id !== Auth::id()) {
            abort(403);
        }

        $museum->delete();

        return redirect()->route('museums.index')->with('success', 'Museum deleted successfully.');
    }
}
