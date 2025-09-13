<?php

namespace App\Filament\Resources\FuelFillingResource\Pages;

use App\Filament\Resources\FuelFillingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFuelFillings extends ListRecords
{
    protected static string $resource = FuelFillingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
