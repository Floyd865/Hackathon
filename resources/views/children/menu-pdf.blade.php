<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.4;
        }
        h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header {
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .week-dates {
            font-size: 12px;
            color: #666;
        }
        .school {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .school-title {
            font-size: 16px;
            font-weight: bold;
            background-color: #f0f0f0;
            padding: 8px;
            margin-bottom: 10px;
        }
        .day {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            padding: 10px;
        }
        .day-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
            color: #333;
        }
        .meal {
            font-size: 12px;
            margin-bottom: 6px;
            padding: 4px;
            border-left: 3px solid #ddd;
            padding-left: 8px;
        }
        .meal.bio {
            border-left-color: #22c55e;
            background-color: #f0fdf4;
        }
        .meal-name {
            font-weight: 500;
        }
        .meal-type {
            color: #666;
            font-size: 11px;
        }
        .badge {
            display: inline-block;
            font-size: 10px;
            padding: 2px 6px;
            margin-left: 5px;
            border-radius: 3px;
        }
        .badge-bio {
            background-color: #22c55e;
            color: white;
        }
        .badge-veg {
            background-color: #f97316;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Menus - {{ $child->full_name }}</h1>
        <div class="week-dates">
            Semaine du {{ $startDate->locale('fr')->isoFormat('D MMMM') }} au {{ $endDate->locale('fr')->isoFormat('D MMMM YYYY') }}
        </div>
    </div>

    @foreach($schoolsMenus as $schoolMenus)
        <div class="school">
            <div class="school-title">{{ $schoolMenus['school_name'] }}</div>
            
            @if(empty($schoolMenus['menus']))
                <p style="color: #999;">Aucun menu disponible</p>
            @else
                @foreach($schoolMenus['menus'] as $jour => $menu)
                    <div class="day">
                        <div class="day-title">{{ $menu['date_formattee'] }}</div>
                        
                        @if(empty($menu['plats']))
                            <div style="color: #999; font-size: 12px;">Aucun plat</div>
                        @else
                            @foreach($menu['plats'] as $plat)
                                <div class="meal @if($plat['bio']) bio @endif">
                                    <span class="meal-name">{{ $plat['nom'] }}</span>
                                    @if($plat['bio'])
                                        <span class="badge badge-bio">Bio</span>
                                    @endif
                                    @if($plat['vegetarien'])
                                        <span class="badge badge-veg">Végé</span>
                                    @endif
                                    @if($plat['type'])
                                        <div class="meal-type">{{ $plat['type'] }}</div>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
    @endforeach
</body>
</html>
