<?php

namespace App\Http\Controllers;

use App\Models\Objectif;
use Illuminate\Support\Facades\Auth;

class MapController extends Controller
{
    public function index()
    {
        $objectifs = Auth::user()->objectifs()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        return view('map.index', compact('objectifs'));
    }

    public function getGoalsGeoJson()
    {
        $objectifs = Auth::user()->objectifs()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $features = $objectifs->map(function ($objectif) {
            return [
                'type' => 'Feature',
                'properties' => [
                    'id' => $objectif->id,
                    'titre' => $objectif->titre,
                    'description' => $objectif->description,
                    'categorie' => $objectif->categorie,
                    'progression' => $objectif->progression,
                    'url' => route('goals.show', $objectif),
                ],
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [$objectif->longitude, $objectif->latitude],
                ],
            ];
        });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}
?>