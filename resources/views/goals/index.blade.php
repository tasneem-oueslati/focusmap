@extends('layouts.app')

@section('content')
<div class="row justify-content-between align-items-center mb-4">
    <div class="col-md-6">
        <h1 class="h3 mb-0">Mes objectifs</h1>
    </div>
    <div class="col-md-6 text-md-end mt-2 mt-md-0">
        <a href="{{ route('goals.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvel objectif
        </a>
        <a href="{{ route('map.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-map"></i> Vue carte
        </a>
    </div>
</div>

@if($badges->isNotEmpty())
    <div class="mb-4">
        @foreach($badges as $badge)
            <span class="badge text-bg-warning me-1" title="{{ $badge->description }}">
                <i class="{{ $badge->icone }}"></i> {{ $badge->nom }}
            </span>
        @endforeach
    </div>
@endif

@if($objectifs->isEmpty())
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <p class="mb-3 text-muted">Vous n'avez pas encore d'objectif.</p>
            <a href="{{ route('goals.create') }}" class="btn btn-primary">Créer mon premier objectif</a>
        </div>
    </div>
@else
    <div class="row">
        @foreach($objectifs as $objectif)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="card-title">{{ $objectif->titre }}</h5>
                        <span class="badge bg-{{ $objectif->progression >= 100 ? 'success' : ($objectif->progression > 50 ? 'warning' : 'danger') }}">
                            {{ $objectif->progression }}%
                        </span>
                    </div>
                    <h6 class="card-subtitle mb-2 text-muted">{{ ucfirst($objectif->categorie) }}</h6>
                    <p class="card-text">{{ \Illuminate\Support\Str::limit($objectif->description, 100) }}</p>
                    @if($objectif->date_limite)
                        <p class="text-muted small mb-0">
                            <i class="far fa-calendar-alt"></i>
                            Échéance : {{ $objectif->date_limite->format('d/m/Y') }}
                        </p>
                    @endif
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('goals.show', $objectif) }}" class="btn btn-sm btn-outline-primary">Voir détails</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
