@extends('layouts.app')

@section('title', 'Menus hebdo - ' . $child->full_name)

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Menus - {{ $child->full_name }}</h1>
        <a href="{{ route('children.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">← Retour aux enfants</a>
    </div>

    <div class="space-y-4">
        @foreach($schoolsMenus as $schoolMenus)
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="font-semibold">{{ $schoolMenus['school_name'] }}</h2>

                @if(empty($schoolMenus['menus']))
                    <p class="text-sm text-gray-500">Aucun menu disponible</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-5 divide-x divide-gray-200">
                        @foreach($schoolMenus['menus'] as $jour => $menu)
                            <div class="p-4">
                                <h3 class="font-bold text-gray-800 text-center mb-3 capitalize">{{ $menu['date_formattee'] }}</h3>

                                <div class="space-y-2">
                                    @foreach($menu['plats'] as $plat)
                                        <div class="text-sm p-2 rounded @if($plat['bio']) bg-green-50 border-l-2 border-green-500 @else bg-gray-50 border-l-2 border-gray-300 @endif">
                                            <div class="flex items-start justify-between gap-1">
                                                <p class="font-medium text-gray-800 leading-tight">{{ $plat['nom'] }}</p>
                                                @if($plat['bio']) <span class="text-green-600 text-xs">Bio</span> @endif
                                            </div>
                                            @if($plat['type']) <p class="text-xs text-gray-500 mt-1">{{ $plat['type'] }}</p> @endif
                                            @if($plat['vegetarien']) <span class="text-xs text-orange-600">Végé</span> @endif
                                        </div>
                                    @endforeach
                                </div>

                                @php $nbBio = collect($menu['plats'])->where('bio', true)->count(); @endphp
                                @if($nbBio > 0)
                                    <div class="mt-3 pt-2 border-t text-center">
                                        <span class="text-xs text-green-700 font-medium">{{ $nbBio }} bio</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
