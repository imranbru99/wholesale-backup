<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleBackupRecord;
use App\Models\WholesaleBackupParty;
use App\Models\WholesaleBackupCash;
use App\Models\WholesaleBackupCrew;
use App\Models\WholesaleBackupSupply;
use App\Models\WholesaleBackupDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Backup', (string) WholesaleBackupRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Backup', (string) WholesaleBackupParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Mapledock', (string) WholesaleBackupCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Doha', (string) WholesaleBackupCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Backup', (string) WholesaleBackupSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Mapledock', (string) WholesaleBackupDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
