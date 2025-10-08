<?php

namespace App\Filament\Resources\ConfirmQuotationResource\Pages;

use App\Filament\Resources\ConfirmQuotationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListConfirmQuotations extends ListRecords
{
    protected static string $resource = ConfirmQuotationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
