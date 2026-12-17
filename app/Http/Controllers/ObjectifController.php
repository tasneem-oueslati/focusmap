<?php

namespace App\Http\Controllers;

use App\Models\Objectif;
use Illuminate\Http\Request;

class ObjectifController extends Controller
{
    public function index()
    {
        $objectifs = Objectif::all();
        return view('objectifs.index', compact('objectifs'));
    }

    public function create()
    {
        return view('objectifs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'nullable',
        ]);

        Objectif::create($request->all());

        return redirect()->route('objectifs.index')->with('success', 'Objectif créé avec succès.');
    }

    public function show(Objectif $objectif)
    {
        return view('objectifs.show', compact('objectif'));
    }

    public function edit(Objectif $objectif)
    {
        return view('objectifs.edit', compact('objectif'));
    }

    public function update(Request $request, Objectif $objectif)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'nullable',
        ]);

        $objectif->update($request->all());

        return redirect()->route('objectifs.index')->with('success', 'Objectif mis à jour.');
    }

    public function destroy(Objectif $objectif)
    {
        $objectif->delete();
        return redirect()->route('objectifs.index')->with('success', 'Objectif supprimé.');
    }
}
