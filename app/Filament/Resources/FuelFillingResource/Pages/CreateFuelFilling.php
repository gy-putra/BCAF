<?php

namespace App\Filament\Resources\FuelFillingResource\Pages;

use App\Filament\Resources\FuelFillingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFuelFilling extends CreateRecord
{
    protected static string $resource = FuelFillingResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
