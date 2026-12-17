<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Etape;
use App\Models\Objectif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GoalController extends Controller
{
    private const CATEGORIES = 'sport,etudes,projet,sante,autre';

    public function index()
    {
        $objectifs = Auth::user()->objectifs()
            ->with('etapes')
            ->orderBy('date_limite', 'asc')
            ->get();

        $badges = Auth::user()->badges;

        return view('goals.index', compact('objectifs', 'badges'));
    }

    public function create()
    {
        return view('goals.create');
    }

    public function store(Request $request)
    {
        $objectif = Auth::user()->objectifs()->create($this->validated($request));

        return redirect()->route('goals.show', $objectif)
            ->with('success', 'Objectif créé avec succès !');
    }

    public function show(Objectif $objectif)
    {
        $this->authorize('view', $objectif);
        $objectif->load('etapes');

        return view('goals.show', compact('objectif'));
    }

    public function edit(Objectif $objectif)
    {
        $this->authorize('update', $objectif);

        return view('goals.edit', compact('objectif'));
    }

    public function update(Request $request, Objectif $objectif)
    {
        $this->authorize('update', $objectif);
        $objectif->update($this->validated($request));

        return redirect()->route('goals.show', $objectif)
            ->with('success', 'Objectif mis à jour avec succès !');
    }

    public function destroy(Objectif $objectif)
    {
        $this->authorize('delete', $objectif);
        $objectif->delete();

        return redirect()->route('goals.index')
            ->with('success', 'Objectif supprimé avec succès !');
    }

    public function addStep(Request $request, Objectif $objectif)
    {
        $this->authorize('update', $objectif);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_limite' => 'nullable|date',
        ]);

        $objectif->etapes()->create(array_merge($validated, [
            'ordre' => $objectif->etapes()->count() + 1,
        ]));
        $objectif->updateProgression();

        return back()->with('success', 'Étape ajoutée avec succès !');
    }

    public function toggleStep(Etape $etape)
    {
        $objectif = $etape->objectif;
        $this->authorize('update', $objectif);

        $etape->update(['complete' => ! $etape->complete]);
        $objectif->updateProgression();
        $this->awardBadges();

        return back();
    }

    public function destroyStep(Etape $etape)
    {
        $objectif = $etape->objectif;
        $this->authorize('update', $objectif);

        $etape->delete();
        $objectif->updateProgression();

        return back()->with('success', 'Étape supprimée.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie' => 'required|in:' . self::CATEGORIES,
            'date_limite' => 'nullable|date',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        // La colonne description n'accepte pas NULL en base
        $validated['description'] = $validated['description'] ?? '';
        // Une case décochée n'est pas envoyée par le navigateur
        $validated['is_public'] = $request->boolean('is_public');

        return $validated;
    }

    // Attribue les badges dont la condition est remplie
    private function awardBadges(): void
    {
        $user = Auth::user();
        $userId = $user->id;

        $goalsDone = $user->objectifs()->where('progression', '>=', 100)->count();
        $stepsDone = Etape::where('complete', true)
            ->whereHas('objectif', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->count();

        $conditions = [];
        if ($goalsDone >= 1) {
            $conditions[] = 'first_goal_completed';
        }
        if ($stepsDone >= 10) {
            $conditions[] = 'ten_steps_completed';
        }

        if ($conditions) {
            $ids = Badge::whereIn('condition', $conditions)->pluck('id')->all();
            $user->badges()->syncWithoutDetaching($ids);
        }
    }
}
