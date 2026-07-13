<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RealisationRequest;
use App\Models\Realisation;
use Illuminate\Support\Facades\Storage;

class RealisationController extends Controller
{
    public function index()
    {
        $realisations = Realisation::orderBy('order')->get();
        return view('admin.realisations.index', compact('realisations'));
    }

    public function create()
    {
        return view('admin.realisations.create');
    }

    public function store(RealisationRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('realisations', 'public');
        }

        Realisation::create($data);

        return redirect()->route('admin.realisations.index')->with('success', 'Réalisation ajoutée avec succès.');
    }

    public function edit(Realisation $realisation)
    {
        return view('admin.realisations.edit', compact('realisation'));
    }

    public function update(RealisationRequest $request, Realisation $realisation)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            if ($realisation->cover_image) {
                Storage::disk('public')->delete($realisation->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('realisations', 'public');
        }

        $realisation->update($data);

        return redirect()->route('admin.realisations.index')->with('success', 'Réalisation mise à jour.');
    }

    public function destroy(Realisation $realisation)
    {
        if ($realisation->cover_image) {
            Storage::disk('public')->delete($realisation->cover_image);
        }
        $realisation->delete();

        return back()->with('success', 'Réalisation supprimée.');
    }
}