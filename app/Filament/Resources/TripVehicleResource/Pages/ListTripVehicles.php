<?php

namespace App\Filament\Resources\TripVehicleResource\Pages;

use App\Filament\Resources\TripVehicleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTripVehicles extends ListRecords
{
    protected static string $resource = TripVehicleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
