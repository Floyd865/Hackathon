@extends('layouts.app')

@section('title')
Menus - {{ $ecole['nom'] }}
@endsection

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $ecole['nom'] }}</h1>
                <p class="text-gray-600 mt-2">{{ $ecole['adresse'] ?? 'Adresse non disponible' }}</p>
                <p class="text-sm text-gray-500">{{ $ecole['code_postal'] ?? '' }} {{ $ecole['ville'] ?? 'Angers' }}</p>
            </div>
            <a href="{{ route('ecoles.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Retour aux écoles
            </a>
        </div>
    </div>

    <!-- Navigation entre les semaines -->
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <a href="{{ route('ecoles.menus', ['id' => $ecole['recordid'], 'week' => $weekOffset - 1]) }}" 
               class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">
                ← Semaine précédente
            </a>
            
            <span class="text-lg font-semibold">
                {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}
            </span>
            
            <a href="{{ route('ecoles.menus', ['id' => $ecole['recordid'], 'week' => $weekOffset + 1]) }}" 
               class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">
                Semaine suivante →
            </a>
        </div>
    </div>

    <!-- Menus par jour -->
    @if(count($menus) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($menus as $jour => $menusJour)
                <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
                    <div class="bg-blue-600 text-white px-4 py-2">
                        <h3 class="text-sm font-semibold">{{ $menusJour['date_formattee'] ?? $jour }}</h3>
                    </div>
                    
                    @if(isset($menusJour['plats']) && count($menusJour['plats']) > 0)
                        <div class="p-3 space-y-2 flex-grow">
                            @foreach($menusJour['plats'] as $plat)
                                <div class="border-l-2 border-blue-500 pl-2 py-1">
                                    <p class="text-sm text-gray-800 font-medium leading-tight">{{ $plat['nom'] }}</p>
                                    @if($plat['type'])
                                        <p class="text-xs text-gray-600">{{ $plat['type'] }}</p>
                                    @endif
                                    @if($plat['regime'])
                                        <p class="text-xs text-gray-500 italic">{{ $plat['regime'] }}</p>
                                    @endif
                                    @if($plat['bio'] || $plat['vegetarien'])
                                        <div class="flex gap-1 mt-1">
                                            @if($plat['bio'])
                                                <span class="bg-green-100 text-green-800 text-xs px-1 py-0.5 rounded">Bio</span>
                                            @endif
                                            @if($plat['vegetarien'])
                                                <span class="bg-yellow-100 text-yellow-800 text-xs px-1 py-0.5 rounded">Végé</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-3 text-center text-gray-500 text-xs">
                            Pas de menu
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-600 text-lg">
                Aucun menu disponible pour cette période.
            </p>
        </div>
    @endif
</div>
@endsection
