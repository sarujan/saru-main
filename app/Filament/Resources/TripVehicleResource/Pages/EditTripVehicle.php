<?php

namespace App\Filament\Resources\TripVehicleResource\Pages;

use App\Filament\Resources\TripVehicleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTripVehicle extends EditRecord
{
    protected static string $resource = TripVehicleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
