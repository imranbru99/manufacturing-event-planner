<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManufacturingEventPlannerRecord;
use App\Models\ManufacturingEventPlannerParty;
use App\Models\ManufacturingEventPlannerCash;
use App\Models\ManufacturingEventPlannerCrew;
use App\Models\ManufacturingEventPlannerSupply;
use App\Models\ManufacturingEventPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manufacturing Event Planner', (string) ManufacturingEventPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manufacturing Event Planner', (string) ManufacturingEventPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live party rows')->color('primary'),            Stat::make('Money · Mapleforge', (string) ManufacturingEventPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dubai', (string) ManufacturingEventPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manufacturing Event Planner', (string) ManufacturingEventPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Mapleforge', (string) ManufacturingEventPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live diary rows')->color('primary'),
        ];
    }
}
