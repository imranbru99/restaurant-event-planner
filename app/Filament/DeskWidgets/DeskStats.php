<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantEventPlannerRecord;
use App\Models\RestaurantEventPlannerParty;
use App\Models\RestaurantEventPlannerCash;
use App\Models\RestaurantEventPlannerCrew;
use App\Models\RestaurantEventPlannerSupply;
use App\Models\RestaurantEventPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant Event Planner', (string) RestaurantEventPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant Event Planner', (string) RestaurantEventPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live party rows')->color('primary'),            Stat::make('Money · Amberdesk', (string) RestaurantEventPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Stockholm', (string) RestaurantEventPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant Event Planner', (string) RestaurantEventPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Amberdesk', (string) RestaurantEventPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live diary rows')->color('primary'),
        ];
    }
}
