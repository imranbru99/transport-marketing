<?php

namespace App\Filament\DeskWidgets;

use App\Models\TransportMarketingRecord;
use App\Models\TransportMarketingParty;
use App\Models\TransportMarketingCash;
use App\Models\TransportMarketingCrew;
use App\Models\TransportMarketingSupply;
use App\Models\TransportMarketingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Transport Marketing', (string) TransportMarketingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Transport Marketing', (string) TransportMarketingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbusline', (string) TransportMarketingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) TransportMarketingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Transport Marketing', (string) TransportMarketingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbusline', (string) TransportMarketingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
