@extends('layouts.app')

@section('title','Tableau de bord - Mes enfants')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold">Mes enfants</h1>

    @foreach($childrenMenus as $entry)
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-start justify-between">
                <h2 class="font-semibold">{{ $entry['child']->full_name }}</h2>
                <div class="text-sm text-gray-600"> <a href="{{ route('children.weekly-menus', $entry['child']) }}">Voir la semaine →</a></div>
            </div>

            <div class="mt-3 space-y-2">
                @foreach($entry['schools'] as $sm)
                    <div class="p-3 bg-gray-50 rounded">
                        <h3 class="font-medium">{{ $sm['school_name'] }}</h3>
                        <p class="text-sm text-gray-600">Menus aujourd'hui</p>

                        @if(empty($sm['menus']['plats']))
                            <p class="text-sm text-gray-500 mt-2">Aucun menu disponible</p>
                        @else
                            <div class="mt-2 space-y-2">
                                @foreach($sm['menus']['plats'] as $plat)
                                    <div class="text-sm p-2 rounded @if($plat['bio']) bg-green-50 border-l-2 border-green-500 @else bg-gray-50 border-l-2 border-gray-300 @endif">
                                        <div class="flex items-start justify-between gap-1">
                                            <p class="font-medium text-gray-800 leading-tight">{{ $plat['nom'] }}</p>
                                            @if($plat['bio']) <span class="text-green-600 text-xs">🌱</span> @endif
                                        </div>
                                        @if($plat['type']) <p class="text-xs text-gray-500 mt-1">{{ $plat['type'] }}</p> @endif
                                        @if($plat['vegetarien']) <span class="text-xs text-orange-600">🥕 Végé</span> @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
