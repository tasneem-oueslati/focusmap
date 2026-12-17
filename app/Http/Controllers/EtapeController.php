<?php

namespace App\Http\Controllers;

use App\Models\Etape;
use App\Models\Objectif;
use Illuminate\Http\Request;

class EtapeController extends Controller
{
    public function index()
    {
        $etapes = Etape::with('objectif')->get();
        return view('etapes.index', compact('etapes'));
    }

    public function create()
    {
        $objectifs = Objectif::all();
        return view('etapes.create', compact('objectifs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'objectif_id' => 'required|exists:objectifs,id',
        ]);

        Etape::create($request->all());

        return redirect()->route('etapes.index')->with('success', 'Étape ajoutée avec succès.');
    }

    public function show(Etape $etape)
    {
        return view('etapes.show', compact('etape'));
    }

    public function edit(Etape $etape)
    {
        $objectifs = Objectif::all();
        return view('etapes.edit', compact('etape', 'objectifs'));
    }

    public function update(Request $request, Etape $etape)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'objectif_id' => 'required|exists:objectifs,id',
        ]);

        $etape->update($request->all());

        return redirect()->route('etapes.index')->with('success', 'Étape mise à jour avec succès.');
    }

    public function destroy(Etape $etape)
    {
        $etape->delete();
        return redirect()->route('etapes.index')->with('success', 'Étape supprimée avec succès.');
    }
}
