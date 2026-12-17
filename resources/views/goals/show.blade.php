@extends('layouts.app')

@section('content')
@php
    $isOwner = auth()->id() === $objectif->user_id;
    $color = $objectif->progression >= 100 ? 'success' : ($objectif->progression > 50 ? 'warning' : 'danger');
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('goals.index') }}" class="text-decoration-none"><i class="fas fa-arrow-left"></i> Mes objectifs</a>

        <div class="card shadow-sm mt-3 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h1 class="h3 mb-1">{{ $objectif->titre }}</h1>
                        <span class="badge text-bg-secondary">{{ ucfirst($objectif->categorie) }}</span>
                        @if($objectif->is_public)<span class="badge text-bg-info">Public</span>@endif
                    </div>
                    @if($isOwner)
                        <div class="d-flex gap-2">
                            <a href="{{ route('goals.edit', $objectif) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" action="{{ route('goals.destroy', $objectif) }}"
                                  onsubmit="return confirm('Supprimer cet objectif et ses étapes ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </div>
                    @endif
                </div>

                @if($objectif->description)
                    <p class="mt-3">{{ $objectif->description }}</p>
                @endif

                @if($objectif->date_limite)
                    <p class="text-muted small mb-3"><i class="far fa-calendar-alt"></i> Échéance : {{ $objectif->date_limite->format('d/m/Y H:i') }}</p>
                @endif

                <div class="progress" style="height: 22px;">
                    <div class="progress-bar bg-{{ $color }}" role="progressbar" style="width: {{ $objectif->progression }}%"
                         aria-valuenow="{{ $objectif->progression }}" aria-valuemin="0" aria-valuemax="100">
                        {{ $objectif->progression }}%
                    </div>
                </div>

                @if($objectif->latitude !== null && $objectif->longitude !== null)
                    <div id="mini-map" class="mt-4" style="height: 240px; border-radius: 8px;"></div>
                @endif
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Étapes</h2>

                @forelse($objectif->etapes as $etape)
                    <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                        <div class="d-flex align-items-center gap-2">
                            @if($isOwner)
                                <form method="POST" action="{{ route('steps.toggle', $etape) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $etape->complete ? 'btn-success' : 'btn-outline-secondary' }}"
                                            title="{{ $etape->complete ? 'Marquer comme à faire' : 'Marquer comme terminée' }}">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @else
                                <i class="fas {{ $etape->complete ? 'fa-circle-check text-success' : 'fa-circle text-muted' }}"></i>
                            @endif
                            <div>
                                <span class="{{ $etape->complete ? 'text-decoration-line-through text-muted' : '' }}">{{ $etape->titre }}</span>
                                @if($etape->date_limite)
                                    <small class="text-muted d-block">Pour le {{ $etape->date_limite->format('d/m/Y') }}</small>
                                @endif
                            </div>
                        </div>
                        @if($isOwner)
                            <form method="POST" action="{{ route('steps.destroy', $etape) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-link text-danger" title="Supprimer l'étape"><i class="far fa-trash-can"></i></button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">Aucune étape pour le moment.</p>
                @endforelse

                @if($isOwner)
                    <form method="POST" action="{{ route('goals.steps.store', $objectif) }}" class="row g-2 mt-3">
                        @csrf
                        <div class="col-md-6">
                            <input type="text" name="titre" class="form-control" placeholder="Nouvelle étape" required maxlength="255" aria-label="Titre de l'étape">
                        </div>
                        <div class="col-md-4">
                            <input type="date" name="date_limite" class="form-control" aria-label="Date limite de l'étape">
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary">Ajouter</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        @if($isOwner)
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h5 mb-0">Suggestions d'étapes (IA)</h2>
                    <button type="button" id="suggestBtn" class="btn btn-sm btn-outline-primary">Suggérer des étapes</button>
                </div>
                <div id="suggestMessage" class="text-muted small"></div>
                <ul id="suggestList" class="list-group mt-2"></ul>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if($objectif->latitude !== null && $objectif->longitude !== null)
        const point = [{{ (float) $objectif->latitude }}, {{ (float) $objectif->longitude }}];
        const mini = L.map('mini-map').setView(point, 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(mini);
        L.marker(point).addTo(mini);
        @endif

        @if($isOwner)
        const btn = document.getElementById('suggestBtn');
        const message = document.getElementById('suggestMessage');
        const list = document.getElementById('suggestList');
        const addUrl = @json(route('goals.steps.store', $objectif));
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const goalText = @json(trim($objectif->titre . '. ' . $objectif->description));

        btn.addEventListener('click', function () {
            message.textContent = 'Recherche de suggestions…';
            list.innerHTML = '';
            btn.disabled = true;

            axios.post(@json(route('ai.suggest-steps')), { goal_description: goalText })
                .then(function (response) {
                    const steps = response.data.suggestions || [];
                    message.textContent = steps.length ? '' : "Aucune suggestion n'a été trouvée.";
                    steps.forEach(function (step) {
                        const li = document.createElement('li');
                        li.className = 'list-group-item d-flex justify-content-between align-items-center';

                        const text = document.createElement('span');
                        text.textContent = step;

                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = addUrl;
                        form.innerHTML = '<input type="hidden" name="_token" value="' + csrf + '">';
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden'; hidden.name = 'titre'; hidden.value = step;
                        const add = document.createElement('button');
                        add.type = 'submit'; add.className = 'btn btn-sm btn-primary'; add.textContent = 'Ajouter';
                        form.appendChild(hidden); form.appendChild(add);

                        li.appendChild(text); li.appendChild(form);
                        list.appendChild(li);
                    });
                })
                .catch(function (error) {
                    const data = error.response && error.response.data;
                    message.textContent = (data && data.error) ? data.error : 'Impossible de récupérer des suggestions.';
                })
                .finally(function () { btn.disabled = false; });
        });
        @endif
    });
</script>
@endpush
