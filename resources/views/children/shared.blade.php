@extends('layouts.app')

@section('title', 'Menus partagés - ' . $child->full_name)

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Bannière partage -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <p class="text-blue-800 text-center">
            Ces menus ont été partagés avec vous par un membre de la famille
        </p>
    </div>

    <!-- En-tête -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-800">{{ $child->full_name }}</h1>
            <p class="text-gray-600 mt-1">{{ $child->class ?? 'Classe non spécifiée' }}</p>
        </div>
    </div>

    <!-- Navigation semaines -->
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <a href="?week={{ $weekOffset - 1 }}&token={{ $token }}" 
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
            
            <a href="?week={{ $weekOffset + 1 }}&token={{ $token }}" 
               class="flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                Semaine suivante →
            </a>
        </div>
    </div>

    <!-- Menus par école -->
    @foreach($schoolsMenus as $schoolMenus)
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-blue-500 text-white p-4">
                <h2 class="text-xl font-bold">{{ $schoolMenus['school_name'] }}</h2>
            </div>

            @if(empty($schoolMenus['menus']))
                <div class="p-6 text-center text-gray-500">
                    Aucun menu disponible pour cette semaine
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-5 divide-x divide-gray-200">
                    @foreach($schoolMenus['menus'] as $jour => $menu)
                        <div class="p-4">
                            <h3 class="font-bold text-gray-800 text-center mb-3 capitalize">
                                {{ $menu['date_formattee'] }}
                            </h3>
                            
                            <div class="space-y-2">
                                @foreach($menu['plats'] as $plat)
                                    <div class="text-sm p-2 rounded
                                        @if($plat['bio']) bg-green-50 border-l-2 border-green-500
                                        @else bg-gray-50 border-l-2 border-gray-300
                                        @endif">
                                        <div class="flex items-start justify-between gap-1">
                                            <p class="font-medium text-gray-800 leading-tight">
                                                {{ $plat['nom'] }}
                                            </p>
                                            @if($plat['bio'])
                                                <span class="text-green-600 text-xs flex-shrink-0">Bio</span>
                                            @endif
                                        </div>
                                        @if($plat['type'])
                                            <p class="text-xs text-gray-500 mt-1">{{ $plat['type'] }}</p>
                                        @endif
                                        @if($plat['vegetarien'])
                                            <span class="text-xs text-orange-600">Végé</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @php
                                $nbBio = collect($menu['plats'])->where('bio', true)->count();
                            @endphp
                            @if($nbBio > 0)
                                <div class="mt-3 pt-2 border-t text-center">
                                    <span class="text-xs text-green-700 font-medium">
                                        {{ $nbBio }} bio
                                    </span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach

    <!-- Légende -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-bold text-gray-800 mb-4">Légende</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white">Bio</span>
                <span class="text-gray-700">Produit biologique</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white">Végé</span>
                <span class="text-gray-700">Plat végétarien</span>
            </div>
        </div>
    </div>

    <!-- CTA inscription -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg shadow-lg p-8 text-center text-white">
        <h3 class="text-2xl font-bold mb-2">Vous aimez ce service ?</h3>
        <p class="mb-4">Créez votre compte pour suivre les menus de vos propres enfants !</p>
        <a href="{{ route('register') }}" 
           class="inline-block px-6 py-3 bg-white text-blue-600 rounded-lg hover:bg-gray-100 transition font-bold">
            Créer mon compte gratuit
        </a>
    </div>
</div>
@endsection