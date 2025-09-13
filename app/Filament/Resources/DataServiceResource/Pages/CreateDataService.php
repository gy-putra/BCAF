<?php

namespace App\Filament\Resources\DataServiceResource\Pages;

use App\Filament\Resources\DataServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDataService extends CreateRecord
{
    protected static string $resource = DataServiceResource::class;
    protected static bool $canCreateAnother = false;

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
