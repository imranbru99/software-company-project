<?php

namespace App\Filament\DeskWidgets;

use App\Models\SoftwareCompanyProjectRecord;
use App\Models\SoftwareCompanyProjectParty;
use App\Models\SoftwareCompanyProjectCash;
use App\Models\SoftwareCompanyProjectCrew;
use App\Models\SoftwareCompanyProjectSupply;
use App\Models\SoftwareCompanyProjectDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Software Company Project', (string) SoftwareCompanyProjectRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Software Company Project', (string) SoftwareCompanyProjectParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live party rows')->color('primary'),            Stat::make('Money · Cedarhall', (string) SoftwareCompanyProjectCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dubai', (string) SoftwareCompanyProjectCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Software Company Project', (string) SoftwareCompanyProjectSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cedarhall', (string) SoftwareCompanyProjectDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live diary rows')->color('primary'),
        ];
    }
}
