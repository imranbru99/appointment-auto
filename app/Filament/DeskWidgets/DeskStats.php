<?php

namespace App\Filament\DeskWidgets;

use App\Models\AppointmentAutoRecord;
use App\Models\AppointmentAutoParty;
use App\Models\AppointmentAutoCash;
use App\Models\AppointmentAutoCrew;
use App\Models\AppointmentAutoSupply;
use App\Models\AppointmentAutoDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Appointment Auto', (string) AppointmentAutoRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Appointment Auto', (string) AppointmentAutoParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Ivoryloft', (string) AppointmentAutoCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) AppointmentAutoCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Appointment Auto', (string) AppointmentAutoSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ivoryloft', (string) AppointmentAutoDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
