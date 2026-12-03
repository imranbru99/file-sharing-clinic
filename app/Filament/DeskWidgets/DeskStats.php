<?php

namespace App\Filament\DeskWidgets;

use App\Models\FileSharingClinicRecord;
use App\Models\FileSharingClinicParty;
use App\Models\FileSharingClinicCash;
use App\Models\FileSharingClinicCrew;
use App\Models\FileSharingClinicSupply;
use App\Models\FileSharingClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('File Sharing Clinic', (string) FileSharingClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · File Sharing Clinic', (string) FileSharingClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live party rows')->color('primary'),            Stat::make('Money · Amberandco', (string) FileSharingClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Shanghai', (string) FileSharingClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · File Sharing Clinic', (string) FileSharingClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Amberandco', (string) FileSharingClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live diary rows')->color('primary'),
        ];
    }
}
