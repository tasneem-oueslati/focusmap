@php
    $o = $objectif ?? null;
    $lat = old('latitude', optional($o)->latitude);
    $lng = old('longitude', optional($o)->longitude);
    $limite = old('date_limite', $o && $o->date_limite ? $o->date_limite->format('Y-m-d\TH:i') : '');
    $categories = ['sport' => 'Sport', 'etudes' => 'Études', 'projet' => 'Projet', 'sante' => 'Santé', 'autre' => 'Autre'];
@endphp

@csrf

<div class="mb-3">
    <label for="titre" class="form-label">Titre</label>
    <input id="titre" type="text" name="titre" value="{{ old('titre', optional($o)->titre) }}"
           class="form-control @error('titre') is-invalid @enderror" required maxlength="255">
    @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', optional($o)->description) }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="categorie" class="form-label">Catégorie</label>
        <select id="categorie" name="categorie" class="form-select @error('categorie') is-invalid @enderror" required>
            @foreach($categories as $value => $label)
                <option value="{{ $value }}" {{ old('categorie', optional($o)->categorie ?? 'autre') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('categorie')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="date_limite" class="form-label">Échéance (facultatif)</label>
        <input id="date_limite" type="datetime-local" name="date_limite" value="{{ $limite }}"
               class="form-control @error('date_limite') is-invalid @enderror">
        @error('date_limite')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Lieu (facultatif) : cliquez sur la carte</label>
    <div id="picker" style="height: 320px; border-radius: 8px;"></div>
    <div class="row mt-2">
        <div class="col-6">
            <input id="latitude" type="text" name="latitude" value="{{ $lat }}" placeholder="Latitude"
                   class="form-control form-control-sm @error('latitude') is-invalid @enderror" readonly>
        </div>
        <div class="col-6">
            <input id="longitude" type="text" name="longitude" value="{{ $lng }}" placeholder="Longitude"
                   class="form-control form-control-sm @error('longitude') is-invalid @enderror" readonly>
        </div>
    </div>
    <button type="button" id="clearPlace" class="btn btn-link btn-sm px-0">Retirer le lieu</button>
</div>

<div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" name="is_public" id="is_public" value="1"
           {{ old('is_public', optional($o)->is_public) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_public">Objectif public (visible par les autres utilisateurs connectés)</label>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const hasPlace = latInput.value !== '' && lngInput.value !== '';
        const start = hasPlace ? [parseFloat(latInput.value), parseFloat(lngInput.value)] : [34.0, 9.0];
        const map = L.map('picker').setView(start, hasPlace ? 11 : 6);
        let marker = hasPlace ? L.marker(start).addTo(map) : null;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        map.on('click', function (e) {
            latInput.value = e.latlng.lat.toFixed(7);
            lngInput.value = e.latlng.lng.toFixed(7);
            if (marker) { marker.setLatLng(e.latlng); } else { marker = L.marker(e.latlng).addTo(map); }
        });

        document.getElementById('clearPlace').addEventListener('click', function () {
            latInput.value = '';
            lngInput.value = '';
            if (marker) { map.removeLayer(marker); marker = null; }
        });
    });
</script>
@endpush
