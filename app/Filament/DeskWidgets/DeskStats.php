<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessCompleteRecord;
use App\Models\BusinessCompleteParty;
use App\Models\BusinessCompleteCash;
use App\Models\BusinessCompleteCrew;
use App\Models\BusinessCompleteSupply;
use App\Models\BusinessCompleteDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Complete', (string) BusinessCompleteRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Complete', (string) BusinessCompleteParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Juniperwest', (string) BusinessCompleteCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) BusinessCompleteCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Complete', (string) BusinessCompleteSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Juniperwest', (string) BusinessCompleteDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
