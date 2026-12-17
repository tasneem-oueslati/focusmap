@extends('layouts.app')

@section('styles')
<style>
    #map {
        height: 600px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .map-container {
        position: relative;
    }
    
    .legend {
        position: absolute;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
        background: white;
        padding: 10px;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h1>Carte des Objectifs</h1>
            <p class="text-muted">Visualisez vos objectifs sur une carte</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col map-container">
            <div id="map"></div>
            <div class="legend">
                <h6>Légende</h6>
                <div><span style="color: #28a745">●</span> Complété</div>
                <div><span style="color: #ffc107">●</span> En cours</div>
                <div><span style="color: #dc3545">●</span> Non commencé</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const map = L.map('map').setView([46.2276, 2.2137], 5); // Center on France
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Fetch goals data
        axios.get('{{ route("map.geojson") }}')
            .then(response => {
                const geojson = response.data;
                
                L.geoJSON(geojson, {
                    pointToLayer: function(feature, latlng) {
                        let color;
                        if (feature.properties.progression >= 100) {
                            color = '#28a745'; // Green
                        } else if (feature.properties.progression > 50) {
                            color = '#ffc107'; // Yellow
                        } else {
                            color = '#dc3545'; // Red
                        }
                        
                        return L.circleMarker(latlng, {
                            radius: 8,
                            fillColor: color,
                            color: '#000',
                            weight: 1,
                            opacity: 1,
                            fillOpacity: 0.8
                        });
                    },
                    onEachFeature: function(feature, layer) {
                        const popupContent = `
                            <h5>${feature.properties.titre}</h5>
                            <p>${feature.properties.description}</p>
                            <div class="progress mb-2">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: ${feature.properties.progression}%">
                                    ${feature.properties.progression}%
                                </div>
                            </div>
                            <a href="${feature.properties.url}" class="btn btn-sm btn-primary">
                                Voir détails
                            </a>
                        `;
                        layer.bindPopup(popupContent);
                    }
                }).addTo(map);
            })
            .catch(error => {
                console.error('Error loading goals:', error);
            });
    });
</script>
@endsection