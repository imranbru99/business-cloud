<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessCloudRecord;
use App\Models\BusinessCloudParty;
use App\Models\BusinessCloudCash;
use App\Models\BusinessCloudCrew;
use App\Models\BusinessCloudSupply;
use App\Models\BusinessCloudDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Cloud', (string) BusinessCloudRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Cloud', (string) BusinessCloudParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Anchorwest', (string) BusinessCloudCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) BusinessCloudCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Cloud', (string) BusinessCloudSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Anchorwest', (string) BusinessCloudDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
