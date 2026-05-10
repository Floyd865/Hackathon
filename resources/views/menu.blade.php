@extends('layouts.app')

@section('title', 'Menus - ' . $ecole['nom'])

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- En-tête avec infos école -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('ecoles.index') }}" class="text-blue-600 hover:text-blue-800 mb-2 inline-block">
                    ← Retour à la carte
                </a>
                <h1 class="text-3xl font-bold text-gray-800">{{ $ecole['nom'] }}</h1>
                <p class="text-gray-600 mt-1">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        {{ $ecole['type'] ?? 'École' }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <!-- Navigation semaines -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex items-center justify-between">
            <a href="?week={{ $weekOffset - 1 }}" 
               class="flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                ← Semaine précédente
            </a>
            
            <div class="text-center">
                <p class="text-sm text-gray-600">Semaine du</p>
                <p class="text-lg font-bold text-gray-800">
                    {{ $startDate->locale('fr')->isoFormat('D MMMM') }} 
                    au 
                    {{ $endDate->locale('fr')->isoFormat('D MMMM Y') }}
                </p>
            </div>
            
            <a href="?week={{ $weekOffset + 1 }}" 
               class="flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                Semaine suivante →
            </a>
        </div>
    </div>

    <!-- Menus de la semaine -->
    @if(empty($menus))
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
            <p class="text-yellow-800 font-medium">
                Aucun menu disponible pour cette semaine.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($menus as $jour => $menu)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <!-- En-tête du jour -->
                    <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4">
                        <h2 class="text-xl font-bold capitalize">
                            {{ $menu['date_formattee'] }}
                        </h2>
                    </div>
                    
                    <!-- Liste des plats -->
                    <div class="p-4 space-y-3">
                        @foreach($menu['plats'] as $plat)
                            <div class="border-l-4 pl-3 py-2
                                @if($plat['bio']) border-green-500 bg-green-50
                                @elseif($plat['vegetarien']) border-orange-500 bg-orange-50
                                @else border-gray-300 bg-gray-50
                                @endif
                                rounded">
                                
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-800">
                                            {{ $plat['nom'] }}
                                        </p>
                                        
                                        @if($plat['type_label'])
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $plat['type_label'] }}
                                            </p>
                                        @endif
                                    </div>
                                    
                                    <div class="flex flex-col gap-1">
                                        @if($plat['bio'])
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-500 text-white text-xs font-bold" title="Produit biologique">
                                                bio
                                            </span>
                                        @endif
                                        
                                        @if($plat['vegetarien'])
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-500 text-white text-xs font-bold" title="Plat végétarien">
                                                végé
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($plat['allergenes'])
                                    <p class="text-xs text-red-600 mt-2">
                                        ⚠️ Allergènes : {{ $plat['allergenes'] }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Compteur bio -->
                    @php
                        $nbBio = collect($menu['plats'])->where('bio', true)->count();
                        $nbVege = collect($menu['plats'])->where('vegetarien', true)->count();
                    @endphp
                    
                    @if($nbBio > 0 || $nbVege > 0)
                        <div class="bg-gray-50 px-4 py-3 border-t border-gray-200">
                            <div class="flex gap-4 text-sm">
                                @if($nbBio > 0)
                                    <span class="flex items-center gap-1 text-green-700">
                                        <span class="w-3 h-3 rounded-full bg-green-500"></span>
                                        {{ $nbBio }} bio
                                    </span>
                                @endif
                                
                                @if($nbVege > 0)
                                    <span class="flex items-center gap-1 text-orange-700">
                                        <span class="w-3 h-3 rounded-full bg-orange-500"></span>
                                        {{ $nbVege }} végé
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <!-- Légende -->
    <div class="mt-8 bg-white rounded-lg shadow p-6">
        <h3 class="font-bold text-gray-800 mb-4">Légende</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center text-white">
                    Bio
                </span>
                <div>
                    <p class="font-medium text-gray-800">Produit biologique</p>
                    <p class="text-sm text-gray-600">Issu de l'agriculture biologique</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center text-white">
                    Végé
                </span>
                <div>
                    <p class="font-medium text-gray-800">Plat végétarien</p>
                    <p class="text-sm text-gray-600">Sans viande ni poisson</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection