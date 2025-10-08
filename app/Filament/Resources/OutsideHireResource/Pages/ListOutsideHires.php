<?php

namespace App\Filament\Resources\OutsideHireResource\Pages;

use App\Filament\Resources\OutsideHireResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOutsideHires extends ListRecords
{
    protected static string $resource = OutsideHireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
