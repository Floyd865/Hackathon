@extends('layouts.app')

@section('title', 'Carte des écoles - Angers')

@section('content')
<div x-data="ecolesMap()" x-init="initMap()" class="space-y-4">
    
    <!-- Message de chargement -->
    <div x-show="loading" class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
        <p class="text-blue-800">Chargement des écoles...</p>
    </div>
    
    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow p-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Recherche -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Rechercher une école
                </label>
                <input 
                    type="text" 
                    x-model="search"
                    @input.debounce.500ms="filterEcoles()"
                    placeholder="Nom ou adresse..."
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>
            
            <!-- Type d'école -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Type d'école
                </label>
                <select 
                    x-model="typeFilter"
                    @change="filterEcoles()"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                    <option value="">Tous les types</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Bouton centrer -->
            <div class="flex items-end">
                <button 
                    @click="centerOnUser()"
                    class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2"
                    :disabled="locating"
                >
                    <span x-show="!locating">Me localiser</span>
                    <span x-show="locating">Localisation...</span>
                </button>
            </div>
        </div>
        
        <!-- Résultats -->
        <div class="mt-4 flex items-center justify-between">
            <p class="text-sm text-gray-600">
                <span x-text="filteredEcoles.length"></span> école(s) trouvée(s)
            </p>
            
            <button 
                @click="selectedEcole = null"
                x-show="selectedEcole"
                class="text-sm text-blue-600 hover:text-blue-800"
            >
                Réinitialiser la sélection
            </button>
        </div>
    </div>
    
    <!-- Carte -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div id="map" class="h-[600px] relative">
            <!-- Contrôles de zoom personnalisés si nécessaire -->
        </div>
    </div>
    
    <!-- Info école sélectionnée -->
    <div 
        x-show="selectedEcole" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        class="bg-white rounded-lg shadow-lg p-6"
    >
        <template x-if="selectedEcole">
            <div>
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800" x-text="selectedEcole.nom"></h2>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 mt-2"
                              x-text="selectedEcole.type || 'Non spécifié'">
                        </span>
                    </div>
                    <button 
                        @click="selectedEcole = null"
                        class="text-gray-400 hover:text-gray-600 text-2xl leading-none"
                    >
                        ×
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-600">Adresse</p>
                        <p class="font-medium" x-text="selectedEcole.adresse || 'Non spécifiée'"></p>
                        <p class="text-sm text-gray-600" x-text="selectedEcole.code_postal + ' ' + selectedEcole.ville"></p>
                    </div>
                    
                    <div x-show="selectedEcole.telephone">
                        <p class="text-sm text-gray-600">Téléphone</p>
                        <p class="font-medium" x-text="selectedEcole.telephone"></p>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <a 
                        :href="`/ecoles/${selectedEcole.recordid}/menus`"
                        class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition text-center font-medium"
                    >
                        Voir les menus
                    </a>
                    
                    <button
                        @click="centerOnEcole(selectedEcole)"
                        class="px-6 py-3 bg-gray-100 hover:bg-gray-200 rounded-lg transition"
                        title="Centrer sur l'école"
                    >
                        🎯
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
function ecolesMap() {
    return {
        map: null,
        markers: [],
        userMarker: null,
        ecoles: [],
        filteredEcoles: [],
        selectedEcole: null,
        search: '',
        typeFilter: '',
        userLocation: null,
        loading: true,
        locating: false,
        
        async initMap() {
            // Initialisation de la carte (centrée sur Angers)
            this.map = L.map('map').setView([47.478419, -0.563166], 13);
            
            // Tuiles OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(this.map);
            
            // Charger les écoles
            await this.loadEcoles();
            
            // Tenter de géolocaliser l'utilisateur
            this.getUserLocation();
        },
        
        async loadEcoles() {
            this.loading = true;
            try {
                const response = await fetch('/api/ecoles');
                const data = await response.json();
                
                if (data.success) {
                    this.ecoles = data.data;
                    this.filteredEcoles = data.data;
                    this.displayMarkers();
                } else {
                    this.showError('Erreur lors du chargement des écoles');
                }
            } catch (error) {
                console.error('Erreur chargement écoles:', error);
                this.showError('Impossible de charger les écoles');
            } finally {
                this.loading = false;
            }
        },
        
        displayMarkers() {
            // Supprimer les anciens markers
            this.markers.forEach(marker => marker.remove());
            this.markers = [];
            
            // Créer les nouveaux markers
            this.filteredEcoles.forEach(ecole => {
                if (ecole.geo_point_2d?.lat && ecole.geo_point_2d?.lon) {
                    const icon = this.getIconForType(ecole.type);
                    
                    const marker = L.marker(
                        [ecole.geo_point_2d.lat, ecole.geo_point_2d.lon],
                        { icon: icon }
                    ).addTo(this.map);
                    
                    // Popup
                    marker.bindPopup(`
                        <div class="text-center p-2">
                            <strong class="text-lg">${ecole.nom}</strong><br>
                            <span class="text-sm text-gray-600">${ecole.type || ''}</span><br>
                            <button onclick="window.location.href='/ecoles/${ecole.recordid}/menus'" 
                                    class="mt-2 bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                Voir les menus
                            </button>
                        </div>
                    `);
                    
                    // Événement clic
                    marker.on('click', () => {
                        this.selectedEcole = ecole;
                    });
                    
                    this.markers.push(marker);
                }
            });
            
            // Ajuster la vue pour voir tous les markers
            if (this.markers.length > 0) {
                const group = L.featureGroup(this.markers);
                this.map.fitBounds(group.getBounds().pad(0.1));
            }
        },
        
        getIconForType(type) {
            const colors = {
                'Maternelle': 'blue',
                'Élémentaire': 'green',
                'Primaire': 'orange'
            };
            
            const color = colors[type] || 'red';
            
            return L.icon({
                iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${color}.png`,
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });
        },
        
        async filterEcoles() {
            const params = new URLSearchParams();
            if (this.typeFilter) params.append('type', this.typeFilter);
            if (this.search) params.append('search', this.search);
            
            try {
                const response = await fetch(`/api/ecoles?${params}`);
                const data = await response.json();
                
                if (data.success) {
                    this.filteredEcoles = data.data;
                    this.displayMarkers();
                }
            } catch (error) {
                console.error('Erreur filtrage:', error);
            }
        },
        
        getUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        this.userLocation = {
                            lat: position.coords.latitude,
                            lon: position.coords.longitude
                        };
                        this.addUserMarker();
                    },
                    (error) => {
                        console.log('Géolocalisation refusée ou indisponible', error);
                    }
                );
            }
        },
        
        addUserMarker() {
            if (this.userMarker) {
                this.userMarker.remove();
            }
            
            if (this.userLocation) {
                this.userMarker = L.marker([this.userLocation.lat, this.userLocation.lon], {
                    icon: L.icon({
                        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-violet.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41]
                    })
                }).addTo(this.map).bindPopup('Vous êtes ici');
            }
        },
        
        centerOnUser() {
            if (this.userLocation) {
                this.map.setView([this.userLocation.lat, this.userLocation.lon], 14);
                if (this.userMarker) {
                    this.userMarker.openPopup();
                }
            } else {
                this.locating = true;
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        this.userLocation = {
                            lat: position.coords.latitude,
                            lon: position.coords.longitude
                        };
                        this.addUserMarker();
                        this.map.setView([this.userLocation.lat, this.userLocation.lon], 14);
                        this.locating = false;
                    },
                    (error) => {
                        alert('Impossible de vous localiser. Vérifiez les autorisations.');
                        this.locating = false;
                    }
                );
            }
        },
        
        centerOnEcole(ecole) {
            if (ecole.geo_point_2d?.lat && ecole.geo_point_2d?.lon) {
                this.map.setView([ecole.geo_point_2d.lat, ecole.geo_point_2d.lon], 16);
            }
        },
        
        showError(message) {
            alert(message);
        }
    }
}
</script>
@endpush

