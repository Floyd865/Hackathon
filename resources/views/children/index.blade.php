@extends('layouts.app')

@section('title','Mes enfants')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- En-tête avec actions -->
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-800">Mes enfants</h1>
        
        <div class="flex gap-3">
            <a href="{{ route('children.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Ajouter un enfant
            </a>
        </div>
    </div>

    @if($children->isEmpty())
        <!-- Message si pas d'enfants -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-8 text-center">
            <div class="text-6xl mb-4"></div>
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Aucun enfant ajouté</h2>
            <p class="text-gray-600 mb-6">Commencez par ajouter un enfant pour suivre ses menus scolaires.</p>
            <div class="flex gap-3 justify-center">
                <a href="{{ route('children.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                    Ajouter mon premier enfant
                </a>
                <a href="{{ route('ecoles.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                    Explorer les écoles
                </a>
            </div>
        </div>
    @else
        <!-- Liste des enfants -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($children as $child)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <!-- En-tête de la carte -->
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 text-white p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <h2 class="text-2xl font-bold">{{ $child->full_name }}</h2>
                                <p class="text-blue-100 mt-1">{{ $child->class ?? 'Classe non spécifiée' }}</p>
                                @if($child->birth_date)
                                    <p class="text-blue-100 text-sm mt-1">
                                        {{ \Carbon\Carbon::parse($child->birth_date)->locale('fr')->isoFormat('D MMMM YYYY') }}
                                    </p>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('children.destroy', $child) }}" 
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet enfant ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-white hover:text-red-200 text-xl">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Corps de la carte -->
                    <div class="p-6 space-y-4">
                        <!-- Écoles -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700 mb-2">Écoles</h3>
                            @if($child->schools->count() > 0)
                                <div class="flex flex-wrap gap-2">
                                    @foreach($child->schools as $school)
                                        <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                            {{ $school->school_name }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 text-sm italic">Aucune école associée</p>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-col gap-2 pt-4 border-t">
                            <a href="{{ route('children.weekly-menus', $child) }}" 
                               class="w-full text-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                                Voir les menus de la semaine
                            </a>

                                <a href="{{ route('children.download-pdf', $child) }}" 
                                   class="w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                                    Télécharger en PDF
                                </a>

                            <!-- Partage de menus -->
                            <details class="bg-gray-50 rounded-lg">
                                <summary class="cursor-pointer px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg">
                                    Partager les menus
                                </summary>
                                <form method="POST" action="{{ route('children.share', $child) }}" class="p-4 space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Email (optionnel)</label>
                                        <input name="email" type="email" placeholder="grand-parent@exemple.com" 
                                               class="w-full px-3 py-2 border rounded-lg text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Validité (jours)</label>
                                        <input name="expires_in_days" type="number" min="1" max="365" value="14" 
                                               class="w-full px-3 py-2 border rounded-lg text-sm">
                                    </div>
                                    <button type="submit" 
                                            class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">
                                        Générer le lien de partage
                                    </button>
                                </form>
                            </details>
                        </div>
                    </div>
                </div>

                @if(session('share_link'))
                    <div class="col-span-full bg-green-50 border border-green-200 rounded-lg p-6">
                        <h3 class="font-semibold text-green-800 mb-2">Lien de partage créé !</h3>
                        <p class="text-sm text-green-700 mb-3">Envoyez ce lien à la personne avec qui vous voulez partager les menus :</p>
                        <div class="bg-white border border-green-300 rounded p-3 break-all font-mono text-sm">
                            {{ session('share_link') }}
                        </div>
                        <button onclick="navigator.clipboard.writeText('{{ session('share_link') }}')" 
                                class="mt-3 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                            Copier le lien
                        </button>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>
@endsection