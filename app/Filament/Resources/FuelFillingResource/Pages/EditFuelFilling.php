<?php

namespace App\Filament\Resources\FuelFillingResource\Pages;

use App\Filament\Resources\FuelFillingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFuelFilling extends EditRecord
{
    protected static string $resource = FuelFillingResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
