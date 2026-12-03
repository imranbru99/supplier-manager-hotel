<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupplierManagerHotelRecord;
use App\Models\SupplierManagerHotelParty;
use App\Models\SupplierManagerHotelCash;
use App\Models\SupplierManagerHotelCrew;
use App\Models\SupplierManagerHotelSupply;
use App\Models\SupplierManagerHotelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Supplier Manager Hotel', (string) SupplierManagerHotelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Supplier Manager Hotel', (string) SupplierManagerHotelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Metromill', (string) SupplierManagerHotelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) SupplierManagerHotelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Supplier Manager Hotel', (string) SupplierManagerHotelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metromill', (string) SupplierManagerHotelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
