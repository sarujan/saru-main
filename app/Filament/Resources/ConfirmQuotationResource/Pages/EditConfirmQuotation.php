<?php

namespace App\Filament\Resources\ConfirmQuotationResource\Pages;

use App\Filament\Resources\ConfirmQuotationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditConfirmQuotation extends EditRecord
{
    protected static string $resource = ConfirmQuotationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
